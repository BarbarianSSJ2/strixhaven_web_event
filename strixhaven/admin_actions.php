<?php
// admin_actions.php
session_start();
header('Content-Type: application/json');

// BLOQUEO DE SEGURIDAD: Solo usuarios con sesión activa pueden ejecutar acciones
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado. La sesión expiró.']);
    exit;
}

require 'conexion.php';
$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

try {
    if ($action === 'guardar_limites') {
        $limites = $data['limites'] ?? [];
        $stmt = $pdo->prepare("UPDATE limites SET maximo = ? WHERE facultad = ?");
        foreach($limites as $facultad => $maximo) {
            $stmt->execute([$maximo, $facultad]);
        }
        echo json_encode(['status' => 'success']);
    } 
    elseif ($action === 'toggle_entregado') {
        // VERIFICACIÓN: No dejar modificar si el evento ya inició
        $stmtConfig = $pdo->query("SELECT valor FROM configuracion WHERE clave = 'evento_iniciado'");
        $iniciado = $stmtConfig->fetchColumn() ?? '0';
        
        if ($iniciado === '1') {
            echo json_encode(['status' => 'error', 'message' => 'El evento ya está iniciado. Los kits no pueden ser modificados.']);
            exit;
        }

        $id = $data['id'];
        $entregado = $data['entregado'] ? 1 : 0;
        $stmt = $pdo->prepare("UPDATE jugadores SET entregado = ? WHERE id = ?");
        $stmt->execute([$entregado, $id]);
        echo json_encode(['status' => 'success']);
    } 
    elseif ($action === 'cambiar_facultad') {
        $id = $data['id'] ?? null;
        $facultad = $data['facultad'] ?? '';
        $stmt = $pdo->prepare("UPDATE jugadores SET facultad = ? WHERE id = ?");
        $stmt->execute([$facultad, $id]);
        echo json_encode(['status' => 'success']);
    }
    elseif ($action === 'actualizar_partidas') {
        $id = $data['id'] ?? null;
        $partidas = $data['partidas'] ?? 0;
        $stmt = $pdo->prepare("UPDATE jugadores SET partidas_ganadas = ? WHERE id = ?");
        $stmt->execute([$partidas, $id]);
        echo json_encode(['status' => 'success']);
    }
    elseif ($action === 'delete_jugadores') {
        $ids = $data['ids'] ?? [];
        if (!empty($ids)) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare("DELETE FROM jugadores WHERE id IN ($placeholders)");
            $stmt->execute($ids);
            echo json_encode(['status' => 'success']);
        }
    }
    elseif ($action === 'cambiar_dia') {
        $nuevoDia = $data['dia'] ?? '1';
        $stmt = $pdo->prepare("UPDATE configuracion SET valor = ? WHERE clave = 'dia_activo'");
        $stmt->execute([$nuevoDia]);
        echo json_encode(['status' => 'success']);
    }
    elseif ($action === 'toggle_registro') {
        $estado = $data['estado'] ?? '1';
        $stmt = $pdo->prepare("UPDATE configuracion SET valor = ? WHERE clave = 'registro_abierto'");
        $stmt->execute([$estado]);
        echo json_encode(['status' => 'success']);
    }
    elseif ($action === 'toggle_inicio') {
        $estado = $data['estado'] ?? '0';
        $stmt = $pdo->prepare("INSERT INTO configuracion (clave, valor) VALUES ('evento_iniciado', ?) ON DUPLICATE KEY UPDATE valor = ?");
        $stmt->execute([$estado, $estado]);
        echo json_encode(['status' => 'success']);
    }
    elseif ($action === 'toggle_evento') {
        $estado = $data['estado'] ?? '0';
        $stmt = $pdo->prepare("INSERT INTO configuracion (clave, valor) VALUES ('evento_terminado', ?) ON DUPLICATE KEY UPDATE valor = ?");
        $stmt->execute([$estado, $estado]);
        echo json_encode(['status' => 'success']);
    }
    elseif ($action === 'editar_nombre') {
        $id = $data['id'] ?? null;
        $nombre = trim($data['nombre'] ?? '');
        $apellido = trim($data['apellido'] ?? '');
        
        if ($id && $nombre && $apellido) {
            $stmt = $pdo->prepare("UPDATE jugadores SET nombre = ?, apellido = ? WHERE id = ?");
            $stmt->execute([$nombre, $apellido, $id]);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Datos incompletos o vacíos']);
        }
    }
    else {
        echo json_encode(['status' => 'error', 'message' => 'Acción no válida']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error SQL: ' . $e->getMessage()]);
}
?>