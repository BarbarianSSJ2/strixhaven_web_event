<?php
// marcador.php
require 'conexion.php';

try {
    $stmtConfig = $pdo->query("SELECT valor FROM configuracion WHERE clave = 'dia_activo'");
    $dia_activo = $stmtConfig->fetchColumn() ?: '1';

    $query = "SELECT facultad, COUNT(*) as total_alumnos, SUM(partidas_ganadas) as total_puntos 
              FROM jugadores WHERE dia = ? GROUP BY facultad";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$dia_activo]);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $estadisticas = [
        'Plumargéntea' => ['alumnos' => 0, 'puntos' => 0, 'color' => 'from-slate-900 to-slate-800', 'border' => 'border-slate-500', 'logo' => 'img/plumargenta.png'],
        'Prismari' => ['alumnos' => 0, 'puntos' => 0, 'color' => 'from-blue-900 to-red-900', 'border' => 'border-red-500/50', 'logo' => 'img/prismari.png'],
        'Flosmarcitus' => ['alumnos' => 0, 'puntos' => 0, 'color' => 'from-green-950 to-emerald-900', 'border' => 'border-green-700/50', 'logo' => 'img/flosmarcitus.png'],
        'Sapiéntium' => ['alumnos' => 0, 'puntos' => 0, 'color' => 'from-red-950 to-orange-900', 'border' => 'border-orange-600/50', 'logo' => 'img/sapientum.png'],
        'Quandrix' => ['alumnos' => 0, 'puntos' => 0, 'color' => 'from-teal-950 to-cyan-900', 'border' => 'border-cyan-600/50', 'logo' => 'img/quandrix.png']
    ];

    foreach ($resultados as $row) {
        if (isset($estadisticas[$row['facultad']])) {
            $estadisticas[$row['facultad']]['alumnos'] = $row['total_alumnos'];
            $estadisticas[$row['facultad']]['puntos'] = $row['total_puntos'] ?? 0;
        }
    }
    
    uasort($estadisticas, function($a, $b) {
        if ($b['puntos'] == $a['puntos']) return $b['alumnos'] <=> $a['alumnos']; 
        return $b['puntos'] <=> $a['puntos'];
    });

} catch (PDOException $e) { die("Error de conexión"); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Copa de las Facultades - Día <?php echo $dia_activo; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Lora:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Lora', serif; transition: opacity 0.8s ease-in-out; }
        .font-magical { font-family: 'Cinzel', serif; }
        .bg-strixhaven-dark { background: radial-gradient(circle at center, #1e293b 0%, #0f172a 50%, #020617 100%); color: #e2e8f0; }
        .magical-card { background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(12px); border-radius: 2.5rem; transition: all 0.5s ease; }
        .magical-card:hover { transform: translateY(-10px); box-shadow: 0 0 30px rgba(245, 158, 11, 0.15); }
        .secret-link { cursor: default; display: inline-block; transition: opacity 0.3s; }
        .secret-link:active { transform: scale(0.98); }

        .number-update { animation: pulseGrow 1s ease-out; }
        @keyframes pulseGrow {
            0% { transform: scale(1); color: inherit; }
            50% { transform: scale(1.3); color: #f59e0b; text-shadow: 0 0 20px #f59e0b; }
            100% { transform: scale(1); color: inherit; }
        }
        
        #grid-facultades { display: grid; gap: 2rem; }
    </style>
</head>
<body class="bg-strixhaven-dark min-h-screen p-6 md:p-12 overflow-x-hidden">
    <div class="max-w-7xl mx-auto">
        <header class="text-center mb-16 relative">
            <a href="ganador.php" class="secret-link" title="">
                <img src="img/strix.png" alt="Strixhaven" class="mx-auto w-32 md:w-48 mb-6 object-contain drop-shadow-md">
            </a>
            <h1 class="text-4xl md:text-6xl font-bold font-magical text-amber-500 tracking-widest uppercase">LA COPA DE LAS FACULTADES</h1>
            <p id="texto-dia" class="text-slate-400 italic tracking-[0.3em] uppercase text-xs mt-2">Día de competición activo: <?php echo $dia_activo; ?></p>
        </header>

        <div id="grid-facultades" class="grid-cols-1 md:grid-cols-3 lg:grid-cols-5">
            <?php 
            $posicion = 0;
            foreach($estadisticas as $nombre => $datos): 
            ?>
                <div id="card-<?php echo $nombre; ?>" class="magical-card border <?php echo $datos['border']; ?> p-8 flex flex-col items-center text-center relative overflow-hidden group" style="order: <?php echo $posicion; ?>;">
                    <div class="absolute -inset-24 bg-gradient-to-br <?php echo $datos['color']; ?> opacity-10 group-hover:opacity-20 blur-3xl transition-opacity duration-700"></div>
                    <img src="<?php echo $datos['logo']; ?>" class="w-24 h-24 mb-6 transition-transform group-hover:scale-110 drop-shadow-md relative z-10">
                    <h3 class="font-magical text-xl text-white mb-8 relative z-10"><?php echo $nombre; ?></h3>
                    <div class="relative z-10 w-full space-y-6">
                        <div class="flex flex-col">
                            <span class="text-[0.65rem] font-magical text-slate-500 uppercase tracking-widest mb-1">Alumnos</span>
                            <span id="alumnos-<?php echo $nombre; ?>" class="text-3xl font-bold text-slate-200 transition-transform duration-300 inline-block"><?php echo $datos['alumnos']; ?></span>
                        </div>
                        <div class="flex flex-col pt-4 border-t border-white/5">
                            <span class="text-[0.65rem] font-magical text-amber-600 uppercase tracking-widest mb-1">Puntos de Victoria</span>
                            <span id="puntos-<?php echo $nombre; ?>" class="text-5xl font-black text-amber-500 drop-shadow-md transition-transform duration-300 inline-block"><?php echo $datos['puntos']; ?></span>
                        </div>
                    </div>
                </div>
            <?php 
            $posicion++;
            endforeach; 
            ?>
        </div>
    </div>
    
    <script>
        let isRedirecting = false;

        async function fetchMarcador() {
            if (isRedirecting) return;

            try {
                const res = await fetch('api_marcador_data.php');
                const json = await res.json();

                if (json.status === 'success') {
                    
                    // MAGIA AUTOMÁTICA 1: Si el admin termina el evento, saltamos al Ganador
                    if (json.evento_terminado === '1') {
                        isRedirecting = true;
                        document.body.style.opacity = '0';
                        setTimeout(() => { window.location.href = 'ganador.php'; }, 800);
                        return;
                    }

                    // MAGIA AUTOMÁTICA 2: Si el admin VUELVE A ABRIR registros, saltamos al Display de QR
                    if (json.registro_abierto === '1') {
                        isRedirecting = true;
                        document.body.style.opacity = '0';
                        setTimeout(() => { window.location.href = 'pantalla_registro.php'; }, 800);
                        return;
                    }

                    document.getElementById('texto-dia').innerText = `Día de competición activo: ${json.dia_activo}`;

                    const newData = {};
                    json.data.forEach(row => {
                        newData[row.facultad] = {
                            alumnos: parseInt(row.total_alumnos),
                            puntos: parseInt(row.total_puntos) || 0
                        };
                    });

                    const facultades = ['Plumargéntea', 'Prismari', 'Flosmarcitus', 'Sapiéntium', 'Quandrix'];
                    
                    facultades.forEach(fac => {
                        const countAlumnos = newData[fac] ? newData[fac].alumnos : 0;
                        const countPuntos = newData[fac] ? newData[fac].puntos : 0;

                        const elAlumnos = document.getElementById(`alumnos-${fac}`);
                        const elPuntos = document.getElementById(`puntos-${fac}`);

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

                    const sortedFacs = facultades.sort((a, b) => {
                        const ptsA = newData[a] ? newData[a].puntos : 0;
                        const ptsB = newData[b] ? newData[b].puntos : 0;
                        
                        if (ptsB !== ptsA) return ptsB - ptsA;
                        
                        const almunsA = newData[a] ? newData[a].alumnos : 0;
                        const almunsB = newData[b] ? newData[b].alumnos : 0;
                        return almunsB - almunsA;
                    });

                    sortedFacs.forEach((fac, index) => {
                        const card = document.getElementById(`card-${fac}`);
                        if(card) card.style.order = index;
                    });
                }
            } catch (e) {}
        }

        setInterval(fetchMarcador, 3000);
    </script>
</body>
</html>