<?php
header('Access-Control-Allow-Origin: http://localhost:8089');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PATCH, OPTIONS, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit('OPTIONS handled');
}

echo json_encode(['status' => 'CORS test successful', 'method' => $_SERVER['REQUEST_METHOD']]);
