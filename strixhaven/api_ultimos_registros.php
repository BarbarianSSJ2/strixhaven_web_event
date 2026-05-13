<?php
// api_ultimos_registros.php
// Este archivo responde a las peticiones AJAX de la pantalla de registro para detectar nuevos inscritos en tiempo real y el estado del evento.
require 'conexion.php';
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);
$last_id = isset($data['last_id']) ? (int)$data['last_id'] : 0;
$init = isset($data['init']) ? $data['init'] : false;

try {
    // Obtenemos las configuraciones del evento
    $stmtConfig = $pdo->query("SELECT clave, valor FROM configuracion WHERE clave IN ('dia_activo', 'registro_abierto', 'evento_terminado')");
    $configuracion = $stmtConfig->fetchAll(PDO::FETCH_KEY_PAIR);
    
    $dia_activo = $configuracion['dia_activo'] ?? '1';
    $registro_abierto = $configuracion['registro_abierto'] ?? '1';
    $evento_terminado = $configuracion['evento_terminado'] ?? '0';

    // Obtenemos el total de jugadores inscritos para el día activo
    $stmtTotal = $pdo->prepare("SELECT COUNT(*) FROM jugadores WHERE dia = ?");
    $stmtTotal->execute([$dia_activo]);
    $total_inscritos = (int)$stmtTotal->fetchColumn();

    $nuevos_jugadores = [];
    $new_last_id = $last_id;

    if ($init) {
        $stmtMax = $pdo->prepare("SELECT MAX(id) FROM jugadores WHERE dia = ?");
        $stmtMax->execute([$dia_activo]);
        $new_last_id = (int)$stmtMax->fetchColumn() ?: 0;
    } else {
        $stmtNuevos = $pdo->prepare("SELECT id, nombre, apellido, facultad FROM jugadores WHERE dia = ? AND id > ? ORDER BY id ASC");
        $stmtNuevos->execute([$dia_activo, $last_id]);
        $nuevos_jugadores = $stmtNuevos->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($nuevos_jugadores) > 0) {
            $new_last_id = (int)end($nuevos_jugadores)['id'];
        }
    }
    
    // MAGIA AUTOMÁTICA: Limpiar jugadores inactivos y contar los que siguen en el quiz
    $pdo->query("CREATE TABLE IF NOT EXISTS jugadores_activos (nombre VARCHAR(150), apellido VARCHAR(150), ultima_actividad TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, PRIMARY KEY(nombre, apellido))");
    
    // Si un celular no ha dado "pulso" en los últimos 15 segundos, lo consideramos fuera del quiz
    $pdo->query("DELETE FROM jugadores_activos WHERE ultima_actividad < (NOW() - INTERVAL 15 SECOND)");
    
    // Contamos a los que quedan
    $stmtActivos = $pdo->query("SELECT COUNT(*) FROM jugadores_activos");
    $activos = (int)$stmtActivos->fetchColumn();

    echo json_encode([
        'status' => 'success',
        'total_inscritos' => $total_inscritos,
        'nuevos_jugadores' => $nuevos_jugadores,
        'last_id' => $new_last_id,
        'dia_activo' => $dia_activo,
        'registro_abierto' => $registro_abierto,
        'evento_terminado' => $evento_terminado,
        'activos' => $activos // Le mandamos esta información al admin
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error'], JSON_UNESCAPED_UNICODE);
}
?>