<?php
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

// Permitir solicitudes desde cualquier origen (CORS)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');


$conn = conectarDB();


$query = "SELECT id, nombre, comentario FROM " . DB_TABLE . " ORDER BY id DESC";

$result = $conn->query($query);

if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener los comentarios: ' . $conn->error]);
    $conn->close();
    exit;
}

$comentarios = [];


while ($row = $result->fetch_assoc()) {
    $comentarios[] = [
        'id' => (int)$row['id'],
        'nombre' => $row['nombre'],
        'comentario' => $row['comentario']
    ];
}


echo json_encode([
    'success' => true,
    'comentarios' => $comentarios
]);

$conn->close();
?>


