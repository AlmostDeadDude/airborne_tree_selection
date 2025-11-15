<?php
header('Content-Type: application/json');
echo json_encode([
    'status' => 'ok',
    'message' => 'Demo mode: contact form submissions are not persisted.',
]);
