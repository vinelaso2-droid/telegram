<?php
$data = file_get_contents('php://input');
file_put_contents('logs.txt', $data . "\n", FILE_APPEND);
echo json_encode(['status' => 'ok']);
?>
