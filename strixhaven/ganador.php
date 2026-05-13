<?php
// ganador.php
require 'conexion.php';

try {
    $stmtConfig = $pdo->query("SELECT valor FROM configuracion WHERE clave = 'dia_activo'");
    $dia_activo = $stmtConfig->fetchColumn() ?: '1';

    $queryWinner = "SELECT facultad, SUM(partidas_ganadas) as total_puntos 
                    FROM jugadores WHERE dia = ? GROUP BY facultad ORDER BY total_puntos DESC LIMIT 1";
    $stmtWinner = $pdo->prepare($queryWinner);
    $stmtWinner->execute([$dia_activo]);
    $ganador = $stmtWinner->fetch(PDO::FETCH_ASSOC);

    if (!$ganador) {
        die("<body style='background:#020617; color:white; font-family:sans-serif; text-align:center; padding:50px;'><h1 id='empty-msg'>El oráculo aún no tiene suficientes registros para el Día $dia_activo.</h1><script>setInterval(async()=>{ try{ const r=await fetch('api_ganador_data.php'); const d=await r.json(); if(d.evento_terminado==='0') { document.body.style.opacity=0; setTimeout(()=>{window.location.href='marcador.php'},500); } else if(d.status==='success') location.reload(); }catch(e){} }, 3000);</script></body>");
    }

    $facultadGanadora = $ganador['facultad'];
    $puntosVictoria = $ganador['total_puntos'] ?? 0;

    $stmtAlumnos = $pdo->prepare("SELECT nombre, apellido FROM jugadores WHERE facultad = ? AND dia = ? ORDER BY nombre ASC");
    $stmtAlumnos->execute([$facultadGanadora, $dia_activo]);
    $alumnos = $stmtAlumnos->fetchAll(PDO::FETCH_ASSOC);

    $dataFacultades = [
        'Plumargéntea' => ['color' => 'from-slate-900 to-slate-800', 'border' => 'border-slate-400', 'logo' => 'img/plumargenta.png', 'glow' => 'rgba(255,255,255,0.2)'],
        'Prismari' => ['color' => 'from-blue-900 to-red-900', 'border' => 'border-red-500', 'logo' => 'img/prismari.png', 'glow' => 'rgba(239,68,68,0.4)'],
        'Flosmarcitus' => ['color' => 'from-green-950 to-emerald-900', 'border' => 'border-green-600', 'logo' => 'img/flosmarcitus.png', 'glow' => 'rgba(16,185,129,0.4)'],
        'Sapiéntium' => ['color' => 'from-red-950 to-orange-900', 'border' => 'border-orange-600', 'logo' => 'img/sapientum.png', 'glow' => 'rgba(249,115,22,0.4)'],
        'Quandrix' => ['color' => 'from-teal-950 to-cyan-900', 'border' => 'border-cyan-500', 'logo' => 'img/quandrix.png', 'glow' => 'rgba(6,182,212,0.4)']
    ];

    $estilo = $dataFacultades[$facultadGanadora];

} catch (PDOException $e) { die("Error de conexión"); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campeón de Strixhaven</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Lora:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Lora', serif; overflow: hidden; transition: opacity 0.8s ease-in-out, background 1s ease; }
        .font-magical { font-family: 'Cinzel', serif; }
        
        .bg-strixhaven-dark { background: radial-gradient(circle at center, #1e293b 0%, #0f172a 50%, #020617 100%); color: #e2e8f0; }

        .winner-card {
            background: rgba(2, 6, 23, 0.75); backdrop-filter: blur(25px);
            transition: box-shadow 1s ease, border-color 1s ease;
        }

        .animate-victory { animation: victoryPulse 6s infinite ease-in-out; transition: background 1s ease; }
        @keyframes victoryPulse {
            0%, 100% { opacity: 0.15; transform: scale(1); }
            50% { opacity: 0.30; transform: scale(1.05); }
        }

        .scroll-container { height: 45vh; position: relative; overflow: hidden; mask-image: linear-gradient(to bottom, transparent, black 10%, black 90%, transparent); }
        .scroll-content { display: flex; flex-direction: column; gap: 1rem; animation: infiniteScroll 30s linear infinite; }
        @keyframes infiniteScroll { 0% { transform: translateY(0); } 100% { transform: translateY(-50%); } }
        .scroll-container:hover .scroll-content { animation-play-state: paused; }

        .number-update { animation: bounceGrow 0.5s ease-out; }
        @keyframes bounceGrow {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.3); text-shadow: 0 0 30px white; }
        }
        
        .fade-change { animation: fadeChange 1s forwards; }
        @keyframes fadeChange { 0% { opacity: 0; transform: scale(0.9); } 100% { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body class="bg-strixhaven-dark min-h-screen flex items-center justify-center p-4">

    <div class="fixed inset-0 pointer-events-none opacity-30">
        <div class="absolute -top-20 -left-20 w-[400px] h-[400px] bg-amber-500/20 blur-[150px] rounded-full"></div>
        <div class="absolute -bottom-20 -right-20 w-[500px] h-[500px] bg-blue-500/10 blur-[150px] rounded-full"></div>
    </div>

    <div class="w-full max-w-5xl relative z-10 flex flex-col items-center">
        
        <header class="text-center mb-8">
            <h2 class="font-magical text-amber-500 tracking-[0.4em] uppercase text-lg md:text-xl mb-2 drop-shadow-md">G L O R I A &nbsp; P A R A</h2>
            <h1 id="titulo-facultad" class="font-magical text-5xl md:text-7xl font-black text-white tracking-tighter drop-shadow-[0_0_30px_rgba(255,255,255,0.4)] transition-all">
                <?php echo mb_strtoupper($facultadGanadora); ?>
            </h1>
            <div class="h-1 w-48 bg-gradient-to-r from-transparent via-amber-600 to-transparent mx-auto mt-4"></div>
        </header>

        <div id="tarjeta-principal" class="winner-card border-2 md:border-4 <?php echo $estilo['border']; ?> rounded-[2.5rem] md:rounded-[3rem] overflow-hidden relative w-full max-h-[85vh] flex flex-col" style="box-shadow: 0 0 80px <?php echo $estilo['glow']; ?>;">
            
            <div id="bg-gradiente" class="absolute inset-0 bg-gradient-to-br <?php echo $estilo['color']; ?> animate-victory"></div>

            <div class="relative z-10 p-6 md:p-10 flex flex-col md:flex-row items-stretch gap-8 lg:gap-12 flex-grow h-full">
                
                <div class="w-full md:w-5/12 flex flex-col items-center justify-center text-center">
                    <div class="relative mb-8">
                        <div class="absolute inset-0 bg-white/10 blur-[60px] rounded-full scale-125 animate-pulse"></div>
                        <img id="img-logo" src="<?php echo $estilo['logo']; ?>" alt="Escudo Ganador" class="w-48 h-48 md:w-56 md:h-56 object-contain relative z-10 drop-shadow-[0_0_40px_rgba(255,255,255,0.4)] transition-transform duration-700">
                    </div>
                    
                    <div class="bg-black/60 backdrop-blur-xl px-8 py-5 rounded-3xl border border-white/20 shadow-xl w-full">
                        <span class="block font-magical text-amber-500 text-sm md:text-base tracking-[0.2em] mb-1 uppercase">Puntos de Victoria</span>
                        <span id="texto-puntos" class="text-6xl md:text-7xl font-black text-white tracking-tighter drop-shadow-md inline-block"><?php echo $puntosVictoria; ?></span>
                    </div>
                </div>

                <div class="w-full md:w-7/12 flex flex-col h-full">
                    <div class="flex items-center justify-between mb-4 border-b border-white/10 pb-3">
                        <h3 class="font-magical text-2xl text-slate-100 tracking-wider uppercase">Legión de Campeones</h3>
                        <div class="flex flex-col items-end">
                            <span id="texto-dia" class="text-[10px] font-magical text-amber-500 uppercase tracking-widest mb-1">Día <?php echo $dia_activo; ?></span>
                            <span id="texto-alumnos" class="text-xs font-magical bg-white/10 px-3 py-1 rounded-full text-slate-300 border border-white/10 inline-block"><?php echo count($alumnos); ?> Alumnos</span>
                        </div>
                    </div>

                    <div class="scroll-container flex-grow">
                        <div id="contenedor-scroll" class="scroll-content">
                            <?php 
                            $listaAlumnosTotal = count($alumnos) < 10 ? array_merge($alumnos, $alumnos, $alumnos, $alumnos) : array_merge($alumnos, $alumnos);
                            foreach($listaAlumnosTotal as $alumno): ?>
                                <div class="flex items-center space-x-4 bg-white/5 p-4 rounded-xl border border-white/10 shadow-md">
                                    <span class="text-amber-500 font-black text-lg">✦</span>
                                    <span class="text-white text-xl md:text-2xl font-bold tracking-wide uppercase font-magical truncate">
                                        <?php echo htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellido']); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                            <?php if(empty($alumnos)): ?>
                                <p class="text-center text-slate-500 text-xl italic py-16 uppercase tracking-widest">Nadie ha reclamado la gloria hoy...</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="mt-8 text-center opacity-40 hover:opacity-100 transition-opacity">
            <a href="marcador.php" class="font-magical text-[10px] md:text-xs text-slate-500 hover:text-amber-500 transition-all tracking-[0.3em] uppercase flex items-center justify-center gap-3 mx-auto group">
                <span class="w-8 h-px bg-slate-700 group-hover:bg-amber-600 transition-all"></span>
                Regresar al Marcador
                <span class="w-8 h-px bg-slate-700 group-hover:bg-amber-600 transition-all"></span>
            </a>
        </footer>
    </div>

    <script>
        const estilosFacultades = {
            'Plumargéntea': { color: 'from-slate-900 to-slate-800', border: 'border-slate-400', logo: 'img/plumargenta.png', glow: 'rgba(255,255,255,0.2)' },
            'Prismari': { color: 'from-blue-900 to-red-900', border: 'border-red-500', logo: 'img/prismari.png', glow: 'rgba(239,68,68,0.4)' },
            'Flosmarcitus': { color: 'from-green-950 to-emerald-900', border: 'border-green-600', logo: 'img/flosmarcitus.png', glow: 'rgba(16,185,129,0.4)' },
            'Sapiéntium': { color: 'from-red-950 to-orange-900', border: 'border-orange-600', logo: 'img/sapientum.png', glow: 'rgba(249,115,22,0.4)' },
            'Quandrix': { color: 'from-teal-950 to-cyan-900', border: 'border-cyan-500', logo: 'img/quandrix.png', glow: 'rgba(6,182,212,0.4)' }
        };

        let ganadorActual = "<?php echo $facultadGanadora; ?>";
        let cantidadAlumnosActual = <?php echo count($alumnos); ?>;
        let isRedirecting = false;
        
        async function fetchGanador() {
            if (isRedirecting) return;

            try {
                const res = await fetch('api_ganador_data.php');
                const data = await res.json();

                // MAGIA AUTOMÁTICA: Si el admin "des-termina" el evento, regresamos al marcador
                if (data.evento_terminado === '0') {
                    isRedirecting = true;
                    document.body.style.opacity = '0';
                    setTimeout(() => { window.location.href = 'marcador.php'; }, 800);
                    return;
                }

                if (data.status === 'empty') return;

                if (data.status === 'success') {
                    document.getElementById('texto-dia').innerText = `Día ${data.dia_activo}`;
                    
                    const elPuntos = document.getElementById('texto-puntos');
                    if (parseInt(elPuntos.innerText) !== data.puntos) {
                        elPuntos.innerText = data.puntos;
                        elPuntos.classList.remove('number-update');
                        void elPuntos.offsetWidth;
                        elPuntos.classList.add('number-update');
                    }

                    if (data.ganador !== ganadorActual) {
                        ganadorActual = data.ganador;
                        const nuevoEstilo = estilosFacultades[ganadorActual];

                        const titulo = document.getElementById('titulo-facultad');
                        titulo.innerText = ganadorActual.toUpperCase();
                        titulo.classList.remove('fade-change');
                        void titulo.offsetWidth;
                        titulo.classList.add('fade-change');

                        const tarjeta = document.getElementById('tarjeta-principal');
                        tarjeta.className = `winner-card border-2 md:border-4 ${nuevoEstilo.border} rounded-[2.5rem] md:rounded-[3rem] overflow-hidden relative w-full max-h-[85vh] flex flex-col`;
                        tarjeta.style.boxShadow = `0 0 80px ${nuevoEstilo.glow}`;

                        document.getElementById('bg-gradiente').className = `absolute inset-0 bg-gradient-to-br ${nuevoEstilo.color} animate-victory`;
                        
                        const logo = document.getElementById('img-logo');
                        logo.src = nuevoEstilo.logo;
                        logo.classList.remove('fade-change');
                        void logo.offsetWidth;
                        logo.classList.add('fade-change');
                    }

                    if (data.alumnos.length !== cantidadAlumnosActual || data.ganador !== ganadorActual) {
                        cantidadAlumnosActual = data.alumnos.length;
                        
                        const elCantAlumnos = document.getElementById('texto-alumnos');
                        elCantAlumnos.innerText = `${cantidadAlumnosActual} Alumnos`;
                        elCantAlumnos.classList.remove('number-update');
                        void elCantAlumnos.offsetWidth;
                        elCantAlumnos.classList.add('number-update');

                        const contScroll = document.getElementById('contenedor-scroll');
                        let htmlLista = '';
                        
                        if (cantidadAlumnosActual === 0) {
                            htmlLista = `<p class="text-center text-slate-500 text-xl italic py-16 uppercase tracking-widest">Nadie ha reclamado la gloria hoy...</p>`;
                        } else {
                            let listaLoop = data.alumnos;
                            if (cantidadAlumnosActual < 10) {
                                listaLoop = [...data.alumnos, ...data.alumnos, ...data.alumnos, ...data.alumnos];
                            } else {
                                listaLoop = [...data.alumnos, ...data.alumnos];
                            }

                            listaLoop.forEach(al => {
                                htmlLista += `
                                <div class="flex items-center space-x-4 bg-white/5 p-4 rounded-xl border border-white/10 shadow-md">
                                    <span class="text-amber-500 font-black text-lg">✦</span>
                                    <span class="text-white text-xl md:text-2xl font-bold tracking-wide uppercase font-magical truncate">
                                        ${al.nombre} ${al.apellido}
                                    </span>
                                </div>`;
                            });
                        }
                        contScroll.innerHTML = htmlLista;
                    }
                }
            } catch (e) { }
        }

        setInterval(fetchGanador, 3000);
    </script>
</body>
</html>