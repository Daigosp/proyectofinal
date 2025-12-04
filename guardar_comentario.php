<?php
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');


header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}


$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$comentario = isset($_POST['comentario']) ? trim($_POST['comentario']) : '';


if (empty($nombre) || empty($comentario)) {
    http_response_code(400);
    echo json_encode(['error' => 'El nombre y el comentario son requeridos']);
    exit;
}


$conn = conectarDB();


$stmt = $conn->prepare("INSERT INTO " . DB_TABLE . " (nombre, comentario) VALUES (?, ?)");

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al preparar la consulta: ' . $conn->error]);
    $conn->close();
    exit;
}


$stmt->bind_param("ss", $nombre, $comentario);


if ($stmt->execute()) {
   
    $id = $conn->insert_id;
    
 
    $result = $conn->query("SELECT id, nombre, comentario FROM " . DB_TABLE . " WHERE id = $id");
    $comentarioInsertado = $result->fetch_assoc();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'mensaje' => 'Comentario guardado exitosamente',
        'comentario' => $comentarioInsertado
    ]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Error al guardar el comentario: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>


