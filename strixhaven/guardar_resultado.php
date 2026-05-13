<?php
// guardar_resultado.php
require 'conexion.php';
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);

$nombre = trim($data['nombre'] ?? '');
$apellido = trim($data['apellido'] ?? '');
$puntajes = $data['puntajes'] ?? [];
// NUEVO: Verificamos si se envió una elección directa
$facultad_elegida = isset($data['facultad_elegida']) ? trim($data['facultad_elegida']) : null; 

if (empty($nombre) || empty($apellido)) {
    echo json_encode(['status' => 'error', 'message' => 'Faltan datos de firma.'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $stmtConfig = $pdo->query("SELECT valor FROM configuracion WHERE clave = 'dia_activo'");
    $dia_activo = $stmtConfig->fetchColumn() ?: '1';

    $stmtGlobal = $pdo->query("SELECT facultad FROM jugadores");
    $jugadoresGlobales = $stmtGlobal->fetchAll(PDO::FETCH_ASSOC);

    $conteo_global = ['Plumargéntea' => 0, 'Prismari' => 0, 'Flosmarcitus' => 0, 'Sapiéntium' => 0, 'Quandrix' => 0];
    foreach($jugadoresGlobales as $jg) {
        if(!empty($jg['facultad']) && isset($conteo_global[$jg['facultad']])) {
            $conteo_global[$jg['facultad']]++;
        }
    }

    $stmtLim = $pdo->query("SELECT * FROM limites");
    $limites_db = $stmtLim->fetchAll(PDO::FETCH_ASSOC);
    $limites = [];
    $total_max_kits = 0;

    foreach($limites_db as $l) {
        $limites[$l['facultad']] = $l['maximo'];
        $total_max_kits += $l['maximo'];
    }

    $total_asignados = array_sum($conteo_global);
    $total_disponibles = max(0, $total_max_kits - $total_asignados);

    if ($total_disponibles <= 0) {
        echo json_encode(['status' => 'sold_out', 'message' => 'El oráculo ha sellado las puertas. Todos los kits globales se han agotado.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $facultad_asignada = '';

    // LÓGICA DE ASIGNACIÓN
    if ($facultad_elegida) {
        // MODO STAFF: Elección Directa
        $asignados = $conteo_global[$facultad_elegida] ?? 0;
        $maximo = $limites[$facultad_elegida] ?? 20;
        
        if (($maximo - $asignados) <= 0) {
            echo json_encode(['status' => 'sold_out', 'message' => "La facultad $facultad_elegida ya se ha quedado sin lugares disponibles."], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $facultad_asignada = $facultad_elegida;

    } else {
        // MODO NORMAL: Evaluación por Cuestionario
        arsort($puntajes); 
        foreach ($puntajes as $facultad => $puntos) {
            $asignados = $conteo_global[$facultad] ?? 0;
            $max = $limites[$facultad] ?? 20;

            if (($max - $asignados) > 0) {
                $facultad_asignada = $facultad;
                break;
            }
        }
        if ($facultad_asignada === '') {
            echo json_encode(['status' => 'sold_out', 'message' => 'El oráculo intentó asignarte, pero ya no hay cupo en las facultades sugeridas.'], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    // GUARDADO EN BASE DE DATOS
    $stmt = $pdo->prepare("INSERT INTO jugadores (nombre, apellido, facultad, dia) VALUES (?, ?, ?, ?)");
    
    if ($stmt->execute([$nombre, $apellido, $facultad_asignada, $dia_activo])) {
        $nuevo_id = $pdo->lastInsertId();
        
        if ($total_disponibles - 1 <= 0) {
            $pdo->query("UPDATE configuracion SET valor = '0' WHERE clave = 'registro_abierto'");
        }
        
        // MAGIA AUTOMÁTICA: Borramos al jugador de la lista de activos porque ya terminó de llenar el quiz
        $pdo->query("CREATE TABLE IF NOT EXISTS jugadores_activos (nombre VARCHAR(150), apellido VARCHAR(150), ultima_actividad TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, PRIMARY KEY(nombre, apellido))");
        $stmtDel = $pdo->prepare("DELETE FROM jugadores_activos WHERE nombre = ? AND apellido = ?");
        $stmtDel->execute([$nombre, $apellido]);

        echo json_encode(['status' => 'success', 'facultad' => $facultad_asignada, 'dia' => $dia_activo, 'id' => $nuevo_id], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al guardar en la base de datos.'], JSON_UNESCAPED_UNICODE);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error de conexión.'], JSON_UNESCAPED_UNICODE);
}
?>