<?php
header('Content-Type: application/json');
echo json_encode([
    'status' => 'ok',
    'message' => 'Demo mode: survey answers stay on the client.',
]);
