<?php
// api_verificar_jugador.php
// Este archivo recibe el nombre de un jugador desde su celular y devuelve su facultad actual
require 'conexion.php';
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);
$nombre = trim($data['nombre'] ?? '');
$apellido = trim($data['apellido'] ?? '');

if (!empty($nombre) && !empty($apellido)) {
    try {
        // Buscamos el registro más reciente de ese jugador en la BD
        $stmt = $pdo->prepare("SELECT facultad FROM jugadores WHERE nombre = ? AND apellido = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$nombre, $apellido]);
        $jugador = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($jugador) {
            echo json_encode(['status' => 'success', 'facultad' => $jugador['facultad']], JSON_UNESCAPED_UNICODE);
            exit;
        }
    } catch (PDOException $e) {
        // Silenciamos el error para no romper la app en el celular
    }
}

echo json_encode(['status' => 'error', 'message' => 'No encontrado'], JSON_UNESCAPED_UNICODE);
?>