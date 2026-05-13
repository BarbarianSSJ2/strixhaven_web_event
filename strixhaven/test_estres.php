<?php
// test_estres.php
// Panel de Pruebas de Carga (Escritura y Lectura) para Strixhaven

session_start();

// BLOQUEO DE SEGURIDAD: Verificar sesión activa
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Manejo de la acción de VACIAR LA TABLA por AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (isset($data['action']) && $data['action'] === 'truncate') {
        require 'conexion.php';
        try {
            $pdo->query("TRUNCATE TABLE jugadores");
            echo json_encode(['status' => 'success']);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }
}

$nombres = ['Leo', 'Mia', 'Hugo', 'Sofía', 'Lucas', 'Emma', 'Mateo', 'Julia', 'Martín', 'Alba', 'Daniel', 'Paula', 'Alejandro', 'Carmen', 'Pablo', 'Sara', 'Álvaro', 'Elena', 'Adrián', 'Laura', 'David', 'Lucía', 'Mario', 'María', 'Diego', 'Valeria', 'Javier', 'Irene', 'Sergio', 'Alicia'];
$apellidos = ['García', 'Martínez', 'López', 'Sánchez', 'Pérez', 'Gómez', 'Martín', 'Jiménez', 'Ruiz', 'Hernández', 'Díaz', 'Moreno', 'Álvarez', 'Muñoz', 'Romero', 'Alonso', 'Gutiérrez', 'Navarro', 'Torres', 'Domínguez', 'Vázquez', 'Ramos', 'Gil', 'Ramírez', 'Serrano', 'Blanco', 'Molina', 'Morales', 'Suárez', 'Ortega'];
$facultades = ['Plumargéntea', 'Prismari', 'Flosmarcitus', 'Sapiéntium', 'Quandrix'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Strixhaven - Laboratorio de Estrés</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; color: #e2e8f0; font-family: sans-serif; }
        .success { color: #10b981; }
        .soldout { color: #f59e0b; }
        .error { color: #ef4444; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #475569; border-radius: 10px; }
        
        .fade-in-row { animation: fadeInRow 0.3s ease-out forwards; }
        @keyframes fadeInRow {
            from { opacity: 0; transform: translateX(-10px); }
            to { opacity: 1; transform: translateX(0); }
        }
    </style>
</head>
<body class="p-4 md:p-8">
    <div class="max-w-6xl mx-auto space-y-8">
        
        <!-- ENCABEZADO Y CONTROLES GENERALES -->
        <div class="bg-slate-800 p-6 md:p-8 rounded-2xl shadow-2xl border border-slate-700 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h1 class="text-2xl md:text-4xl font-bold text-amber-500 mb-2">Laboratorio de Carga</h1>
                <p class="text-slate-400 text-sm md:text-base">Mide el rendimiento de escritura (Registros) y lectura (Celulares Activos) de tu servidor.</p>
            </div>
            <div>
                <button onclick="vaciarTabla()" class="bg-red-600 hover:bg-red-500 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-[0_0_15px_rgba(220,38,38,0.4)] whitespace-nowrap flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                    Vaciar Tabla (Truncate)
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- MÓDULO 1: SIMULADOR DE REGISTROS (ESCRITURA) -->
            <div class="bg-slate-800 p-6 md:p-8 rounded-2xl shadow-2xl border border-slate-700 flex flex-col h-full">
                <h2 class="text-xl font-bold text-amber-500 mb-1 border-b border-slate-700 pb-2">1. Ráfaga de Registros (Escritura)</h2>
                <p class="text-xs text-slate-400 mb-6">Simula usuarios completando el cuestionario y guardando en la BD.</p>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Cantidad</label>
                        <input type="number" id="input-cantidad-registros" value="30" min="1" max="500" class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Intervalo (Seg)</label>
                        <input type="number" id="input-tiempo-registros" value="30" min="1" max="120" class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-amber-500">
                    </div>
                </div>

                <button id="btn-iniciar-registros" onclick="iniciarPruebaRegistros()" class="w-full mb-6 bg-slate-700 hover:bg-amber-600 text-white hover:text-slate-900 font-bold py-3 px-4 rounded-xl transition-all border border-amber-500/50 hover:border-amber-600">
                    ▶ Disparar Ráfaga
                </button>

                <div class="mb-4">
                    <div class="flex justify-between text-[10px] font-bold text-slate-400 mb-1 uppercase tracking-widest">
                        <span id="estado-texto-reg">En espera...</span>
                        <span id="progreso-texto-reg">0 / 0 Completados</span>
                    </div>
                    <div class="w-full bg-slate-900 rounded-full h-2 border border-slate-700 overflow-hidden">
                        <div id="barra-progreso-reg" class="bg-amber-500 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 mb-6 text-center">
                    <div class="bg-slate-900 p-2 rounded-xl border border-emerald-500/30">
                        <span id="count-exitos" class="block text-xl font-black text-emerald-500 transition-transform duration-200">0</span>
                        <span class="text-[9px] uppercase text-slate-500">Éxitos</span>
                    </div>
                    <div class="bg-slate-900 p-2 rounded-xl border border-amber-500/30">
                        <span id="count-soldout" class="block text-xl font-black text-amber-500 transition-transform duration-200">0</span>
                        <span class="text-[9px] uppercase text-slate-500">Rechazos</span>
                    </div>
                    <div class="bg-slate-900 p-2 rounded-xl border border-red-500/30">
                        <span id="count-errores" class="block text-xl font-black text-red-500 transition-transform duration-200">0</span>
                        <span class="text-[9px] uppercase text-slate-500">Errores</span>
                    </div>
                </div>

                <div class="overflow-x-auto overflow-y-auto custom-scrollbar flex-grow rounded-lg border border-slate-700/50 bg-slate-900/50 h-48 relative">
                    <table class="w-full text-left text-xs absolute top-0 w-full">
                        <tbody id="tabla-resultados-reg" class="divide-y divide-slate-700/50">
                            <!-- Resultados inyectados por JS -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MÓDULO 2: SIMULADOR DE JUGADORES ACTIVOS (LECTURA / POLLING) -->
            <div class="bg-slate-800 p-6 md:p-8 rounded-2xl shadow-2xl border border-slate-700 flex flex-col h-full">
                <h2 class="text-xl font-bold text-blue-400 mb-1 border-b border-slate-700 pb-2">2. Jugadores Activos (Lectura)</h2>
                <p class="text-xs text-slate-400 mb-6">Simula múltiples celulares abiertos recargando el marcador constantemente.</p>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Celulares</label>
                        <input type="number" id="input-conexiones" value="50" min="1" max="1000" class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Recarga c/ (Seg)</label>
                        <input type="number" id="input-frecuencia" value="4" min="1" max="20" class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div class="flex gap-3 mb-8">
                    <button id="btn-iniciar-poll" onclick="iniciarPolling()" class="w-full bg-slate-700 hover:bg-blue-500 text-white font-bold py-3 px-4 rounded-xl transition-all border border-blue-500/50 hover:border-blue-500">
                        ▶ Iniciar Celulares
                    </button>
                    <button id="btn-detener-poll" onclick="detenerPolling()" class="hidden w-full bg-red-600/20 hover:bg-red-600 text-red-500 hover:text-white font-bold py-3 px-4 rounded-xl transition-all border border-red-500/50 hover:border-red-500">
                        ⏹ Detener Celulares
                    </button>
                </div>

                <div class="flex justify-between text-xs font-bold uppercase tracking-widest mb-4">
                    <span class="text-slate-400">Estado de Servidor:</span>
                    <span id="status-poll" class="text-slate-500">Inactivo</span>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-auto">
                    <div class="bg-slate-900 p-4 rounded-xl border border-slate-700 shadow-inner flex flex-col justify-center items-center">
                        <span id="poll-ping" class="block text-4xl font-black text-white drop-shadow-[0_0_10px_rgba(255,255,255,0.2)]">0 ms</span>
                        <span class="text-[10px] uppercase tracking-widest text-slate-500 mt-1">Latencia Promedio</span>
                    </div>
                    
                    <div class="flex flex-col gap-2">
                        <div class="bg-slate-900 p-2 px-4 rounded-xl border border-slate-700 shadow-inner flex justify-between items-center">
                            <span class="text-[10px] uppercase tracking-widest text-slate-500">Peticiones:</span>
                            <span id="poll-totales" class="font-bold text-white">0</span>
                        </div>
                        <div class="bg-slate-900 p-2 px-4 rounded-xl border border-emerald-900/50 shadow-inner flex justify-between items-center">
                            <span class="text-[10px] uppercase tracking-widest text-slate-500">Completadas:</span>
                            <span id="poll-exitos" class="font-bold text-emerald-400">0</span>
                        </div>
                        <div class="bg-slate-900 p-2 px-4 rounded-xl border border-red-900/50 shadow-inner flex justify-between items-center">
                            <span class="text-[10px] uppercase tracking-widest text-slate-500">Caídas:</span>
                            <span id="poll-errores" class="font-bold text-red-400">0</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script>
        // DATOS PARA GENERACIÓN ALEATORIA
        const nombres = <?php echo json_encode($nombres); ?>;
        const apellidos = <?php echo json_encode($apellidos); ?>;
        const facultades = <?php echo json_encode($facultades); ?>;

        function getRandomItem(arr) { return arr[Math.floor(Math.random() * arr.length)]; }
        function animarNumero(id, valor) {
            const el = document.getElementById(id);
            el.innerText = valor;
            el.style.transform = 'scale(1.3)';
            setTimeout(() => el.style.transform = 'scale(1)', 150);
        }

        // ========================================================
        // FUNCIÓN: VACIAR TABLA (TRUNCATE)
        // ========================================================
        async function vaciarTabla() {
            if(!confirm("¡ADVERTENCIA!\n\n¿Estás absolutamente seguro de querer borrar a TODOS los jugadores de la base de datos? Esta acción no se puede deshacer.")) return;
            
            try {
                const res = await fetch('test_estres.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'truncate' })
                });
                const data = await res.json();
                if(data.status === 'success') {
                    alert("¡Éxito! La tabla de jugadores ha sido reiniciada.");
                } else {
                    alert("Fallo el conjuro: " + data.message);
                }
            } catch(e) {
                alert("Error de conexión al intentar vaciar la tabla.");
            }
        }

        // ========================================================
        // MÓDULO 1: RÁFAGA DE REGISTROS
        // ========================================================
        let regCompletados = 0, regExitos = 0, regSoldout = 0, regErrores = 0;
        let regTiempoInicio = 0;
        let cantidadSimulada = 0;

        function agregarFilaRegistro(tiempoRespuesta, nombre, tipo, status, responseData) {
            const tabla = document.getElementById('tabla-resultados-reg');
            if (regCompletados === 1) tabla.innerHTML = '';

            let statusClass = 'text-red-500';
            let statusText = '❌ Error';
            
            if (status === 'success') {
                statusClass = 'text-emerald-400';
                statusText = `✅ ${responseData.facultad} <span class="text-slate-500 text-xs">(ID: ${responseData.id})</span>`;
            } else if (status === 'sold_out') {
                statusClass = 'text-amber-500';
                statusText = `⏳ Sin Cupo`;
            }

            const tr = document.createElement('tr');
            tr.className = 'hover:bg-slate-700/30 transition-colors fade-in-row border-b border-slate-700/50';
            tr.innerHTML = `
                <td class="py-2 px-3 text-amber-500/80 font-mono text-xs w-16">+${tiempoRespuesta}s</td>
                <td class="py-2 px-3 font-bold text-slate-200 truncate">${nombre}</td>
                <td class="py-2 px-3 text-slate-400 text-[10px] uppercase tracking-widest">${tipo}</td>
                <td class="py-2 px-3 font-bold ${statusClass} text-right text-xs whitespace-nowrap">${statusText}</td>
            `;
            tabla.insertBefore(tr, tabla.firstChild);
        }

        async function procesarPeticionRegistro(nombre, apellido, payload, tipo) {
            try {
                const res = await fetch('guardar_resultado.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                const tiempoExacto = ((Date.now() - regTiempoInicio) / 1000).toFixed(1);

                if (data.status === 'success') { regExitos++; animarNumero('count-exitos', regExitos); } 
                else if (data.status === 'sold_out') { regSoldout++; animarNumero('count-soldout', regSoldout); } 
                else { regErrores++; animarNumero('count-errores', regErrores); }

                agregarFilaRegistro(tiempoExacto, `${nombre} ${apellido}`, tipo, data.status, data);
            } catch (e) {
                regErrores++; animarNumero('count-errores', regErrores);
                const tiempoExacto = ((Date.now() - regTiempoInicio) / 1000).toFixed(1);
                agregarFilaRegistro(tiempoExacto, `${nombre} ${apellido}`, tipo, 'error', null);
            } finally {
                regCompletados++;
                document.getElementById('progreso-texto-reg').innerText = `${regCompletados} / ${cantidadSimulada} Completados`;
                document.getElementById('barra-progreso-reg').style.width = `${(regCompletados / cantidadSimulada) * 100}%`;

                if (regCompletados === cantidadSimulada) {
                    document.getElementById('estado-texto-reg').innerText = "Ráfaga Finalizada";
                    const btn = document.getElementById('btn-iniciar-registros');
                    btn.disabled = false;
                    btn.innerText = "↻ Repetir Ráfaga";
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
        }

        function iniciarPruebaRegistros() {
            cantidadSimulada = parseInt(document.getElementById('input-cantidad-registros').value);
            const tiempoMaximoMs = parseFloat(document.getElementById('input-tiempo-registros').value) * 1000;

            regCompletados = 0; regExitos = 0; regSoldout = 0; regErrores = 0;
            document.getElementById('count-exitos').innerText = '0';
            document.getElementById('count-soldout').innerText = '0';
            document.getElementById('count-errores').innerText = '0';
            document.getElementById('barra-progreso-reg').style.width = '0%';
            document.getElementById('estado-texto-reg').innerText = "Enviando datos...";
            document.getElementById('progreso-texto-reg').innerText = `0 / ${cantidadSimulada} Completados`;
            document.getElementById('tabla-resultados-reg').innerHTML = '<tr><td colspan="4" class="py-4 text-center text-slate-500 italic">Disparando ráfaga...</td></tr>';
            
            const btn = document.getElementById('btn-iniciar-registros');
            btn.disabled = true;
            btn.innerText = "Simulando...";
            btn.classList.add('opacity-50', 'cursor-not-allowed');

            regTiempoInicio = Date.now();

            for (let i = 0; i < cantidadSimulada; i++) {
                const nombreRandom = getRandomItem(nombres);
                const apellidoRandom = getRandomItem(apellidos);
                const esStaff = Math.random() < 0.20;
                let payload = { nombre: nombreRandom, apellido: apellidoRandom };
                let tipo = esStaff ? "VIP" : "Quiz";

                if (esStaff) {
                    payload.facultad_elegida = getRandomItem(facultades);
                } else {
                    let puntajes_simulados = { "Plumargéntea": 0, "Prismari": 0, "Flosmarcitus": 0, "Sapiéntium": 0, "Quandrix": 0 };
                    for (let p = 0; p < 6; p++) puntajes_simulados[getRandomItem(facultades)]++;
                    payload.puntajes = puntajes_simulados;
                }

                const retrasoMs = Math.random() * tiempoMaximoMs;
                setTimeout(() => {
                    procesarPeticionRegistro(nombreRandom, apellidoRandom, payload, tipo);
                }, retrasoMs);
            }
        }

        // ========================================================
        // MÓDULO 2: SIMULADOR DE JUGADORES ACTIVOS (POLLING)
        // ========================================================
        let pollingIntervals = [];
        let pollTotales = 0, pollExitos = 0, pollErrores = 0;
        let pingTimes = []; // Guardará los últimos 50 pings para sacar el promedio

        function iniciarPolling() {
            detenerPolling(); // Limpiar previos por seguridad
            
            const conexiones = parseInt(document.getElementById('input-conexiones').value);
            const freqMs = parseFloat(document.getElementById('input-frecuencia').value) * 1000;
            
            pollTotales = 0; pollExitos = 0; pollErrores = 0; pingTimes = [];
            actualizarUIPoll();

            // Distribuir el inicio de las conexiones para no ahogar el servidor en el ms 0
            for(let i=0; i < conexiones; i++) {
                setTimeout(() => {
                    const id = setInterval(hacerPingServidor, freqMs);
                    pollingIntervals.push(id);
                    hacerPingServidor(); // Primer ping instantáneo
                }, Math.random() * 2000); 
            }

            document.getElementById('btn-iniciar-poll').classList.add('hidden');
            document.getElementById('btn-detener-poll').classList.remove('hidden');
            
            const statusEl = document.getElementById('status-poll');
            statusEl.innerText = `[${conexiones}] Dispositivos Conectados`;
            statusEl.classList.remove('text-slate-500');
            statusEl.classList.add('text-emerald-400', 'animate-pulse');
        }

        function detenerPolling() {
            pollingIntervals.forEach(clearInterval);
            pollingIntervals = [];
            
            document.getElementById('btn-iniciar-poll').classList.remove('hidden');
            document.getElementById('btn-detener-poll').classList.add('hidden');
            
            const statusEl = document.getElementById('status-poll');
            statusEl.innerText = `Desconectado`;
            statusEl.classList.remove('text-emerald-400', 'animate-pulse');
            statusEl.classList.add('text-slate-500');
        }

        async function hacerPingServidor() {
            const inicio = performance.now();
            pollTotales++;
            
            try {
                const res = await fetch('api_puntuacion.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({}) // Consultamos como un usuario genérico sin sesión
                });
                
                if (res.ok) {
                    pollExitos++;
                    const fin = performance.now();
                    pingTimes.push(fin - inicio);
                    if (pingTimes.length > 100) pingTimes.shift(); // Mantener solo los últimos 100 para que el promedio sea representativo
                } else {
                    pollErrores++;
                }
            } catch (e) {
                pollErrores++;
            }
            
            actualizarUIPoll();
        }

        function actualizarUIPoll() {
            document.getElementById('poll-totales').innerText = pollTotales;
            document.getElementById('poll-exitos').innerText = pollExitos;
            document.getElementById('poll-errores').innerText = pollErrores;
            
            let avgPing = 0;
            if (pingTimes.length > 0) {
                avgPing = pingTimes.reduce((a, b) => a + b, 0) / pingTimes.length;
            }
            
            const pingEl = document.getElementById('poll-ping');
            pingEl.innerText = avgPing.toFixed(0) + ' ms';
            
            // Cambiar color del ping según el estrés del servidor
            pingEl.className = 'block text-4xl font-black drop-shadow-[0_0_10px_rgba(255,255,255,0.2)] ' + 
                               (avgPing < 200 ? 'text-white' : (avgPing < 800 ? 'text-amber-400' : 'text-red-500'));
        }

    </script>
</body>
</html>