<?php
header('HTTP/1.1 503 Service Unavailable');
header('Content-Type: application/json');
echo '{ "error": "service_unavailable", "message": "API under maintenance" }';
?>
