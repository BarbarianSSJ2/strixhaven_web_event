<?php
// api_jugadores_facultad.php
// Devuelve la lista de alumnos asignados a una facultad específica en el día activo
require 'conexion.php';
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);
$facultad = trim($data['facultad'] ?? '');

if (!empty($facultad)) {
    try {
        // Obtenemos el día activo
        $stmtConfig = $pdo->query("SELECT valor FROM configuracion WHERE clave = 'dia_activo'");
        $dia_activo = $stmtConfig->fetchColumn() ?: '1';

        // Buscamos los jugadores de esa facultad
        $stmt = $pdo->prepare("SELECT nombre, apellido FROM jugadores WHERE facultad = ? AND dia = ? ORDER BY nombre ASC");
        $stmt->execute([$facultad, $dia_activo]);
        $jugadores = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['status' => 'success', 'jugadores' => $jugadores], JSON_UNESCAPED_UNICODE);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error en la base de datos'], JSON_UNESCAPED_UNICODE);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Facultad no especificada'], JSON_UNESCAPED_UNICODE);
}
?>