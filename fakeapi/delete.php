<?php
// Include private functions
require_once 'private.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    global $secret_key;
    $name = isset($_GET['name']) ? trim($_GET['name']) : '';
    $key = isset($_GET['key']) ? trim($_GET['key']) : '';

    if (empty($name) || empty($key)) {
        http_response_code(400);
        echo json_encode([
            "error_code" => 1,
            "error_message" => "Both 'name' and 'key' parameters are required."
        ]);
        exit;
    }

    // Get consolidated data
    $storageData = getStorageData($key, $secret_key);

    if (!isset($storageData[$name])) {
        http_response_code(404);
        echo json_encode([
            "error_code" => 2,
            "error_message" => "Data not found."
        ]);
        exit;
    }

    // Remove the API from storage
    unset($storageData[$name]);

    // Save updated data (keep empty file to prevent sample refill)
    if (!saveStorageData($key, $secret_key, $storageData)) {
        http_response_code(500);
        echo json_encode([
            "error_code" => 3,
            "error_message" => "Failed to update the storage file."
        ]);
        exit;
    }

    http_response_code(200);
    echo json_encode([
        "error_code" => 0,
        "error_message" => "API deleted successfully."
    ]);
    exit;
}

http_response_code(405);
echo json_encode([
    "error_code" => 4,
    "error_message" => "Method not allowed."
]);
?>
