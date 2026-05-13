<?php
// pantalla_registro.php
// Actúa como endpoint AJAX y como Pantalla Única de Proyección (SPA) para Registro, Lore, Marcador y Ganador.
require 'conexion.php';

if (isset($_GET['ajax'])) {
    header('Content-Type: application/json; charset=utf-8');
    
    $data = json_decode(file_get_contents('php://input'), true);
    $last_id = isset($data['last_id']) ? (int)$data['last_id'] : 0;
    $init = isset($data['init']) ? $data['init'] : false;

    // Obtener estado global del evento
    $stmtConfig = $pdo->query("SELECT clave, valor FROM configuracion WHERE clave IN ('dia_activo', 'registro_abierto', 'evento_iniciado', 'evento_terminado')");
    $configuracion = $stmtConfig->fetchAll(PDO::FETCH_KEY_PAIR);
    
    $dia_activo = $configuracion['dia_activo'] ?? '1';

    // Contar total de inscritos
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

    echo json_encode([
        'status' => 'success',
        'config' => [
            'registro_abierto' => $configuracion['registro_abierto'] ?? '1',
            'evento_iniciado' => $configuracion['evento_iniciado'] ?? '0',
            'evento_terminado' => $configuracion['evento_terminado'] ?? '0'
        ],
        'total_inscritos' => $total_inscritos,
        'nuevos_jugadores' => $nuevos_jugadores,
        'last_id' => $new_last_id
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Central - Strixhaven</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Lora:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        /* ESTILOS GLOBALES */
        html, body {
            min-height: 100vh;
            background-color: #020617;
            background-image: radial-gradient(circle at center, #1e293b 0%, #0f172a 50%, #020617 100%);
            background-attachment: fixed;
            color: #e2e8f0;
            font-family: 'Lora', serif;
            overflow: hidden;
        }

        .font-magical { font-family: 'Cinzel', serif; }
        .magical-glow { box-shadow: 0 0 50px rgba(245, 158, 11, 0.15); }
        
        /* TRANSICIONES DEL CARRUSEL */
        .fade-transition { transition: opacity 1s ease-in-out, transform 1s ease-in-out; }
        .slide-hidden { opacity: 0; transform: translateY(20px) scale(0.95); pointer-events: none; position: absolute; }
        .slide-visible { opacity: 1; transform: translateY(0) scale(1); position: relative; z-index: 10; }

        /* ANIMACIONES ALERTA DE JUGADOR */
        @keyframes modalEnter {
            0% { opacity: 0; backdrop-filter: blur(0px); }
            100% { opacity: 1; backdrop-filter: blur(20px); }
        }
        @keyframes crestScale {
            0% { transform: scale(0.5) translateY(50px); opacity: 0; filter: blur(10px); }
            50% { transform: scale(1.1) translateY(-10px); opacity: 1; filter: blur(0px); }
            100% { transform: scale(1) translateY(0); opacity: 1; filter: blur(0px); }
        }
        @keyframes textGlow {
            0%, 100% { text-shadow: 0 0 20px currentColor; }
            50% { text-shadow: 0 0 40px currentColor, 0 0 10px white; }
        }
        .modal-active { animation: modalEnter 0.8s forwards; }
        .crest-active { animation: crestScale 1.2s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; }
        .glow-active { animation: textGlow 3s infinite ease-in-out; }

        /* GESTIÓN DE VISTAS CINEMATOGRÁFICAS (SPA) */
        .vista-pantalla { width: 100%; }
        .pantalla-activa { position: relative; z-index: 10; opacity: 1; display: flex !important; }
        .pantalla-oculta { display: none !important; opacity: 0; }

        /* NUEVO: El Telón Cinematográfico */
        #cinematic-curtain {
            position: fixed;
            inset: 0;
            background-color: #020617;
            z-index: 100;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s ease-in-out;
        }
        .curtain-down { opacity: 1 !important; pointer-events: auto !important; }

        /* ESTILOS DE MARCADOR */
        .magical-card { background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(12px); border-radius: 2.5rem; transition: all 0.5s ease; }
        .magical-card:hover { transform: translateY(-10px); box-shadow: 0 0 30px rgba(245, 158, 11, 0.15); }
        .number-update { animation: pulseGrow 1s ease-out; }
        @keyframes pulseGrow {
            0% { transform: scale(1); color: inherit; }
            50% { transform: scale(1.3); color: #f59e0b; text-shadow: 0 0 20px #f59e0b; }
            100% { transform: scale(1); color: inherit; }
        }

        /* ESTILOS DE GANADOR Y MAGIA SUPREMA */
        .winner-card { background: rgba(2, 6, 23, 0.75); backdrop-filter: blur(25px); transition: box-shadow 1s ease, border-color 1s ease; }
        .animate-victory { animation: victoryPulse 6s infinite ease-in-out; transition: background 1s ease; }
        @keyframes victoryPulse {
            0%, 100% { opacity: 0.15; transform: scale(1); }
            50% { opacity: 0.30; transform: scale(1.05); }
        }
        .scroll-container { height: 45vh; position: relative; overflow: hidden; mask-image: linear-gradient(to bottom, transparent, black 10%, black 90%, transparent); }
        .scroll-content { display: flex; flex-direction: column; gap: 1rem; animation: infiniteScroll 30s linear infinite; }
        @keyframes infiniteScroll { 0% { transform: translateY(0); } 100% { transform: translateY(-50%); } }
        .scroll-container:hover .scroll-content { animation-play-state: paused; }
        .fade-change { animation: fadeChange 1s forwards; }
        @keyframes fadeChange { 0% { opacity: 0; transform: scale(0.9); } 100% { opacity: 1; transform: scale(1); } }

        /* ANIMACIONES DE ORBES DE LUZ Y PARTÍCULAS DINÁMICAS */
        @keyframes orbit1 {
            0% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(50px, -50px) scale(1.2); }
            66% { transform: translate(-50px, 30px) scale(0.8); }
            100% { transform: translate(0, 0) scale(1); }
        }
        @keyframes orbit2 {
            0% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(-40px, 60px) scale(1.1); }
            66% { transform: translate(60px, -40px) scale(0.9); }
            100% { transform: translate(0, 0) scale(1); }
        }
        .animate-orb-1 { animation: orbit1 10s infinite ease-in-out; }
        .animate-orb-2 { animation: orbit2 14s infinite ease-in-out; }

        @keyframes floatingSparkle {
            0% { transform: translate(0, 0) scale(0); opacity: 0; }
            20% { opacity: 0.8; transform: translate(calc(var(--tx) * 0.2), calc(var(--ty) * 0.2)) scale(1.2); }
            50% { opacity: 1; transform: translate(calc(var(--tx) * 0.5), calc(var(--ty) * 0.5)) scale(0.8); }
            80% { opacity: 0.8; transform: translate(calc(var(--tx) * 0.8), calc(var(--ty) * 0.8)) scale(1.2); }
            100% { transform: translate(var(--tx), var(--ty)) scale(0); opacity: 0; }
        }
    </style>
</head>
<body class="flex items-center justify-center p-8 relative">

    <!-- Telón de Fondo Cinematográfico -->
    <div id="cinematic-curtain"></div>

    <div class="fixed inset-0 pointer-events-none opacity-20 z-0">
        <div class="absolute -top-32 -left-32 w-[600px] h-[600px] bg-amber-500/20 blur-[150px] rounded-full"></div>
        <div class="absolute -bottom-32 -right-32 w-[600px] h-[600px] bg-purple-500/20 blur-[150px] rounded-full"></div>
    </div>

    <!-- CONTENEDOR PRINCIPAL DE VISTAS -->
    <div id="contenedor-vistas" class="w-full relative z-10 flex items-center justify-center min-h-[85vh]">

        <!-- VISTA 1: REGISTRO (QR y Carrusel) -->
        <div id="pantalla-espera" class="pantalla-activa vista-pantalla grid-cols-1 lg:grid-cols-2 gap-12 items-center w-full max-w-7xl mx-auto">
            <div class="bg-slate-900/60 backdrop-blur-md border border-white/10 rounded-[3rem] p-10 flex flex-col items-center text-center magical-glow relative overflow-hidden w-full">
                <div class="absolute inset-0 bg-gradient-to-b from-amber-500/5 to-transparent pointer-events-none"></div>
                <img src="img/strix.png" alt="Strixhaven Logo" onclick="toggleFullScreen()" title="Pantalla Completa" class="w-32 mb-6 object-contain drop-shadow-md cursor-pointer hover:scale-110 transition-transform">
                <h1 class="text-3xl md:text-5xl font-black font-magical text-amber-500 tracking-widest uppercase drop-shadow-md mb-2">Strixhaven</h1>
                <h2 class="text-slate-300 tracking-[0.3em] uppercase text-sm md:text-base mb-8">Ceremonia de Selección</h2>
                <div class="bg-white p-4 rounded-3xl shadow-2xl mb-8 transform hover:scale-105 transition-transform">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=https://ericportnoy.gg/strixhaven/index.html" alt="Código QR" class="w-48 h-48 md:w-64 md:h-64 object-contain rounded-2xl">
                </div>
                <p class="font-magical text-amber-400 text-lg md:text-xl tracking-wider uppercase mb-8 animate-pulse">Escanea para descubrir tu magia</p>
                <div class="w-full border-t border-white/10 pt-8 flex flex-col items-center">
                    <span class="text-slate-500 font-magical text-xs tracking-[0.2em] uppercase mb-2">Alumnos Inscritos Hoy</span>
                    <span id="contador-total" class="text-5xl md:text-7xl font-black text-white drop-shadow-[0_0_15px_rgba(255,255,255,0.3)] tracking-tighter">0</span>
                </div>
            </div>
            <div class="flex flex-col justify-center items-center h-full relative w-full" id="carrusel-casas">
                <!-- JS inyectará los slides -->
            </div>
        </div>

        <!-- VISTA 2: LORE Y PREPARACIÓN -->
        <div id="pantalla-lore" class="pantalla-oculta vista-pantalla flex-col items-center w-full max-w-7xl mx-auto">
            <div class="text-center mb-16 w-full">
                <img src="img/strix.png" alt="Strixhaven" onclick="toggleFullScreen()" title="Pantalla Completa" class="w-24 mx-auto mb-6 opacity-80 object-contain drop-shadow-md cursor-pointer hover:scale-110 hover:opacity-100 transition-all">
                <h1 class="text-3xl md:text-5xl font-black font-magical text-slate-200 tracking-widest uppercase drop-shadow-[0_0_20px_rgba(255,255,255,0.4)] mb-4">Los registros han terminado</h1>
                <div class="w-24 h-1 bg-amber-600/50 mx-auto mb-6 rounded-full"></div>
                <p class="text-amber-400 text-xl md:text-3xl font-magical drop-shadow-md mb-4 tracking-wide">La Copa de las Facultades está por iniciar.</p>
                <p class="text-slate-300 text-lg md:text-xl tracking-wider font-light">Por favor, toma asiento y prepárate para armar tu mazo.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-6 md:gap-8 w-full px-4" id="grid-lore-facultades">
                <!-- JS inyectará las tarjetas -->
            </div>
        </div>

        <!-- VISTA 3: MARCADOR GENERAL -->
        <div id="pantalla-marcador" class="pantalla-oculta vista-pantalla flex-col items-center w-full max-w-7xl mx-auto">
            <header class="text-center mb-12 relative w-full">
                <img src="img/strix.png" alt="Strixhaven" onclick="toggleFullScreen()" title="Pantalla Completa" class="mx-auto w-24 md:w-32 mb-4 object-contain drop-shadow-md cursor-pointer hover:scale-110 transition-transform">
                <h1 class="text-4xl md:text-6xl font-bold font-magical text-amber-500 tracking-widest uppercase drop-shadow-md">LA COPA DE LAS FACULTADES</h1>
                <p id="marcador-texto-dia" class="text-slate-400 italic tracking-[0.3em] uppercase text-xs mt-2">Día de competición activo: --</p>
            </header>
            <div id="grid-facultades-marcador" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6 md:gap-8 w-full">
                <!-- JS inyectará las tarjetas de marcador -->
            </div>
        </div>

        <!-- VISTA 4: GANADOR -->
        <div id="pantalla-ganador" class="pantalla-oculta vista-pantalla flex-col items-center w-full max-w-5xl mx-auto relative">
            
            <!-- MAGIA SUPREMA: Orbes de Luz Dinámicos -->
            <div id="ganador-orbs-container" class="absolute inset-0 pointer-events-none z-0 flex items-center justify-center opacity-0 transition-opacity duration-1000">
                <div id="orb-1" class="absolute w-[300px] h-[300px] md:w-[600px] md:h-[600px] blur-[80px] md:blur-[120px] rounded-full opacity-40 mix-blend-screen animate-orb-1 transition-colors duration-1000"></div>
                <div id="orb-2" class="absolute w-[250px] h-[250px] md:w-[500px] md:h-[500px] blur-[60px] md:blur-[100px] rounded-full opacity-30 mix-blend-screen animate-orb-2 transition-colors duration-1000"></div>
            </div>

            <!-- MAGIA SUPREMA: Sistema Generador de Partículas/Chispas flotantes -->
            <div id="sparkles-container" class="absolute inset-0 pointer-events-none z-20 overflow-hidden">
                <!-- JS inyectará las chispas dinámicas aquí -->
            </div>

            <header class="text-center mb-8 relative z-30 w-full">
                <img src="img/strix.png" alt="Strixhaven" onclick="toggleFullScreen()" title="Pantalla Completa" class="absolute -top-12 left-1/2 transform -translate-x-1/2 w-16 opacity-30 hover:opacity-100 object-contain drop-shadow-md cursor-pointer transition-opacity">
                <h2 class="font-magical text-amber-500 tracking-[0.4em] uppercase text-lg md:text-xl mb-2 drop-shadow-md mt-6">G L O R I A &nbsp; P A R A</h2>
                <h1 id="ganador-titulo-facultad" class="font-magical text-5xl md:text-7xl font-black text-white tracking-tighter drop-shadow-[0_0_30px_rgba(255,255,255,0.4)] transition-all fade-change">FACULTAD</h1>
                <div class="h-1 w-48 bg-gradient-to-r from-transparent via-amber-600 to-transparent mx-auto mt-4"></div>
            </header>
            
            <div id="ganador-tarjeta-principal" class="winner-card border-2 md:border-4 rounded-[2.5rem] md:rounded-[3rem] overflow-hidden relative w-full max-h-[70vh] flex flex-col transition-all duration-1000 z-30">
                <div id="ganador-bg-gradiente" class="absolute inset-0 animate-victory transition-all duration-1000"></div>
                <div class="relative z-10 p-6 md:p-10 flex flex-col md:flex-row items-stretch gap-8 lg:gap-12 flex-grow h-full">
                    <div class="w-full md:w-5/12 flex flex-col items-center justify-center text-center">
                        <div class="relative mb-8">
                            <div class="absolute inset-0 bg-white/10 blur-[60px] rounded-full scale-125 animate-pulse"></div>
                            <!-- El filtro drop-shadow se inyectará aquí dinámicamente -->
                            <img id="ganador-img-logo" src="" alt="Escudo Ganador" class="w-48 h-48 md:w-56 md:h-56 object-contain relative z-10 transition-all duration-700 fade-change">
                        </div>
                        <div class="bg-black/60 backdrop-blur-xl px-8 py-5 rounded-3xl border border-white/20 shadow-xl w-full">
                            <span class="block font-magical text-amber-500 text-sm md:text-base tracking-[0.2em] mb-1 uppercase">Puntos de Victoria</span>
                            <span id="ganador-texto-puntos" class="text-6xl md:text-7xl font-black text-white tracking-tighter drop-shadow-md inline-block">0</span>
                        </div>
                    </div>
                    <div class="w-full md:w-7/12 flex flex-col h-full overflow-hidden">
                        <div class="flex items-center justify-between mb-4 border-b border-white/10 pb-3">
                            <h3 class="font-magical text-2xl text-slate-100 tracking-wider uppercase">Legión de Campeones</h3>
                            <div class="flex flex-col items-end">
                                <span id="ganador-texto-dia" class="text-[10px] font-magical text-amber-500 uppercase tracking-widest mb-1">Día --</span>
                                <span id="ganador-texto-alumnos" class="text-xs font-magical bg-white/10 px-3 py-1 rounded-full text-slate-300 border border-white/10 inline-block">0 Alumnos</span>
                            </div>
                        </div>
                        <div class="scroll-container flex-grow relative overflow-hidden">
                            <div id="ganador-contenedor-scroll" class="scroll-content absolute w-full flex flex-col gap-4">
                                <!-- JS inyectará la lista -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ALERTA DE NUEVO JUGADOR -->
    <div id="alerta-nuevo-mago" class="fixed inset-0 z-50 flex items-center justify-center p-8 bg-black/80 backdrop-blur-xl hidden">
        <div id="nuevo-mago-fondo" class="absolute inset-0 opacity-30 transition-colors duration-1000"></div>
        <div class="w-full max-w-4xl text-center relative z-10 flex flex-col items-center">
            <span class="font-magical text-amber-500 text-xl md:text-2xl tracking-[0.5em] uppercase mb-8 md:mb-12 opacity-90 drop-shadow-md">El oráculo ha hablado</span>
            <div class="relative w-64 h-64 md:w-80 md:h-80 mb-8 md:mb-12 flex justify-center items-center">
                <div id="nuevo-mago-glow" class="absolute inset-0 rounded-full blur-[60px] opacity-0 transition-opacity duration-1000"></div>
                <img id="nuevo-mago-logo" src="" alt="Escudo" class="w-full h-full object-contain relative z-10 drop-shadow-2xl">
            </div>
            <h2 id="nuevo-mago-facultad" class="font-magical text-4xl md:text-6xl font-black uppercase tracking-widest text-white mb-4 drop-shadow-lg glow-active">Facultad</h2>
            <h1 id="nuevo-mago-nombre" class="text-5xl md:text-7xl font-bold font-magical text-amber-400 drop-shadow-[0_0_20px_rgba(245,158,11,0.5)] mb-10 truncate w-full max-w-3xl px-4">Nombre del Alumno</h1>
            <div class="bg-black/60 border border-white/20 px-10 py-5 rounded-full shadow-2xl backdrop-blur-md">
                <p id="nuevo-mago-mensaje" class="text-xl md:text-2xl italic text-slate-200">Mensaje de bienvenida...</p>
            </div>
        </div>
    </div>

    <script>
        function toggleFullScreen() {
            if (!document.fullscreenElement) {
                if (document.documentElement.requestFullscreen) document.documentElement.requestFullscreen();
                else if (document.documentElement.webkitRequestFullscreen) document.documentElement.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
            } else {
                if (document.exitFullscreen) document.exitFullscreen();
                else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
            }
        }

        const facultadesData = {
            "Plumargéntea": { 
                logo: "img/plumargenta.png", 
                frase: "La pluma es más afilada que la espada.",
                colorFrase: "text-slate-300", colorModal: "bg-slate-800", colorGlow: "bg-slate-300",
                colorMarcador: "from-slate-900 to-slate-800", borderMarcador: "border-slate-500", glowGanador: "rgba(255,255,255,0.2)",
                colorHex: "#f8fafc", // Blanco plateado súper brillante
                mensajes: ["¡Tu ambición te precede, {nombre}!", "La tinta fluye a tu favor, {nombre}. Demuestra tu valía.", "Un líder nato se une a nuestras filas hoy: {nombre}."]
            },
            "Prismari": { 
                logo: "img/prismari.png", 
                frase: "La magia es nuestra obra maestra.",
                colorFrase: "text-red-400", colorModal: "bg-red-900", colorGlow: "bg-red-500",
                colorMarcador: "from-blue-900 to-red-900", borderMarcador: "border-red-500/50", glowGanador: "rgba(239,68,68,0.4)",
                colorHex: "#ef4444", // Rojo intenso
                mensajes: ["¡Que tu arte ilumine todo el campus, {nombre}!", "El escenario principal es tuyo, {nombre}.", "Una chispa de genialidad pura ha llegado: {nombre}."]
            },
            "Flosmarcitus": { 
                logo: "img/flosmarcitus.png", 
                frase: "De la decadencia surge nueva vida.",
                colorFrase: "text-emerald-400", colorModal: "bg-green-950", colorGlow: "bg-green-500",
                colorMarcador: "from-green-950 to-emerald-900", borderMarcador: "border-green-700/50", glowGanador: "rgba(16,185,129,0.4)",
                colorHex: "#10b981", // Esmeralda vibrante
                mensajes: ["El ciclo vital te da la bienvenida, {nombre}.", "Tus raíces crecerán profundas y fuertes aquí, {nombre}.", "La naturaleza salvaje te abraza, {nombre}."]
            },
            "Sapiéntium": { 
                logo: "img/sapientum.png", 
                frase: "En el pasado yacen las respuestas del futuro.",
                colorFrase: "text-orange-400", colorModal: "bg-orange-950", colorGlow: "bg-orange-500",
                colorMarcador: "from-red-950 to-orange-900", borderMarcador: "border-orange-600/50", glowGanador: "rgba(249,115,22,0.4)",
                colorHex: "#f97316", // Naranja fuego
                mensajes: ["Tu legado histórico comienza hoy mismo, {nombre}.", "Los espíritus antiguos te saludan con honor, {nombre}.", "Desentierra verdades que cambiarán el mundo, {nombre}."]
            },
            "Quandrix": { 
                logo: "img/quandrix.png", 
                frase: "El multiverso es una ecuación por resolver.",
                colorFrase: "text-cyan-400", colorModal: "bg-teal-950", colorGlow: "bg-cyan-500",
                colorMarcador: "from-teal-950 to-cyan-900", borderMarcador: "border-cyan-600/50", glowGanador: "rgba(6,182,212,0.4)",
                colorHex: "#06b6d4", // Cyan matemático brillante
                mensajes: ["Tu potencial se calcula como infinito, {nombre}.", "Todas las variables han convergido perfectamente en ti, {nombre}.", "Reescribe las leyes de la realidad, {nombre}."]
            }
        };

        let currentSlide = 0;
        const facultadesKeys = Object.keys(facultadesData);

        function construirInterfaces() {
            const contCarrusel = document.getElementById("carrusel-casas");
            const contLore = document.getElementById("grid-lore-facultades");
            const contMarcador = document.getElementById("grid-facultades-marcador");
            
            let htmlCarrusel = '', htmlLore = '', htmlMarcador = '';

            facultadesKeys.forEach((fac, index) => {
                const data = facultadesData[fac];
                
                // 1. Carrusel
                const visibilityClass = index === 0 ? 'slide-visible' : 'slide-hidden';
                htmlCarrusel += `
                    <div id="slide-${index}" class="flex flex-col items-center text-center fade-transition ${visibilityClass} w-full">
                        <img src="${data.logo}" class="w-64 h-64 md:w-80 md:h-80 object-contain drop-shadow-[0_0_30px_rgba(255,255,255,0.15)] mb-8">
                        <h2 class="text-4xl md:text-5xl font-black font-magical uppercase tracking-widest text-white mb-4 drop-shadow-md">${fac}</h2>
                        <p class="text-xl md:text-3xl italic ${data.colorFrase} font-light tracking-wide px-4 text-balance">"${data.frase}"</p>
                    </div>`;

                // 2. Lore
                htmlLore += `
                    <div class="bg-slate-900/60 backdrop-blur-sm border border-white/5 rounded-3xl p-6 flex flex-col items-center text-center shadow-lg transform transition-transform hover:-translate-y-2 w-full">
                        <img src="${data.logo}" class="w-20 h-20 md:w-28 md:h-28 mb-4 object-contain drop-shadow-md opacity-90">
                        <h3 class="font-magical font-bold text-slate-200 text-lg md:text-xl tracking-wider mb-2">${fac}</h3>
                        <p class="text-xs md:text-sm ${data.colorFrase} italic opacity-80">"${data.frase}"</p>
                    </div>`;

                // 3. Marcador
                htmlMarcador += `
                    <div id="card-marcador-${fac}" class="magical-card border ${data.borderMarcador} p-6 md:p-8 flex flex-col items-center text-center relative overflow-hidden group w-full">
                        <div class="absolute -inset-24 bg-gradient-to-br ${data.colorMarcador} opacity-10 group-hover:opacity-20 blur-3xl transition-opacity duration-700"></div>
                        <img src="${data.logo}" class="w-20 h-20 md:w-24 md:h-24 mb-6 transition-transform group-hover:scale-110 drop-shadow-md relative z-10">
                        <h3 class="font-magical text-lg md:text-xl text-white mb-8 relative z-10">${fac}</h3>
                        <div class="relative z-10 w-full space-y-6">
                            <div class="flex flex-col">
                                <span class="text-[0.65rem] font-magical text-slate-500 uppercase tracking-widest mb-1">Alumnos</span>
                                <span id="alumnos-marcador-${fac}" class="text-3xl font-bold text-slate-200 transition-transform duration-300 inline-block">0</span>
                            </div>
                            <div class="flex flex-col pt-4 border-t border-white/5">
                                <span class="text-[0.65rem] font-magical text-amber-600 uppercase tracking-widest mb-1">Puntos de Victoria</span>
                                <span id="puntos-marcador-${fac}" class="text-5xl font-black text-amber-500 drop-shadow-md transition-transform duration-300 inline-block">0</span>
                            </div>
                        </div>
                    </div>`;
            });
            
            contCarrusel.innerHTML = htmlCarrusel;
            contLore.innerHTML = htmlLore;
            contMarcador.innerHTML = htmlMarcador;
        }

        function rotarCarrusel() {
            if(currentView !== 'espera') return;
            document.getElementById(`slide-${currentSlide}`).classList.replace('slide-visible', 'slide-hidden');
            currentSlide = (currentSlide + 1) % facultadesKeys.length;
            document.getElementById(`slide-${currentSlide}`).classList.replace('slide-hidden', 'slide-visible');
        }

        // LÓGICA DE TRANSICIÓN DE VISTAS (NUEVA COREOGRAFÍA CINEMATOGRÁFICA)
        let currentView = 'espera';
        let isTransitioningView = false; 

        function actualizarVistas(target) {
            if (currentView === target || isTransitioningView) return;
            isTransitioningView = true;

            const curtain = document.getElementById('cinematic-curtain');
            const oldView = document.getElementById(`pantalla-${currentView}`);
            const newView = document.getElementById(`pantalla-${target}`);

            // PASO 1: Bajar el telón negro
            curtain.classList.add('curtain-down');

            // PASO 2: Ocultar y mostrar elementos mientras está oscuro
            setTimeout(() => {
                // Esconder la vista vieja por completo
                oldView.classList.replace('pantalla-activa', 'pantalla-oculta');
                
                // Montar la nueva vista
                newView.classList.replace('pantalla-oculta', 'pantalla-activa');
                
                // Forzar el redibujado
                void newView.offsetWidth;
                
                // Actualizar la referencia de la vista actual
                currentView = target;

                // PASO 3: Levantar el telón para revelar la nueva pantalla
                curtain.classList.remove('curtain-down');
                
                // Liberar el candado
                setTimeout(() => { isTransitioningView = false; }, 500); 

            }, 500); // 500ms es el tiempo que tarda el telón en bajar
        }

        // MAGIA SUPREMA: Creador de partículas dinámicas para la victoria
        function crearParticulasMagicas(colorHex) {
            const container = document.getElementById('sparkles-container');
            if (!container) return;
            container.innerHTML = ''; // Limpiar partículas de la victoria anterior
            
            // Generamos 60 partículas individuales
            for(let i = 0; i < 60; i++) {
                const sparkle = document.createElement('div');
                const size = Math.random() * 4 + 2; 
                
                sparkle.className = 'absolute rounded-full opacity-0 mix-blend-screen';
                sparkle.style.width = `${size}px`;
                sparkle.style.height = `${size}px`;
                sparkle.style.backgroundColor = colorHex;
                sparkle.style.boxShadow = `0 0 ${size*2}px ${colorHex}, 0 0 ${size*4}px ${colorHex}`;
                
                // Posición inicial aleatoria por toda la pantalla
                sparkle.style.left = `${Math.random() * 100}%`;
                sparkle.style.top = `${Math.random() * 100}%`;
                
                // Animación y duración aleatorias para que cada una sea única
                const duration = Math.random() * 6 + 4; // Entre 4 y 10 segundos
                const delay = Math.random() * 5; // Entre 0 y 5 segundos
                
                sparkle.style.animation = `floatingSparkle ${duration}s ease-in-out ${delay}s infinite`;
                
                // Vectores de desplazamiento aleatorio
                sparkle.style.setProperty('--tx', `${(Math.random() - 0.5) * 400}px`);
                sparkle.style.setProperty('--ty', `${(Math.random() - 0.5) * 400 - 150}px`); // Tendencia a subir
                
                container.appendChild(sparkle);
            }
        }

        let lastId = 0;
        let queueNuevosMagos = [];
        let isAnimating = false;

        async function inicializarPantalla() {
            construirInterfaces();
            setInterval(rotarCarrusel, 5000); 

            try {
                const res = await fetch('pantalla_registro.php?ajax=true', {
                    method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ init: true })
                });
                const data = await res.json();
                
                if (data.status === 'success') {
                    lastId = data.last_id;
                    actualizarContador(data.total_inscritos);
                    ejecutarLogicaDeEstado(data.config);
                }
            } catch (e) { }

            setInterval(syncEstadoGlobal, 3000); 
        }

        function ejecutarLogicaDeEstado(config) {
            let targetView = 'espera';
            if (config.evento_terminado === '1') targetView = 'ganador';
            else if (config.evento_iniciado === '1') targetView = 'marcador';
            else if (config.registro_abierto === '0') targetView = 'lore';

            actualizarVistas(targetView);

            if (targetView === 'marcador') actualizarDatosMarcador();
            else if (targetView === 'ganador') actualizarDatosGanador();
        }

        async function syncEstadoGlobal() {
            if (isAnimating) return; 

            try {
                const res = await fetch('pantalla_registro.php?ajax=true', {
                    method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ last_id: lastId })
                });
                const data = await res.json();
                
                if (data.status === 'success') {
                    ejecutarLogicaDeEstado(data.config);

                    if (currentView === 'espera' || currentView === 'lore') {
                        if (data.nuevos_jugadores.length > 0) {
                            lastId = data.last_id;
                            if (data.config.registro_abierto === '1') queueNuevosMagos.push(...data.nuevos_jugadores);
                        }
                        actualizarContador(data.total_inscritos);
                        if (queueNuevosMagos.length > 0 && !isAnimating) mostrarSiguienteMago();
                    }
                }
            } catch (e) {}
        }

        function actualizarContador(numero) {
            const contador = document.getElementById("contador-total");
            if (parseInt(contador.innerText) !== numero) {
                contador.innerText = numero;
                contador.style.transform = "scale(1.2)";
                setTimeout(() => { contador.style.transform = "scale(1)"; }, 300);
            }
        }

        async function actualizarDatosMarcador() {
            try {
                const res = await fetch('api_marcador_data.php');
                const json = await res.json();

                if (json.status === 'success') {
                    document.getElementById('marcador-texto-dia').innerText = `Día de competición activo: ${json.dia_activo}`;
                    
                    const newData = {};
                    json.data.forEach(row => {
                        newData[row.facultad] = {
                            alumnos: parseInt(row.total_alumnos),
                            puntos: parseInt(row.total_puntos) || 0
                        };
                    });

                    facultadesKeys.forEach(fac => {
                        const countAlumnos = newData[fac] ? newData[fac].alumnos : 0;
                        const countPuntos = newData[fac] ? newData[fac].puntos : 0;

                        const elAlumnos = document.getElementById(`alumnos-marcador-${fac}`);
                        const elPuntos = document.getElementById(`puntos-marcador-${fac}`);

                        if (parseInt(elAlumnos.innerText) !== countAlumnos) {
                            elAlumnos.innerText = countAlumnos;
                            elAlumnos.classList.remove('number-update');
                            void elAlumnos.offsetWidth; 
                            elAlumnos.classList.add('number-update');
                        }

                        if (parseInt(elPuntos.innerText) !== countPuntos) {
                            elPuntos.innerText = countPuntos;
                            elPuntos.classList.remove('number-update');
                            void elPuntos.offsetWidth; 
                            elPuntos.classList.add('number-update');
                        }
                    });

                    const sortedFacs = [...facultadesKeys].sort((a, b) => {
                        const ptsA = newData[a] ? newData[a].puntos : 0;
                        const ptsB = newData[b] ? newData[b].puntos : 0;
                        if (ptsB !== ptsA) return ptsB - ptsA;
                        const almunsA = newData[a] ? newData[a].alumnos : 0;
                        const almunsB = newData[b] ? newData[b].alumnos : 0;
                        return almunsB - almunsA;
                    });

                    sortedFacs.forEach((fac, index) => {
                        const card = document.getElementById(`card-marcador-${fac}`);
                        if(card) card.style.order = index;
                    });
                }
            } catch(e){}
        }

        let ganadorActual = "";
        let cantidadAlumnosGanador = -1;

        async function actualizarDatosGanador() {
            try {
                const res = await fetch('api_ganador_data.php');
                const data = await res.json();

                if (data.status === 'success') {
                    document.getElementById('ganador-texto-dia').innerText = `Día ${data.dia_activo}`;
                    
                    const elPuntos = document.getElementById('ganador-texto-puntos');
                    if (parseInt(elPuntos.innerText) !== data.puntos) {
                        elPuntos.innerText = data.puntos;
                        elPuntos.classList.remove('number-update');
                        void elPuntos.offsetWidth;
                        elPuntos.classList.add('number-update');
                    }

                    if (data.ganador !== ganadorActual) {
                        ganadorActual = data.ganador;
                        const nuevoEstilo = facultadesData[ganadorActual];

                        const titulo = document.getElementById('ganador-titulo-facultad');
                        titulo.innerText = ganadorActual.toUpperCase();
                        titulo.classList.remove('fade-change');
                        void titulo.offsetWidth;
                        titulo.classList.add('fade-change');

                        const tarjeta = document.getElementById('ganador-tarjeta-principal');
                        tarjeta.className = `winner-card border-2 md:border-4 ${nuevoEstilo.borderMarcador} rounded-[2.5rem] md:rounded-[3rem] overflow-hidden relative w-full max-h-[75vh] flex flex-col transition-all duration-1000 z-30`;
                        tarjeta.style.boxShadow = `0 0 80px ${nuevoEstilo.glowGanador}`;

                        document.getElementById('ganador-bg-gradiente').className = `absolute inset-0 bg-gradient-to-br ${nuevoEstilo.colorMarcador} animate-victory transition-all duration-1000`;
                        
                        const logo = document.getElementById('ganador-img-logo');
                        logo.src = nuevoEstilo.logo;
                        // MAGIA SUPREMA: Filtro de luz intensa del color exacto
                        logo.style.filter = `drop-shadow(0 0 50px ${nuevoEstilo.colorHex})`;
                        logo.classList.remove('fade-change');
                        void logo.offsetWidth;
                        logo.classList.add('fade-change');
                        
                        // MAGIA SUPREMA: Encender y pintar los Orbes
                        document.getElementById('ganador-orbs-container').classList.remove('opacity-0');
                        document.getElementById('ganador-orbs-container').classList.add('opacity-100');
                        document.getElementById('orb-1').style.backgroundColor = nuevoEstilo.colorHex;
                        document.getElementById('orb-2').style.backgroundColor = nuevoEstilo.colorHex;

                        // MAGIA SUPREMA: Generar partículas dinámicas por toda la pantalla
                        crearParticulasMagicas(nuevoEstilo.colorHex);
                    }

                    if (data.alumnos.length !== cantidadAlumnosGanador) {
                        cantidadAlumnosGanador = data.alumnos.length;
                        
                        const elCantAlumnos = document.getElementById('ganador-texto-alumnos');
                        elCantAlumnos.innerText = `${cantidadAlumnosGanador} Alumnos`;
                        elCantAlumnos.classList.remove('number-update');
                        void elCantAlumnos.offsetWidth;
                        elCantAlumnos.classList.add('number-update');

                        const contScroll = document.getElementById('ganador-contenedor-scroll');
                        let htmlLista = '';
                        
                        if (cantidadAlumnosGanador === 0) {
                            htmlLista = `<p class="text-center text-slate-400 text-xl italic py-16 uppercase tracking-widest">Nadie ha reclamado la gloria hoy...</p>`;
                        } else {
                            let listaLoop = data.alumnos;
                            if (cantidadAlumnosGanador < 10) listaLoop = [...data.alumnos, ...data.alumnos, ...data.alumnos, ...data.alumnos];
                            else listaLoop = [...data.alumnos, ...data.alumnos];

                            listaLoop.forEach(al => {
                                htmlLista += `
                                <div class="flex items-center space-x-4 bg-white/5 p-4 rounded-xl border border-white/10 shadow-md w-full">
                                    <span class="text-amber-500 font-black text-lg flex-shrink-0">✦</span>
                                    <span class="text-white text-xl md:text-2xl font-bold tracking-wide uppercase font-magical truncate w-full">
                                        ${al.nombre} ${al.apellido}
                                    </span>
                                </div>`;
                            });
                        }
                        contScroll.innerHTML = htmlLista;
                    }
                }
            } catch(e){}
        }

        // --- ANIMACIÓN DE NUEVO MAGO ---
        function mostrarSiguienteMago() {
            if (queueNuevosMagos.length === 0) return;

            isAnimating = true;
            const mago = queueNuevosMagos.shift(); 
            const facData = facultadesData[mago.facultad] || facultadesData["Plumargéntea"];
            const mensajeFinal = facData.mensajes[Math.floor(Math.random() * facData.mensajes.length)].replace("{nombre}", mago.nombre);

            document.getElementById("nuevo-mago-fondo").className = `absolute inset-0 opacity-40 transition-colors duration-1000 ${facData.colorModal}`;
            const glowEl = document.getElementById("nuevo-mago-glow");
            glowEl.className = `absolute inset-0 rounded-full blur-[70px] opacity-70 animate-pulse transition-colors duration-500 ${facData.colorGlow}`;
            
            const logo = document.getElementById("nuevo-mago-logo");
            logo.src = facData.logo;
            
            const titleElement = document.getElementById("nuevo-mago-facultad");
            titleElement.innerText = mago.facultad;
            titleElement.className = `font-magical text-4xl md:text-6xl font-black uppercase tracking-widest mb-4 drop-shadow-lg glow-active text-white`;

            document.getElementById("nuevo-mago-nombre").innerText = `${mago.nombre} ${mago.apellido}`;
            document.getElementById("nuevo-mago-mensaje").innerText = `"${mensajeFinal}"`;

            const modal = document.getElementById("alerta-nuevo-mago");
            
            // Efecto cinematográfico detrás del modal de anuncio (desenfocar el fondo)
            document.getElementById("contenedor-vistas").style.filter = 'blur(10px)';
            document.getElementById("contenedor-vistas").style.transition = 'filter 0.5s ease';

            modal.classList.remove("hidden");
            modal.classList.add("modal-active");
            
            logo.classList.remove("crest-active");
            void logo.offsetWidth; 
            logo.classList.add("crest-active");

            setTimeout(() => {
                modal.classList.remove("modal-active");
                modal.classList.add("hidden");
                
                document.getElementById("contenedor-vistas").style.filter = 'none';
                
                isAnimating = false;
                if (queueNuevosMagos.length > 0) setTimeout(mostrarSiguienteMago, 1000);
            }, 6500);
        }

        window.onload = inicializarPantalla;
    </script>
</body>
</html>