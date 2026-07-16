<?php
// Secret key configuration. The real value lives in the server-only .env file,
// which is excluded from Git and normal deployment mirrors.
$secret_key = getenv('FAKEAPI_SECRET_KEY');
if ($secret_key === false || trim($secret_key) === '') {
    $envFile = __DIR__ . '/.env';
    if (is_readable($envFile)) {
        $env = parse_ini_file($envFile, false, INI_SCANNER_RAW);
        if (is_array($env) && isset($env['FAKEAPI_SECRET_KEY'])) {
            $secret_key = trim($env['FAKEAPI_SECRET_KEY']);
        }
    }
}

if ($secret_key === false || $secret_key === '') {
    throw new RuntimeException('FAKEAPI_SECRET_KEY is not configured.');
}

// Used only to migrate data created before server-only secrets were introduced.
const FAKEAPI_LEGACY_SECRET_KEY = 'vuba1';

// Helper function for atomic file operations
function getStorageData($key, $secret_key) {
    $folder = "data";
    $file_name = "$folder/$key-$secret_key.bin";

    // Migrate a legacy workspace on first access. The old file is removed only
    // after the data has been safely written using the new secret.
    if (!file_exists($file_name) && $secret_key !== FAKEAPI_LEGACY_SECRET_KEY) {
        $legacyFile = "$folder/$key-" . FAKEAPI_LEGACY_SECRET_KEY . ".bin";
        $legacyData = readStorageFile($legacyFile, $key, FAKEAPI_LEGACY_SECRET_KEY);
        if ($legacyData !== null && saveStorageData($key, $secret_key, $legacyData)) {
            unlink($legacyFile);
            return $legacyData;
        }
    }

    $data = readStorageFile($file_name, $key, $secret_key);
    return $data === null ? [] : $data;
}

function readStorageFile($file_name, $key, $secret_key) {
    if (!file_exists($file_name)) {
        return null;
    }

    $handle = fopen($file_name, 'r');
    if (!$handle) {
        return null;
    }

    if (flock($handle, LOCK_SH)) {
        $fileSize = filesize($file_name);
        if ($fileSize === 0) {
            flock($handle, LOCK_UN);
            fclose($handle);
            return [];
        }
        
        $encryptedContent = fread($handle, $fileSize);
        flock($handle, LOCK_UN);
        fclose($handle);
        
        if (empty($encryptedContent)) {
            return null;
        }
        
        // Decrypt the content
        $content = decryptData($encryptedContent, $key, $secret_key);
        if ($content === false) {
            return null;
        }
        
        $data = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            // Corrupted JSON - return empty to reset
            return null;
        }
        return is_array($data) ? $data : [];
    }
    
    fclose($handle);
    return null;
}

function saveStorageData($key, $secret_key, $data) {
    $folder = "data";
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }
    $file_name = "$folder/$key-$secret_key.bin";
    
    $handle = fopen($file_name, 'w');
    if (!$handle) {
        return false;
    }
    
    if (flock($handle, LOCK_EX)) {
        $jsonData = json_encode($data, JSON_PRETTY_PRINT);
        $encryptedData = encryptData($jsonData, $key, $secret_key);
        
        if ($encryptedData === false) {
            flock($handle, LOCK_UN);
            fclose($handle);
            return false;
        }
        
        $result = fwrite($handle, $encryptedData);
        flock($handle, LOCK_UN);
        fclose($handle);
        return $result !== false;
    }
    
    fclose($handle);
    return false;
}

// Encryption functions
function encryptData($data, $userKey, $secretKey) {
    // Derive encryption key
    $encryptionKey = hash('sha256', $secretKey . $userKey, true);
    
    // Generate random IV
    $iv = random_bytes(16);
    
    // Encrypt data
    $encrypted = openssl_encrypt($data, 'aes-256-cbc', $encryptionKey, OPENSSL_RAW_DATA, $iv);
    
    if ($encrypted === false) {
        return false;
    }
    
    // Prepend IV to encrypted data
    return $iv . $encrypted;
}

function decryptData($encryptedData, $userKey, $secretKey) {
    // Derive encryption key
    $encryptionKey = hash('sha256', $secretKey . $userKey, true);
    
    // Extract IV (first 16 bytes)
    $iv = substr($encryptedData, 0, 16);
    $ciphertext = substr($encryptedData, 16);
    
    if (strlen($iv) !== 16 || empty($ciphertext)) {
        return false;
    }
    
    // Decrypt data
    $decrypted = openssl_decrypt($ciphertext, 'aes-256-cbc', $encryptionKey, OPENSSL_RAW_DATA, $iv);
    
    return $decrypted !== false ? $decrypted : false;
}
?>
