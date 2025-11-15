<?php
header('Content-Type: application/json');
echo json_encode([
    'status' => 'ok',
    'message' => 'Demo mode: screenshots are not uploaded.',
]);
