<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

$TELLO_IP = "192.168.10.1";
$TELLO_PORT = 8889;

$data = json_decode(file_get_contents("php://input"), true);
$cmd = isset($data['command']) ? $data['command'] : '';

if(!$cmd){
    echo json_encode([
        'status' => 'error',
        'message' => 'Nenhum comando recebido'
    ]);
    exit;
}

$socket = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);

if(!$socket){
    echo json_encode([
        'status' => 'error',
        'message' => 'Falha ao criar socket'
    ]);
    exit;
}

socket_set_option($socket, SOL_SOCKET, SO_RCVTIMEO, [
    'sec' => 5,
    'usec' => 0
]);

socket_sendto($socket, $cmd, strlen($cmd), 0, $TELLO_IP, $TELLO_PORT);

$buf = '';
$from = '';
$port = 0;

if(socket_recvfrom($socket, $buf, 1024, 0, $from, $port) === false){
    $buf = 'timeout ou erro';
}

socket_close($socket);

echo json_encode([
    'status' => 'ok',
    'response' => $buf
]);
?>