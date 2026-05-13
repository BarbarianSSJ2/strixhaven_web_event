<?php
// login.php
session_start();
require 'conexion.php';

// Si ya está logueado, mandarlo directo al admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin.php');
    exit;
}

$error = '';

// AUTO-INSTALADOR DE CREDENCIALES
// Revisa si ya existe un usuario admin en la base de datos. Si no, lo crea.
try {
    $stmtCheck = $pdo->query("SELECT valor FROM configuracion WHERE clave = 'admin_user'");
    if ($stmtCheck->rowCount() == 0) {
        $defaultUser = 'admin';
        $defaultPass = password_hash('strixhaven', PASSWORD_DEFAULT); // Encriptación Bcrypt
        
        $pdo->query("INSERT INTO configuracion (clave, valor) VALUES ('admin_user', '$defaultUser'), ('admin_pass', '$defaultPass')");
    }
} catch (PDOException $e) {
    $error = "Error al conectar con la base de datos.";
}

// PROCESAR EL FORMULARIO DE LOGIN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_input = trim($_POST['username'] ?? '');
    $pass_input = trim($_POST['password'] ?? '');

    if (empty($user_input) || empty($pass_input)) {
        $error = 'Por favor, ingresa tus credenciales.';
    } else {
        $stmtU = $pdo->query("SELECT valor FROM configuracion WHERE clave = 'admin_user'");
        $db_user = $stmtU->fetchColumn();

        $stmtP = $pdo->query("SELECT valor FROM configuracion WHERE clave = 'admin_pass'");
        $db_pass_hash = $stmtP->fetchColumn();

        // Verificar credenciales
        if ($user_input === $db_user && password_verify($pass_input, $db_pass_hash)) {
            $_SESSION['admin_logged_in'] = true;
            header('Location: admin.php');
            exit;
        } else {
            $error = 'El oráculo rechaza tus credenciales.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Restringido - Strixhaven</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Lora:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        html, body {
            min-height: 100vh;
            background-color: #020617;
            background-image: radial-gradient(circle at center, #1e293b 0%, #0f172a 50%, #020617 100%);
            background-attachment: fixed;
            color: #e2e8f0;
            font-family: 'Lora', serif;
        }
        .font-magical { font-family: 'Cinzel', serif; }
        .magical-glow { box-shadow: 0 0 50px rgba(139, 92, 246, 0.15); }
    </style>
</head>
<body class="flex items-center justify-center p-8 relative overflow-hidden">

    <!-- Decoración de fondo -->
    <div class="fixed inset-0 pointer-events-none opacity-20 z-0">
        <div class="absolute -top-32 -left-32 w-[600px] h-[600px] bg-purple-600/30 blur-[150px] rounded-full"></div>
        <div class="absolute -bottom-32 -right-32 w-[600px] h-[600px] bg-blue-600/30 blur-[150px] rounded-full"></div>
    </div>

    <div class="w-full max-w-md relative z-10 flex flex-col items-center">
        
        <div class="bg-slate-900/80 backdrop-blur-xl border border-white/10 rounded-[3rem] p-10 w-full magical-glow relative overflow-hidden shadow-2xl">
            <div class="absolute inset-0 bg-gradient-to-b from-purple-500/10 to-transparent pointer-events-none"></div>
            
            <div class="flex justify-center mb-6 relative z-10">
                <img src="img/strix.png" alt="Strixhaven Logo" class="w-24 object-contain drop-shadow-md">
            </div>
            
            <h1 class="text-2xl md:text-3xl font-black font-magical text-white tracking-widest uppercase text-center drop-shadow-md mb-2">Gran Archivo</h1>
            <h2 class="text-purple-400 tracking-[0.2em] uppercase text-xs text-center mb-8">Acceso de Administrador</h2>

            <?php if($error): ?>
                <div class="bg-red-950/50 border border-red-500/50 text-red-400 p-3 rounded-xl text-center text-sm font-bold mb-6">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" class="relative z-10 flex flex-col gap-5">
                
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-2">Identificación</label>
                    <input type="text" name="username" placeholder="Usuario..." required autofocus
                           class="w-full bg-slate-950/50 border border-slate-700 text-white rounded-2xl px-5 py-4 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all placeholder-slate-600">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-2">Palabra de Paso</label>
                    <input type="password" name="password" placeholder="Contraseña..." required
                           class="w-full bg-slate-950/50 border border-slate-700 text-white rounded-2xl px-5 py-4 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all placeholder-slate-600">
                </div>

                <button type="submit" class="mt-4 w-full bg-purple-600 hover:bg-purple-500 text-white font-magical font-bold uppercase tracking-widest py-4 rounded-2xl transition-colors shadow-[0_0_20px_rgba(147,51,234,0.3)] hover:shadow-[0_0_30px_rgba(147,51,234,0.5)]">
                    Desbloquear
                </button>
                
            </form>
        </div>

    </div>

</body>
</html>