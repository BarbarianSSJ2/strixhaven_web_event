<?php
// api_puntuacion.php
// Consulta el estado del registro, el marcador global, los puntos del jugador, DÍA ACTIVO y ESTADO DE KITS/EVENTO.
require 'conexion.php';
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);
$id_jugador = isset($data['id']) ? (int)$data['id'] : null;
$nombre = trim($data['nombre'] ?? '');
$apellido = trim($data['apellido'] ?? '');

try {
    // 1. Verificamos el estado global del evento
    $stmtConfig = $pdo->query("SELECT clave, valor FROM configuracion WHERE clave IN ('dia_activo', 'registro_abierto', 'evento_iniciado')");
    $configuracion = $stmtConfig->fetchAll(PDO::FETCH_KEY_PAIR);
    $dia_activo = $configuracion['dia_activo'] ?? '1';
    $registro_abierto = $configuracion['registro_abierto'] ?? '1';
    $evento_iniciado = $configuracion['evento_iniciado'] ?? '0'; // NUEVO: Saber si ya empezó la copa

    // 2. Obtenemos el marcador global de todas las facultades para el DÍA ACTIVO
    $stmtMarcador = $pdo->prepare("SELECT facultad, SUM(partidas_ganadas) as total_puntos FROM jugadores WHERE dia = ? GROUP BY facultad");
    $stmtMarcador->execute([$dia_activo]);
    $marcadorRows = $stmtMarcador->fetchAll(PDO::FETCH_ASSOC);
    
    $marcador = [];
    foreach($marcadorRows as $row) {
        if(!empty($row['facultad'])) {
            $marcador[$row['facultad']] = (int)$row['total_puntos'];
        }
    }

    // 3. Buscamos los datos específicos del jugador SOLO para el día activo
    $jugador = null;
    if ($id_jugador) {
        // NUEVO: Agregamos el campo "entregado" a la consulta
        $stmt = $pdo->prepare("SELECT id, nombre, apellido, facultad, partidas_ganadas, entregado FROM jugadores WHERE id = ? AND dia = ? LIMIT 1");
        $stmt->execute([$id_jugador, $dia_activo]);
        $jug_db = $stmt->fetch(PDO::FETCH_ASSOC);
    } else if ($nombre !== '' && $apellido !== '') {
        $stmt = $pdo->prepare("SELECT id, nombre, apellido, facultad, partidas_ganadas, entregado FROM jugadores WHERE nombre = ? AND apellido = ? AND dia = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$nombre, $apellido, $dia_activo]);
        $jug_db = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    if (isset($jug_db) && $jug_db) {
        $jugador = [
            'id' => $jug_db['id'],
            'nombre' => $jug_db['nombre'],
            'apellido' => $jug_db['apellido'],
            'facultad' => $jug_db['facultad'],
            'puntos' => (int)$jug_db['partidas_ganadas'],
            'entregado' => (int)$jug_db['entregado'] // NUEVO: Mandamos el estado del kit
        ];
    }
    
    // MAGIA AUTOMÁTICA: Si el jugador dio su nombre pero no tiene ID, ¡Está en medio del quiz!
    if ($nombre !== '' && $apellido !== '' && !$id_jugador) {
        // Creamos la tabla temporal silenciosamente si es la primera vez que se usa
        $pdo->query("CREATE TABLE IF NOT EXISTS jugadores_activos (nombre VARCHAR(150), apellido VARCHAR(150), ultima_actividad TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, PRIMARY KEY(nombre, apellido))");
        
        // Registramos su "pulso"
        $stmtAct = $pdo->prepare("INSERT INTO jugadores_activos (nombre, apellido, ultima_actividad) VALUES (?, ?, NOW()) ON DUPLICATE KEY UPDATE ultima_actividad = NOW()");
        $stmtAct->execute([$nombre, $apellido]);
    }

    echo json_encode([
        'status' => 'success',
        'registro_abierto' => $registro_abierto,
        'evento_iniciado' => $evento_iniciado,
        'dia_activo' => $dia_activo,
        'marcador' => $marcador,
        'jugador' => $jugador
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error'], JSON_UNESCAPED_UNICODE);
}
?>