<?php
header('Content-Type: application/json');
echo json_encode([
    'status' => 'ok',
    'message' => 'Demo mode: preparatory test submissions are ignored.',
]);
