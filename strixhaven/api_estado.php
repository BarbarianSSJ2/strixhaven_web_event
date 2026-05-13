<?php
// api_estado.php
// Archivo de consulta rápida para index.html para saber si el registro está abierto
require 'conexion.php';
// Agregamos el charset utf-8 al encabezado para evitar problemas de caracteres
header('Content-Type: application/json; charset=utf-8');

try {
    $stmt = $pdo->query("SELECT valor FROM configuracion WHERE clave = 'registro_abierto'");
    $abierto = $stmt->fetchColumn();
    
    // Por seguridad, si falla, asumimos que está abierto
    if ($abierto === false) $abierto = '1';
    
    // AUTO-CIERRE DE SEGURIDAD: 
    // Si el registro aparece abierto, verificamos que realmente queden kits globales.
    if ($abierto === '1') {
        $stmtLim = $pdo->query("SELECT SUM(maximo) FROM limites");
        $totalMax = $stmtLim->fetchColumn() ?: 0;
        
        $stmtJug = $pdo->query("SELECT COUNT(*) FROM jugadores");
        $totalAsignados = $stmtJug->fetchColumn() ?: 0;
        
        // Si ya se asignaron todos los kits, cerramos el registro automáticamente
        if ($totalMax - $totalAsignados <= 0) {
            $abierto = '0';
            $pdo->query("UPDATE configuracion SET valor = '0' WHERE clave = 'registro_abierto'");
        }
    }
    
    // JSON_UNESCAPED_UNICODE asegura que los acentos no se transformen en códigos raros
    echo json_encode(['status' => 'success', 'abierto' => $abierto], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    echo json_encode(['status' => 'error'], JSON_UNESCAPED_UNICODE);
}
?>