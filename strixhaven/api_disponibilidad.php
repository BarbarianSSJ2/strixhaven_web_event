<?php
// api_disponibilidad.php
// Consulta los límites y la disponibilidad exacta de kits restantes para el modo Staff.
require 'conexion.php';
header('Content-Type: application/json; charset=utf-8');

try {
    // 1. Obtener inventario global actual
    $stmtGlobal = $pdo->query("SELECT facultad FROM jugadores");
    $jugadoresGlobales = $stmtGlobal->fetchAll(PDO::FETCH_ASSOC);
    
    $conteo_global = ['Plumargéntea' => 0, 'Prismari' => 0, 'Flosmarcitus' => 0, 'Sapiéntium' => 0, 'Quandrix' => 0];
    foreach($jugadoresGlobales as $jg) {
        if(!empty($jg['facultad']) && isset($conteo_global[$jg['facultad']])) {
            $conteo_global[$jg['facultad']]++;
        }
    }

    // 2. Obtener límites máximos establecidos por el admin
    $stmt = $pdo->query("SELECT * FROM limites");
    $limites_db = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $disponibilidad = [];
    foreach($limites_db as $l) {
        $fac = $l['facultad'];
        $max = $l['maximo'];
        $asignados = $conteo_global[$fac] ?? 0;
        
        $disponibilidad[$fac] = max(0, $max - $asignados);
    }

    echo json_encode(['status' => 'success', 'disponibilidad' => $disponibilidad], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error al consultar inventario.'], JSON_UNESCAPED_UNICODE);
}
?>