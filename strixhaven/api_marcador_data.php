<?php
// api_marcador_data.php
require 'conexion.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $stmtConfig = $pdo->query("SELECT clave, valor FROM configuracion WHERE clave IN ('dia_activo', 'evento_terminado', 'registro_abierto')");
    $configuracion = $stmtConfig->fetchAll(PDO::FETCH_KEY_PAIR);
    
    $dia_activo = $configuracion['dia_activo'] ?? '1';
    $evento_terminado = $configuracion['evento_terminado'] ?? '0';
    $registro_abierto = $configuracion['registro_abierto'] ?? '1';

    $query = "SELECT facultad, COUNT(*) as total_alumnos, SUM(partidas_ganadas) as total_puntos 
              FROM jugadores WHERE dia = ? GROUP BY facultad";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$dia_activo]);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success', 
        'dia_activo' => $dia_activo, 
        'evento_terminado' => $evento_terminado,
        'registro_abierto' => $registro_abierto,
        'data' => $resultados
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode(['status' => 'error']);
}
?>