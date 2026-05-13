<?php
// api_ganador_data.php
require 'conexion.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $stmtConfig = $pdo->query("SELECT clave, valor FROM configuracion WHERE clave IN ('dia_activo', 'evento_terminado')");
    $configuracion = $stmtConfig->fetchAll(PDO::FETCH_KEY_PAIR);
    $dia_activo = $configuracion['dia_activo'] ?? '1';
    $evento_terminado = $configuracion['evento_terminado'] ?? '0';

    $queryWinner = "SELECT facultad, SUM(partidas_ganadas) as total_puntos 
                    FROM jugadores WHERE dia = ? GROUP BY facultad ORDER BY total_puntos DESC LIMIT 1";
    $stmtWinner = $pdo->prepare($queryWinner);
    $stmtWinner->execute([$dia_activo]);
    $ganador = $stmtWinner->fetch(PDO::FETCH_ASSOC);

    if (!$ganador) {
        echo json_encode(['status' => 'empty', 'dia_activo' => $dia_activo, 'evento_terminado' => $evento_terminado]);
        exit;
    }

    $stmtAlumnos = $pdo->prepare("SELECT nombre, apellido FROM jugadores WHERE facultad = ? AND dia = ? ORDER BY nombre ASC");
    $stmtAlumnos->execute([$ganador['facultad'], $dia_activo]);
    $alumnos = $stmtAlumnos->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success', 
        'dia_activo' => $dia_activo,
        'evento_terminado' => $evento_terminado,
        'ganador' => $ganador['facultad'],
        'puntos' => $ganador['total_puntos'] ?? 0,
        'alumnos' => $alumnos
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode(['status' => 'error']);
}
?>