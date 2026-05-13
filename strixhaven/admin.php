<?php
// admin.php
session_start();

// BLOQUEO DE SEGURIDAD: Verificar sesión activa
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require 'conexion.php';

// 1. Obtener configuraciones globales
$stmtConfig = $pdo->query("SELECT clave, valor FROM configuracion WHERE clave IN ('dia_activo', 'registro_abierto', 'evento_terminado', 'evento_iniciado')");
$config_db = $stmtConfig->fetchAll(PDO::FETCH_KEY_PAIR);
$dia_activo = $config_db['dia_activo'] ?? '1';
$registro_abierto = $config_db['registro_abierto'] ?? '1';
$evento_terminado = $config_db['evento_terminado'] ?? '0';
$evento_iniciado = $config_db['evento_iniciado'] ?? '0';

// 2. Obtener jugadores GLOBALES
$stmtGlobal = $pdo->query("SELECT facultad FROM jugadores");
$jugadoresGlobales = $stmtGlobal->fetchAll(PDO::FETCH_ASSOC);

$conteo_global = ['Plumargéntea' => 0, 'Prismari' => 0, 'Flosmarcitus' => 0, 'Sapiéntium' => 0, 'Quandrix' => 0];
foreach($jugadoresGlobales as $jg) { 
    if(!empty($jg['facultad']) && isset($conteo_global[$jg['facultad']])) {
        $conteo_global[$jg['facultad']]++; 
    }
}

// 3. Obtener jugadores DEL DÍA ACTIVO
$stmt = $pdo->prepare("SELECT * FROM jugadores WHERE dia = ? ORDER BY fecha_registro DESC");
$stmt->execute([$dia_activo]);
$jugadoresDiarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

$conteo_diario = [
    'Plumargéntea' => ['asignados' => 0, 'entregados' => 0, 'puntos' => 0],
    'Prismari' => ['asignados' => 0, 'entregados' => 0, 'puntos' => 0],
    'Flosmarcitus' => ['asignados' => 0, 'entregados' => 0, 'puntos' => 0],
    'Sapiéntium' => ['asignados' => 0, 'entregados' => 0, 'puntos' => 0],
    'Quandrix' => ['asignados' => 0, 'entregados' => 0, 'puntos' => 0]
];

$total_pendientes_dia = 0; 
$max_id_diario = 0; 

foreach($jugadoresDiarios as $j) {
    if($j['id'] > $max_id_diario) {
        $max_id_diario = $j['id'];
    }

    if(!$j['entregado']) {
        $total_pendientes_dia++;
    }
    
    if(!empty($j['facultad']) && isset($conteo_diario[$j['facultad']])) {
        $conteo_diario[$j['facultad']]['asignados']++;
        if($j['entregado']) {
            $conteo_diario[$j['facultad']]['entregados']++;
            $conteo_diario[$j['facultad']]['puntos'] += ($j['partidas_ganadas'] ?? 0);
        }
    }
}

// 4. Obtener límites máximos globales
$stmt = $pdo->query("SELECT * FROM limites");
$limites_db = $stmt->fetchAll(PDO::FETCH_ASSOC);
$limites = [];
foreach($limites_db as $l) { $limites[$l['facultad']] = $l['maximo']; }

$logos = [
    'Plumargéntea' => 'img/plumargenta.png', 'Prismari' => 'img/prismari.png',
    'Flosmarcitus' => 'img/flosmarcitus.png', 'Sapiéntium' => 'img/sapientum.png',
    'Quandrix' => 'img/quandrix.png'
];

$total_max_kits = array_sum($limites);
$total_kits_asignados_globales = array_sum($conteo_global);
$total_kits_restantes = max(0, $total_max_kits - $total_kits_asignados_globales);

if ($total_kits_restantes <= 0 && $registro_abierto === '1') {
    $pdo->query("UPDATE configuracion SET valor = '0' WHERE clave = 'registro_abierto'");
    $registro_abierto = '0';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Strixhaven - Día <?php echo $dia_activo; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
        // Inicialización rápida del modo oscuro para evitar destellos blancos
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #475569; }

        @keyframes parpadeoNaranja {
            0%, 100% { background-color: transparent; }
            50% { background-color: rgba(245, 158, 11, 0.4); } 
        }
        .new-row-flash {
            animation: parpadeoNaranja 1.2s ease-in-out 4; 
        }
    </style>
    <script>
        const kitsDisponiblesGlobales = {
            <?php foreach($conteo_global as $fac => $asignadosGlobales): ?>
            "<?php echo $fac; ?>": <?php echo max(0, ($limites[$fac] ?? 20) - $asignadosGlobales); ?>,
            <?php endforeach; ?>
        };

        const diaActivo = '<?php echo $dia_activo; ?>';
        const registroAbierto = '<?php echo $registro_abierto; ?>';
        const eventoIniciado = '<?php echo $evento_iniciado; ?>';
        const eventoTerminado = '<?php echo $evento_terminado; ?>';
        const kitsPendientes = <?php echo $total_pendientes_dia; ?>;
        
        let accionConfirmada = null;
        let filtroCasaActivo = "";
        let filtroKitActivo = "todos"; 

        document.addEventListener("DOMContentLoaded", () => {
            let currentMaxId = <?php echo $max_id_diario; ?>;
            let lastKnownMaxId = sessionStorage.getItem('lastKnownMaxId');
            
            if (lastKnownMaxId !== null && currentMaxId > parseInt(lastKnownMaxId)) {
                document.querySelectorAll('.jugador-fila').forEach(fila => {
                    const rowId = parseInt(fila.getAttribute('data-id'));
                    if (rowId > parseInt(lastKnownMaxId)) {
                        fila.classList.add('new-row-flash');
                    }
                });
            }
            sessionStorage.setItem('lastKnownMaxId', currentMaxId);

            const kitsAgotados = <?php echo ($total_kits_restantes <= 0) ? 'true' : 'false'; ?>;
            if (kitsAgotados) {
                if (!sessionStorage.getItem('soldOutDismissed')) {
                    document.getElementById('modal-sold-out').classList.remove('hidden');
                    setTimeout(() => {
                        document.getElementById('sold-out-caja').classList.replace('scale-95', 'scale-100');
                        document.getElementById('sold-out-caja').classList.replace('opacity-0', 'opacity-100');
                    }, 10);
                }
            } else {
                sessionStorage.removeItem('soldOutDismissed');
            }

            // Restaurar filtros guardados en sessionStorage
            let savedCasa = sessionStorage.getItem('filtroCasa');
            if (savedCasa !== null) {
                setFiltroCasa(savedCasa);
            }
            
            let savedKit = sessionStorage.getItem('filtroKit');
            if (savedKit !== null) {
                setFiltroKit(savedKit);
            }
            
            let savedText = sessionStorage.getItem('filtroTexto');
            if (savedText !== null) {
                document.getElementById('buscarNombre').value = savedText;
                filtrarTabla();
            }
        });

        // Alternar modo oscuro desde el UI
        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }

        function cerrarAlertaSoldOut() {
            sessionStorage.setItem('soldOutDismissed', 'true');
            document.getElementById('sold-out-caja').classList.replace('scale-100', 'scale-95');
            document.getElementById('sold-out-caja').classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => document.getElementById('modal-sold-out').classList.add('hidden'), 300);
        }

        function toggleMenu() {
            const menu = document.getElementById('dropdown-enlaces');
            menu.classList.toggle('hidden');
        }

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('dropdown-enlaces');
            const btn = document.getElementById('btn-enlaces');
            if (menu && btn && !btn.contains(event.target) && !menu.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });

        function toggleInventario() {
            const content = document.getElementById('inventario-content');
            const icon = document.getElementById('icon-inventario-arrow');
            
            if (content.classList.contains('max-h-0')) {
                content.classList.remove('max-h-0', 'opacity-0', 'mt-0');
                content.classList.add('max-h-[2000px]', 'opacity-100', 'mt-6');
                icon.classList.remove('rotate-180');
            } else {
                content.classList.remove('max-h-[2000px]', 'opacity-100', 'mt-6');
                content.classList.add('max-h-0', 'opacity-0', 'mt-0');
                icon.classList.add('rotate-180');
            }
        }

        function mostrarAlerta(mensaje, titulo = "Aviso") {
            const modal = document.getElementById('alerta-admin');
            document.getElementById('alerta-mensaje').innerText = mensaje;
            document.getElementById('alerta-titulo').innerText = titulo;
            modal.classList.remove('hidden');
            setTimeout(() => document.getElementById('alerta-caja').classList.replace('scale-95', 'scale-100'), 10);
            setTimeout(() => document.getElementById('alerta-caja').classList.replace('opacity-0', 'opacity-100'), 10);
        }

        function cerrarAlerta() {
            document.getElementById('alerta-caja').classList.replace('scale-100', 'scale-95');
            document.getElementById('alerta-caja').classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => document.getElementById('alerta-admin').classList.add('hidden'), 300);
        }

        function mostrarConfirmacion(mensaje, titulo, accion) {
            const modal = document.getElementById('confirmacion-admin');
            document.getElementById('confirmacion-mensaje').innerText = mensaje;
            document.getElementById('confirmacion-titulo').innerText = titulo;
            accionConfirmada = accion;
            modal.classList.remove('hidden');
        }

        function cerrarConfirmacion() { document.getElementById('confirmacion-admin').classList.add('hidden'); }
        function ejecutarConfirmacion() { if(accionConfirmada) accionConfirmada(); cerrarConfirmacion(); }

        function toggleDia() {
            const nuevoDia = diaActivo === '1' ? '2' : '1';
            const msg = `¿Estás seguro de que deseas cambiar al Día ${nuevoDia}? Esto recargará el panel con los alumnos y marcadores de ese día.`;
            
            mostrarConfirmacion(msg, "Cambio de Día", () => {
                fetch('admin_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'cambiar_dia', dia: nuevoDia })
                }).then(res => res.json()).then(data => {
                    if(data.status === 'success') location.reload();
                });
            });
        }

        function toggleRegistro() {
            const nuevoEstado = registroAbierto === '1' ? '0' : '1';
            const msg = nuevoEstado === '1' ? "¿Deseas abrir el Biblioplex para nuevos registros?" : "¿Deseas cerrar el sistema para impedir que entren más alumnos?";
            
            mostrarConfirmacion(msg, "Estado de Inscripciones", () => {
                fetch('admin_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'toggle_registro', estado: nuevoEstado })
                }).then(res => res.json()).then(data => {
                    if(data.status === 'success') location.reload();
                });
            });
        }

        function toggleInicio() {
            const nuevoEstado = eventoIniciado === '1' ? '0' : '1';
            
            if (nuevoEstado === '1' && kitsPendientes > 0) {
                mostrarAlerta(`Aún hay ${kitsPendientes} jugador(es) del Día ${diaActivo} sin su kit asignado. No puedes iniciar el evento hasta que hayas marcado la casilla de "Kit Entregado" para todos en la tabla.`, "Faltan Kits por Entregar");
                return;
            }

            const msg = nuevoEstado === '1' 
                ? `¿Iniciar oficialmente el evento del Día ${diaActivo}? Esto bloqueará la modificación de los kits y habilitará la edición de victorias.` 
                : `¿Pausar el evento del Día ${diaActivo}? Las victorias no podrán ser editadas temporalmente y se podrán modificar kits de nuevo.`;
            
            mostrarConfirmacion(msg, "Inicio de Evento", () => {
                fetch('admin_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'toggle_inicio', estado: nuevoEstado })
                }).then(res => res.json()).then(data => {
                    if(data.status === 'success') location.reload();
                });
            });
        }

        function toggleEvento() {
            const nuevoEstado = eventoTerminado === '1' ? '0' : '1';
            const msg = nuevoEstado === '1' 
                ? `¿Estás seguro de TERMINAR el evento del Día ${diaActivo}? Esto congelará las victorias permanentemente y enviará automáticamente a todos al anuncio del GANADOR.` 
                : `¿Deseas REANUDAR el evento del Día ${diaActivo}? Las pantallas del ganador volverán a mostrar el marcador normal y se habilitarán las victorias si el evento está iniciado.`;
            
            mostrarConfirmacion(msg, "Cierre del Evento", () => {
                fetch('admin_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'toggle_evento', estado: nuevoEstado })
                }).then(res => res.json()).then(data => {
                    if(data.status === 'success') location.reload();
                });
            });
        }

        function toggleEntregado(id, isChecked) {
            fetch('admin_actions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'toggle_entregado', id: id, entregado: isChecked })
            }).then(res => res.json()).then(data => {
                if (data.status === 'error') {
                    mostrarAlerta(data.message, "Acción Bloqueada");
                    document.getElementById(`kit-chk-${id}`).checked = !isChecked;
                } else {
                    location.reload();
                }
            });
        }

        function actualizarPartidas(id, partidasValor) {
            fetch('admin_actions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'actualizar_partidas', id: id, partidas: partidasValor })
            }).then(() => location.reload());
        }

        function cambiarFacultad(id, nuevaFacultad, facultadActual) {
            let facultadDestino = nuevaFacultad;
            
            if (nuevaFacultad === facultadActual) {
                facultadDestino = ""; 
            } else {
                if (kitsDisponiblesGlobales[nuevaFacultad] <= 0) {
                    mostrarAlerta(`El inventario GLOBAL de ${nuevaFacultad} está agotado. Libera algún kit o modifica los límites.`, "Sin inventario");
                    return;
                }
            }

            fetch('admin_actions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'cambiar_facultad', id: id, facultad: facultadDestino })
            }).then(() => location.reload());
        }

        function abrirModalEditarNombre(id, nombre, apellido) {
            document.getElementById('edit_jugador_id').value = id;
            document.getElementById('edit_nombre').value = nombre;
            document.getElementById('edit_apellido').value = apellido;
            
            document.getElementById('modal-editar-nombre').classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('editar-nombre-caja').classList.replace('scale-95', 'scale-100');
                document.getElementById('editar-nombre-caja').classList.replace('opacity-0', 'opacity-100');
            }, 10);
        }

        function cerrarModalEditarNombre() {
            document.getElementById('editar-nombre-caja').classList.replace('scale-100', 'scale-95');
            document.getElementById('editar-nombre-caja').classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => document.getElementById('modal-editar-nombre').classList.add('hidden'), 300);
        }

        function guardarNombre() {
            const id = document.getElementById('edit_jugador_id').value;
            const nombre = document.getElementById('edit_nombre').value.trim();
            const apellido = document.getElementById('edit_apellido').value.trim();

            if (nombre === "" || apellido === "") {
                mostrarAlerta("El nombre y apellido no pueden estar vacíos.", "Faltan datos");
                return;
            }

            const btn = document.getElementById('btnGuardarNombre');
            btn.innerText = "Guardando...";
            btn.disabled = true;

            fetch('admin_actions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'editar_nombre', id: id, nombre: nombre, apellido: apellido })
            }).then(res => res.json()).then(data => {
                if(data.status === 'success') location.reload();
                else {
                    mostrarAlerta("No se pudo actualizar el nombre.", "Error");
                    btn.innerText = "Guardar";
                    btn.disabled = false;
                }
            });
        }

        function abrirModalLimites() {
            if (registroAbierto === '1') {
                mostrarAlerta("Debes cerrar las inscripciones en la barra superior antes de modificar los límites del inventario.", "Acción Bloqueada");
                return;
            }
            document.getElementById('modal-limites').classList.remove('hidden');
            setTimeout(() => document.getElementById('limites-caja').classList.replace('scale-95', 'scale-100'), 10);
            setTimeout(() => document.getElementById('limites-caja').classList.replace('opacity-0', 'opacity-100'), 10);
        }

        function cerrarModalLimites() {
            document.getElementById('limites-caja').classList.replace('scale-100', 'scale-95');
            document.getElementById('limites-caja').classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => document.getElementById('modal-limites').classList.add('hidden'), 300);
        }

        function guardarLimitesDesdeModal() {
            const limitesData = {
                'Plumargéntea': document.getElementById('modal_lim_Plumargéntea').value,
                'Prismari': document.getElementById('modal_lim_Prismari').value,
                'Flosmarcitus': document.getElementById('modal_lim_Flosmarcitus').value,
                'Sapiéntium': document.getElementById('modal_lim_Sapiéntium').value,
                'Quandrix': document.getElementById('modal_lim_Quandrix').value
            };
            const btn = document.getElementById('btnGuardarModal');
            btn.innerText = "Guardando...";
            btn.disabled = true;
            fetch('admin_actions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'guardar_limites', limites: limitesData })
            }).then(() => location.reload());
        }

        function toggleSelectAll(source) {
            document.querySelectorAll('.row-checkbox').forEach(cb => { 
                if(cb.closest('tr').style.display !== 'none') cb.checked = source.checked; 
            });
            actualizarBotonEliminar();
        }

        function actualizarBotonEliminar() {
            const btn = document.getElementById('btnEliminar');
            const countSpan = document.getElementById('btnEliminarCount');
            const count = document.querySelectorAll('.row-checkbox:checked').length;
            
            if (count > 0) { 
                btn.classList.remove('hidden'); 
                btn.classList.add('flex');
                countSpan.innerText = count; 
            } else { 
                btn.classList.add('hidden'); 
                btn.classList.remove('flex');
            }
        }

        function eliminarSeleccionados() {
            const checkboxes = document.querySelectorAll('.row-checkbox:checked');
            if (checkboxes.length === 0) return;
            const idsParaEliminar = Array.from(checkboxes).map(cb => cb.value);
            mostrarConfirmacion(`¿Eliminar ${checkboxes.length} registro(s) de la base de datos?`, "Eliminar Jugadores", () => {
                fetch('admin_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'delete_jugadores', ids: idsParaEliminar })
                }).then(() => location.reload());
            });
        }

        function setFiltroCasa(casaSeleccionada) {
            filtroCasaActivo = casaSeleccionada;
            sessionStorage.setItem('filtroCasa', casaSeleccionada);
            
            document.querySelectorAll('.btn-filtro-casa').forEach(btn => {
                const btnCasa = btn.getAttribute('data-casa');
                btn.classList.remove('bg-white', 'shadow-sm', 'ring-1', 'ring-purple-300', 'opacity-100', 'dark:bg-slate-700', 'dark:ring-purple-500');
                btn.classList.add('grayscale', 'opacity-40', 'hover:bg-gray-200/50', 'dark:hover:bg-slate-700/50');
                
                const icon = btn.querySelector('img, svg');
                if (icon) icon.classList.remove('scale-110', 'drop-shadow-md');

                if (btnCasa === casaSeleccionada) {
                    btn.classList.remove('grayscale', 'opacity-40', 'hover:bg-gray-200/50', 'dark:hover:bg-slate-700/50');
                    btn.classList.add('bg-white', 'dark:bg-slate-700', 'shadow-sm', 'ring-1', 'ring-purple-300', 'dark:ring-purple-500', 'opacity-100');
                    
                    if (icon) icon.classList.add('scale-110', 'drop-shadow-md');
                }
            });
            filtrarTabla();
        }

        function setFiltroKit(estado) {
            filtroKitActivo = estado;
            sessionStorage.setItem('filtroKit', estado);
            
            document.querySelectorAll('.btn-filtro-kit').forEach(btn => {
                btn.classList.remove('bg-white', 'dark:bg-slate-700', 'shadow-sm', 'ring-1', 'ring-blue-300', 'dark:ring-blue-500', 'ring-emerald-300', 'dark:ring-emerald-500', 'ring-amber-300', 'dark:ring-amber-500', 'text-blue-700', 'dark:text-blue-400', 'text-emerald-600', 'dark:text-emerald-400', 'text-amber-600', 'dark:text-amber-400', 'opacity-100');
                btn.classList.add('text-gray-400', 'opacity-60', 'hover:bg-gray-200/50', 'dark:hover:bg-slate-700/50');
            });

            const btnActivo = document.getElementById(`btn-kit-${estado}`);
            btnActivo.classList.remove('text-gray-400', 'opacity-60', 'hover:bg-gray-200/50', 'dark:hover:bg-slate-700/50');
            btnActivo.classList.add('bg-white', 'dark:bg-slate-700', 'shadow-sm', 'ring-1', 'opacity-100');
            
            if(estado === 'todos') {
                btnActivo.classList.add('ring-blue-300', 'dark:ring-blue-500', 'text-blue-700', 'dark:text-blue-400');
            } else if(estado === 'entregados') {
                btnActivo.classList.add('ring-emerald-300', 'dark:ring-emerald-500', 'text-emerald-600', 'dark:text-emerald-400');
            } else if(estado === 'pendientes') {
                btnActivo.classList.add('ring-amber-300', 'dark:ring-amber-500', 'text-amber-600', 'dark:text-amber-400');
            }

            filtrarTabla();
        }

        function filtrarTabla() {
            const txt = document.getElementById('buscarNombre').value.toLowerCase();
            sessionStorage.setItem('filtroTexto', document.getElementById('buscarNombre').value);
            const casa = filtroCasaActivo.toLowerCase();
            const estadoKit = filtroKitActivo; 
            
            document.querySelectorAll('.jugador-fila').forEach(fila => {
                const nombre = fila.querySelector('.jugador-nombre').textContent.trim().toLowerCase();
                const casaVal = fila.querySelector('.jugador-casa-valor').textContent.trim().toLowerCase();
                const estaEntregado = fila.getAttribute('data-entregado') === '1';
                
                let matchKit = true;
                if (estadoKit === 'entregados' && !estaEntregado) matchKit = false;
                if (estadoKit === 'pendientes' && estaEntregado) matchKit = false;

                fila.style.display = (nombre.includes(txt) && (casa === "" || casaVal === casa) && matchKit) ? '' : 'none';
            });
            document.getElementById('selectAll').checked = false; 
            actualizarBotonEliminar();
        }

        let adminTotalInscritos = <?php echo count($jugadoresDiarios); ?>;
        
        async function vigilarNuevosRegistros() {
            try {
                const res = await fetch('api_ultimos_registros.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ init: true })
                });
                const data = await res.json();
                
                if (data.status === 'success') {
                    if (data.total_inscritos !== adminTotalInscritos && data.dia_activo === diaActivo) {
                        location.reload(); 
                    } else if (data.registro_abierto !== registroAbierto) {
                        location.reload(); 
                    }

                    // Actualizar el contador de jugadores en vivo (activos en el cuestionario)
                    if (data.activos !== undefined) {
                        const ind = document.getElementById('indicador-activos');
                        const cnt = document.getElementById('contador-activos');
                        if (data.activos > 0) {
                            ind.classList.remove('hidden');
                            ind.classList.add('flex');
                            cnt.innerText = data.activos;
                        } else {
                            ind.classList.add('hidden');
                            ind.classList.remove('flex');
                        }
                    }
                }
            } catch (e) {}
        }
        setInterval(vigilarNuevosRegistros, 5000);

    </script>
</head>
<body class="bg-slate-100 dark:bg-slate-950 font-sans min-h-screen pt-[130px] lg:pt-24 relative transition-colors duration-300">

    <nav class="fixed top-0 left-0 w-full bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-gray-200 dark:border-slate-800 shadow-sm z-50 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 py-3">
            <div class="flex flex-col lg:flex-row justify-between items-center gap-3 md:gap-4">
                
                <div class="flex items-center justify-between w-full lg:w-auto gap-4">
                    <div class="flex items-center gap-3">
                        <!-- Botón de Cerrar Sesión -->
                        <a href="logout.php" class="p-2 rounded-xl bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-800/60 transition-colors shadow-sm flex items-center justify-center" title="Cerrar Sesión">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </a>
                        <span class="font-black text-purple-700 dark:text-purple-400 tracking-widest text-lg md:text-xl">STRIXHAVEN</span>
                    </div>
                    
                    <div class="relative">
                        <button id="btn-enlaces" onclick="toggleMenu()" class="flex items-center gap-2 bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 px-4 py-2 rounded-xl text-sm font-bold hover:bg-purple-200 dark:hover:bg-purple-800/60 transition-colors shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd" />
                            </svg>
                            Menú
                        </button>
                    </div>
                </div>
                
                <div class="flex flex-col xl:flex-row items-center gap-3 w-full lg:w-auto">
                    
                    <!-- Indicador de jugadores activos movido al Header -->
                    <div id="indicador-activos" class="hidden bg-amber-100 dark:bg-amber-900/40 border border-amber-300 dark:border-amber-700 text-amber-700 dark:text-amber-400 px-4 py-2 rounded-xl text-xs font-bold items-center gap-2 shadow-sm transition-all whitespace-nowrap w-full xl:w-auto justify-center">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping"></span>
                        <span id="contador-activos">0</span> en proceso
                    </div>

                    <div class="flex items-center justify-between lg:justify-center gap-2 sm:gap-4 bg-gray-50 dark:bg-slate-800 px-3 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 shadow-inner w-full lg:w-auto overflow-x-auto custom-scrollbar transition-colors duration-300">
                        
                        <div class="flex items-center space-x-1 sm:space-x-2 flex-shrink-0">
                            <span class="text-[9px] sm:text-[10px] uppercase font-bold text-gray-400 dark:text-gray-500 tracking-wider">Inscripción:</span>
                            <span class="font-bold text-[10px] md:text-xs <?php echo $registro_abierto == '0' ? 'text-red-500' : 'text-gray-400 dark:text-gray-600'; ?>">Off</span>
                            <button onclick="toggleRegistro()" class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors focus:outline-none ring-2 ring-emerald-500/50 dark:ring-emerald-500/30 <?php echo $registro_abierto == '1' ? 'bg-emerald-500' : 'bg-red-400 dark:bg-red-500/50'; ?>">
                                <span class="inline-block h-3 w-3 transform rounded-full bg-white transition-transform shadow-sm <?php echo $registro_abierto == '1' ? 'translate-x-6' : 'translate-x-1'; ?>"></span>
                            </button>
                            <span class="font-bold text-[10px] md:text-xs <?php echo $registro_abierto == '1' ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-400 dark:text-gray-600'; ?>">On</span>
                        </div>
                        
                        <div class="w-px h-5 bg-gray-300 dark:bg-slate-600 flex-shrink-0"></div>

                        <div class="flex items-center space-x-1 sm:space-x-2 flex-shrink-0">
                            <span class="text-[9px] sm:text-[10px] uppercase font-bold text-gray-400 dark:text-gray-500 tracking-wider">Iniciar:</span>
                            <span class="font-bold text-[10px] md:text-xs <?php echo $evento_iniciado == '0' ? 'text-blue-500 dark:text-blue-400' : 'text-gray-400 dark:text-gray-600'; ?>">No</span>
                            <button onclick="toggleInicio()" class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors focus:outline-none ring-2 ring-blue-500/50 dark:ring-blue-500/30 <?php echo $evento_iniciado == '1' ? 'bg-blue-500' : 'bg-gray-300 dark:bg-slate-600'; ?>">
                                <span class="inline-block h-3 w-3 transform rounded-full bg-white transition-transform shadow-sm <?php echo $evento_iniciado == '1' ? 'translate-x-6' : 'translate-x-1'; ?>"></span>
                            </button>
                            <span class="font-bold text-[10px] md:text-xs <?php echo $evento_iniciado == '1' ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 dark:text-gray-600'; ?>">Sí</span>
                        </div>

                        <div class="w-px h-5 bg-gray-300 dark:bg-slate-600 flex-shrink-0"></div>
                        
                        <div class="flex items-center space-x-1 sm:space-x-2 flex-shrink-0">
                            <span class="text-[9px] sm:text-[10px] uppercase font-bold text-gray-400 dark:text-gray-500 tracking-wider">Fin Evento:</span>
                            <span class="font-bold text-[10px] md:text-xs <?php echo $evento_terminado == '0' ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 dark:text-gray-600'; ?>">No</span>
                            <button onclick="toggleEvento()" class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors focus:outline-none ring-2 ring-amber-500/50 dark:ring-amber-500/30 <?php echo $evento_terminado == '1' ? 'bg-amber-500' : 'bg-gray-300 dark:bg-slate-600'; ?>">
                                <span class="inline-block h-3 w-3 transform rounded-full bg-white transition-transform shadow-sm <?php echo $evento_terminado == '1' ? 'translate-x-6' : 'translate-x-1'; ?>"></span>
                            </button>
                            <span class="font-bold text-[10px] md:text-xs <?php echo $evento_terminado == '1' ? 'text-amber-600 dark:text-amber-400' : 'text-gray-400 dark:text-gray-600'; ?>">Sí</span>
                        </div>

                        <div class="w-px h-5 bg-gray-300 dark:bg-slate-600 flex-shrink-0"></div>

                        <div class="flex items-center space-x-1 sm:space-x-2 flex-shrink-0">
                            <span class="text-[9px] sm:text-[10px] uppercase font-bold text-gray-400 dark:text-gray-500 tracking-wider">Día:</span>
                            <span class="font-bold text-[10px] md:text-xs <?php echo $dia_activo == '1' ? 'text-purple-600 dark:text-purple-400' : 'text-gray-400 dark:text-gray-600'; ?>">1</span>
                            <button onclick="toggleDia()" class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors focus:outline-none ring-2 ring-purple-500/50 dark:ring-purple-500/30 <?php echo $dia_activo == '2' ? 'bg-purple-600' : 'bg-gray-300 dark:bg-slate-600'; ?>">
                                <span class="inline-block h-3 w-3 transform rounded-full bg-white transition-transform shadow-sm <?php echo $dia_activo == '2' ? 'translate-x-6' : 'translate-x-1'; ?>"></span>
                            </button>
                            <span class="font-bold text-[10px] md:text-xs <?php echo $dia_activo == '2' ? 'text-purple-600 dark:text-purple-400' : 'text-gray-400 dark:text-gray-600'; ?>">2</span>
                        </div>

                        <div class="w-px h-5 bg-gray-300 dark:bg-slate-600 flex-shrink-0"></div>

                        <!-- Botón de Modo Oscuro -->
                        <button onclick="toggleTheme()" class="p-2 rounded-full bg-gray-200 dark:bg-slate-700 text-gray-600 dark:text-amber-400 hover:bg-gray-300 dark:hover:bg-slate-600 transition-colors shadow-sm flex-shrink-0" title="Alternar Modo Oscuro">
                            <svg class="w-4 h-4 hidden dark:block" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4.22 4.22a1 1 0 011.415 0l.708.708a1 1 0 01-1.414 1.414l-.708-.708a1 1 0 010-1.414zm3.78 3.78a1 1 0 010 2h-1a1 1 0 110-2h1zM14.22 15.78a1 1 0 010 1.415l-.708.708a1 1 0 01-1.414-1.414l.708-.708a1 1 0 011.415 0zM10 16a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zm-4.22-1.414a1 1 0 011.414 1.414l-.708.708a1 1 0 01-1.415-1.415l.708-.708zM4 10a1 1 0 01-1-1H2a1 1 0 110-2h1a1 1 0 011 1zm1.78-4.22a1 1 0 010-1.415l.708-.708a1 1 0 011.414 1.414l-.708.708a1 1 0 01-1.414 0zM10 5a5 5 0 100 10 5 5 0 000-10z"></path></svg>
                            <svg class="w-4 h-4 block dark:hidden" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        </button>

                    </div>
                </div>
            </div>
        </div>

        <!-- MENÚ HORIZONTAL DESPLEGABLE -->
        <div id="dropdown-enlaces" class="hidden w-full bg-gray-50/95 dark:bg-slate-800/95 border-t border-gray-200 dark:border-slate-700 backdrop-blur-md shadow-inner transition-all">
            <div class="max-w-7xl mx-auto px-4 py-3 flex flex-row flex-wrap justify-center gap-2 md:gap-3">
                <a href="index.html" target="_blank" class="flex items-center gap-1.5 px-4 py-2 text-sm text-gray-700 dark:text-gray-200 bg-white dark:bg-slate-700 hover:bg-purple-50 dark:hover:bg-slate-600 hover:text-purple-700 dark:hover:text-purple-300 rounded-xl border border-gray-200 dark:border-slate-600 shadow-sm font-medium transition-colors">📝 Cuestionario</a>
                <a href="pantalla_registro.php" target="_blank" class="flex items-center gap-1.5 px-4 py-2 text-sm text-indigo-600 dark:text-indigo-400 bg-white dark:bg-slate-700 hover:bg-indigo-50 dark:hover:bg-slate-600 rounded-xl border border-indigo-200 dark:border-indigo-900/50 shadow-sm font-bold transition-colors">📺 Live Screen</a>
                <a href="index.html?admin=true" target="_blank" class="flex items-center gap-1.5 px-4 py-2 text-sm text-amber-600 dark:text-amber-400 bg-white dark:bg-slate-700 hover:bg-amber-50 dark:hover:bg-slate-600 rounded-xl border border-amber-200 dark:border-amber-900/50 shadow-sm font-bold transition-colors">👑 Modo Kiosko</a>
                
                <a href="qr_staff.html" target="_blank" class="group relative flex items-center gap-1.5 px-4 py-2 text-sm text-blue-600 dark:text-blue-400 bg-white dark:bg-slate-700 hover:bg-blue-50 dark:hover:bg-slate-600 rounded-xl border border-blue-200 dark:border-blue-900/50 shadow-sm font-bold transition-colors">
                    📱 QR VIP
                    <div class="absolute top-full left-1/2 transform -translate-x-1/2 mt-3 p-4 w-64 sm:w-72 bg-white rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.5)] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-[100] border border-gray-200 flex flex-col items-center">
                        <div class="absolute -top-2 left-1/2 transform -translate-x-1/2 w-4 h-4 bg-white border-t border-l border-gray-200 rotate-45"></div>
                        <div class="relative w-full bg-white rounded-xl border-2 border-blue-500/20 p-2 flex justify-center items-center aspect-square">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=https://ericportnoy.gg/strixhaven/index.html?staff=true&margin=10" alt="QR VIP" class="w-full h-full object-contain">
                        </div>
                        <p class="text-xs text-center mt-3 text-slate-500 font-bold uppercase tracking-widest whitespace-nowrap">Escanear Acceso</p>
                    </div>
                </a>

                <a href="test_estres.php" target="_blank" class="flex items-center gap-1.5 px-4 py-2 text-sm text-emerald-600 dark:text-emerald-400 bg-white dark:bg-slate-700 hover:bg-emerald-50 dark:hover:bg-slate-600 rounded-xl border border-emerald-200 dark:border-emerald-900/50 shadow-sm font-bold transition-colors">⚡ Stress Tester</a>
            </div>
        </div>
    </nav>
    <div class="max-w-7xl mx-auto px-4 md:px-8 pt-4">
        
        <?php if($evento_iniciado == '1'): ?>
        <div class="mb-6 flex justify-end">
            <div class="bg-blue-100 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-400 px-4 py-2 rounded-xl text-sm font-bold shadow-sm inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" /></svg>
                El Evento está Activo (Entrega de Kits Bloqueada)
            </div>
        </div>
        <?php endif; ?>

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-700 p-6 md:p-8 mb-8 relative transition-colors duration-300">
            <div class="flex justify-between items-center cursor-pointer select-none" onclick="toggleInventario()">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Estado del Inventario</h2>
                </div>
                <button class="p-2 bg-gray-100 dark:bg-slate-700 rounded-full text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-slate-600 transition-colors">
                    <svg id="icon-inventario-arrow" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transform transition-transform rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
            </div>
            
            <div id="inventario-content" class="transition-all duration-500 ease-in-out overflow-hidden max-h-0 opacity-0 mt-0">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-8 mt-6">
                    <?php foreach($conteo_diario as $facultad => $datosDia): 
                        $maxGlobal = $limites[$facultad] ?? 20;
                        $asignadosGlobales = $conteo_global[$facultad] ?? 0;
                        $disponiblesGlobales = max(0, $maxGlobal - $asignadosGlobales);
                        
                        $bg_disp = $disponiblesGlobales > 5 ? 'bg-blue-50 dark:bg-blue-900/20' : ($disponiblesGlobales > 0 ? 'bg-amber-50 dark:bg-amber-900/20' : 'bg-red-50 dark:bg-red-900/20');
                        $text_disp = $disponiblesGlobales > 5 ? 'text-blue-700 dark:text-blue-400' : ($disponiblesGlobales > 0 ? 'text-amber-700 dark:text-amber-400' : 'text-red-600 dark:text-red-400');
                    ?>
                        <div class="p-5 border border-gray-200 dark:border-slate-700 rounded-2xl bg-white dark:bg-slate-800 shadow-sm flex flex-col relative overflow-hidden transition-colors duration-300">
                            
                            <div class="flex flex-col items-center border-b border-gray-100 dark:border-slate-700 pb-3 mb-4">
                                <img src="<?php echo $logos[$facultad]; ?>" class="w-10 h-10 object-contain drop-shadow-sm mb-2" onerror="this.style.display='none'">
                                <h3 class="font-extrabold text-base text-gray-800 dark:text-gray-100 text-center tracking-tight"><?php echo $facultad; ?></h3>
                                <div class="mt-2 flex items-center bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400 px-2.5 py-0.5 rounded-full border border-amber-200 dark:border-amber-800/50">
                                    <span class="text-[10px] font-black uppercase tracking-tighter mr-1">Puntos Día <?php echo $dia_activo; ?>:</span>
                                    <span class="text-sm font-black"><?php echo $datosDia['puntos']; ?></span>
                                </div>
                            </div>
                            
                            <div class="space-y-2 mb-4 flex-grow">
                                <div class="flex justify-between items-center px-2 py-1">
                                    <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase">Asignados Día <?php echo $dia_activo; ?></span>
                                    <span class="text-sm font-bold text-gray-700 dark:text-gray-200"><?php echo $datosDia['asignados']; ?></span>
                                </div>
                                <div class="flex justify-between items-center px-2 py-1">
                                    <span class="text-[10px] font-bold text-emerald-500 dark:text-emerald-500 uppercase">Entregados Día <?php echo $dia_activo; ?></span>
                                    <span class="text-sm font-bold text-emerald-600 dark:text-emerald-400"><?php echo $datosDia['entregados']; ?></span>
                                </div>
                                
                                <div class="flex justify-between items-center <?php echo $bg_disp; ?> px-3 py-2 rounded-lg border dark:border-transparent mt-2">
                                    <span class="text-[10px] font-bold <?php echo $text_disp; ?> uppercase">Disponibles Globales</span>
                                    <span class="text-xl font-black <?php echo $text_disp; ?>"><?php echo $disponiblesGlobales; ?></span>
                                </div>
                            </div>
                            
                            <div class="mt-auto pt-3 border-t border-gray-100 dark:border-slate-700 text-center">
                                <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase block mb-1">Máximo Global Asignado</span>
                                <span class="text-lg font-black text-gray-800 dark:text-gray-100"><?php echo $maxGlobal; ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="bg-gray-50 dark:bg-slate-900/50 rounded-xl p-4 border border-gray-200 dark:border-slate-700 mb-6 flex flex-col sm:flex-row justify-around items-center gap-4 max-w-3xl mx-auto text-center transition-colors duration-300">
                    <div>
                        <span class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Máximo Global</span>
                        <span class="text-2xl font-black text-gray-700 dark:text-gray-200"><?php echo $total_max_kits; ?></span>
                    </div>
                    <div class="hidden sm:block h-8 w-px bg-gray-300 dark:bg-slate-700"></div>
                    <div>
                        <span class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Restante Global</span>
                        <span class="text-2xl font-black text-purple-600 dark:text-purple-400"><?php echo $total_kits_restantes; ?></span>
                    </div>
                </div>
                
                <div class="flex justify-center">
                    <button onclick="abrirModalLimites()" 
                            class="font-bold py-3 px-16 rounded-xl transition shadow-lg <?php echo $registro_abierto == '1' ? 'bg-gray-400 dark:bg-slate-600 text-white dark:text-gray-300 cursor-not-allowed opacity-70' : 'bg-purple-600 hover:bg-purple-700 text-white'; ?>"
                            <?php echo $registro_abierto == '1' ? 'title="Debes cerrar las inscripciones en la barra superior antes de poder editar los límites"' : ''; ?>>
                        Ajustar Límites Globales
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden mb-8 transition-colors duration-300">
            <!-- HEADER DE LA TABLA (MÁS LIMPIO AHORA) -->
            <div class="bg-gray-50 dark:bg-slate-800/50 px-6 py-5 border-b border-gray-200 dark:border-slate-700 flex flex-col xl:flex-row justify-between items-center gap-4 min-h-[80px]">
                
                <div class="flex items-center gap-3 w-full xl:w-auto">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white whitespace-nowrap">Directorio Día <?php echo $dia_activo; ?></h2>
                    <button onclick="location.reload()" class="p-2 bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 hover:bg-purple-200 dark:hover:bg-purple-800/60 rounded-lg transition-colors" title="Actualizar">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                    </button>
                </div>

                <div class="flex flex-col md:flex-row w-full xl:w-auto gap-3 items-center">
                    <input type="text" id="buscarNombre" onkeyup="filtrarTabla()" placeholder="Buscar mago..." class="w-full md:w-48 px-4 py-2.5 bg-white dark:bg-slate-900 border border-gray-300 dark:border-slate-700 rounded-xl text-sm text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-purple-400 dark:focus:ring-purple-500 transition-colors">
                    
                    <!-- Filtros Casa -->
                    <div class="flex items-center space-x-1 bg-gray-100/70 dark:bg-slate-900/50 p-1.5 rounded-xl border border-gray-200 dark:border-slate-700 w-full md:w-auto justify-center overflow-x-auto transition-colors duration-300">
                        <button onclick="setFiltroCasa('')" data-casa="" class="btn-filtro-casa p-1.5 rounded-lg transition-all bg-white dark:bg-slate-700 shadow-sm ring-1 ring-purple-300 dark:ring-purple-500 opacity-100 flex-shrink-0" title="Todas las Facultades">
                            <img src="img/strix.png" class="w-6 h-6 object-contain transition-transform scale-110 drop-shadow-md">
                        </button>
                        <?php foreach($logos as $fac => $img): ?>
                            <button onclick="setFiltroCasa('<?php echo $fac; ?>')" data-casa="<?php echo $fac; ?>" class="btn-filtro-casa p-1.5 rounded-lg transition-all grayscale opacity-40 hover:bg-gray-200/50 dark:hover:bg-slate-700/50 hover:grayscale-0 hover:opacity-100 flex-shrink-0" title="<?php echo $fac; ?>">
                                <img src="<?php echo $img; ?>" class="w-6 h-6 object-contain transition-transform">
                            </button>
                        <?php endforeach; ?>
                        <button onclick="setFiltroCasa('sin asignar')" data-casa="sin asignar" class="btn-filtro-casa p-1.5 rounded-lg transition-all grayscale opacity-40 hover:bg-gray-200/50 dark:hover:bg-slate-700/50 hover:grayscale-0 hover:opacity-100 flex-shrink-0" title="Sin Asignar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 dark:text-gray-400 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                            </svg>
                        </button>
                    </div>

                    <!-- Filtros Kit -->
                    <div class="flex items-center space-x-1 bg-gray-100/70 dark:bg-slate-900/50 p-1.5 rounded-xl border border-gray-200 dark:border-slate-700 w-full md:w-auto justify-center overflow-x-auto transition-colors duration-300">
                        <button onclick="setFiltroKit('todos')" id="btn-kit-todos" class="btn-filtro-kit px-3 py-1.5 rounded-lg transition-all bg-white dark:bg-slate-700 shadow-sm ring-1 ring-blue-300 dark:ring-blue-500 text-xs font-bold text-blue-700 dark:text-blue-400 flex-shrink-0 opacity-100" title="Todos los Kits">
                            📦 Todos
                        </button>
                        <button onclick="setFiltroKit('entregados')" id="btn-kit-entregados" class="btn-filtro-kit px-3 py-1.5 rounded-lg transition-all text-gray-400 opacity-60 hover:bg-gray-200/50 dark:hover:bg-slate-700/50 hover:text-emerald-600 dark:hover:text-emerald-400 hover:opacity-100 text-xs font-bold flex-shrink-0" title="Kits Entregados">
                            ✅ Entregados
                        </button>
                        <button onclick="setFiltroKit('pendientes')" id="btn-kit-pendientes" class="btn-filtro-kit px-3 py-1.5 rounded-lg transition-all text-gray-400 opacity-60 hover:bg-gray-200/50 dark:hover:bg-slate-700/50 hover:text-amber-600 dark:hover:text-amber-400 hover:opacity-100 text-xs font-bold flex-shrink-0" title="Kits Pendientes">
                            ⏳ Pendientes
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">
                    <thead class="bg-white dark:bg-slate-800 transition-colors duration-300">
                        <tr>
                            <th class="px-6 py-4 text-left w-12"><input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)" class="w-5 h-5 text-purple-600 rounded border-gray-300 dark:border-slate-600 cursor-pointer bg-white dark:bg-slate-700"></th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase">Jugador</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase">Facultad</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 dark:text-gray-500 uppercase">Kit Entregado</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 dark:text-gray-500 uppercase">Victorias</th>
                        </tr>
                    </thead>
                    <tbody id="tablaJugadores" class="bg-white dark:bg-slate-800 divide-y divide-gray-100 dark:divide-slate-700 transition-colors duration-300">
                        <?php foreach($jugadoresDiarios as $jugador): ?>
                        <tr class="jugador-fila <?php echo $jugador['entregado'] ? 'bg-emerald-50/50 dark:bg-emerald-900/10' : 'hover:bg-gray-50 dark:hover:bg-slate-700/50'; ?> transition-colors duration-200" data-id="<?php echo $jugador['id']; ?>" data-entregado="<?php echo $jugador['entregado'] ? '1' : '0'; ?>">
                            <td class="px-6 py-4"><input type="checkbox" class="row-checkbox w-5 h-5 text-purple-600 rounded border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 cursor-pointer" value="<?php echo $jugador['id']; ?>" onchange="actualizarBotonEliminar()"></td>
                            <td class="px-6 py-4 text-sm text-gray-400 dark:text-gray-500">#<?php echo str_pad($jugador['id'], 4, '0', STR_PAD_LEFT); ?></td>
                            
                            <td class="px-6 py-4 text-left">
                                <div class="flex items-center gap-2 group">
                                    <span class="text-sm font-bold text-gray-800 dark:text-gray-200 jugador-nombre">
                                        <?php echo htmlspecialchars($jugador['nombre'] . ' ' . $jugador['apellido']); ?>
                                    </span>
                                    <button onclick="abrirModalEditarNombre(<?php echo $jugador['id']; ?>, '<?php echo addslashes(htmlspecialchars($jugador['nombre'], ENT_QUOTES)); ?>', '<?php echo addslashes(htmlspecialchars($jugador['apellido'], ENT_QUOTES)); ?>')" class="text-gray-400 dark:text-gray-500 hover:text-purple-600 dark:hover:text-purple-400 opacity-0 group-hover:opacity-100 transition-opacity p-1 bg-gray-100 dark:bg-slate-700 rounded-md hover:bg-purple-100 dark:hover:bg-slate-600" title="Editar Nombre">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                    </button>
                                </div>
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex items-center space-x-1 bg-gray-100/70 dark:bg-slate-900/50 p-1 rounded-xl <?php echo $jugador['entregado'] ? 'opacity-50 pointer-events-none' : ''; ?>">
                                        <?php foreach($logos as $fac => $img): 
                                            $es_actual = ($jugador['facultad'] === $fac);
                                            $estilo_img = $es_actual ? 'scale-110 drop-shadow-md' : 'grayscale opacity-40 hover:grayscale-0 hover:opacity-100';
                                            $bg_btn = $es_actual ? 'bg-white dark:bg-slate-700 shadow-sm ring-1 ring-purple-100 dark:ring-slate-600' : 'hover:bg-gray-200/50 dark:hover:bg-slate-700/50';
                                        ?>
                                            <button onclick="cambiarFacultad(<?php echo $jugador['id']; ?>, '<?php echo $fac; ?>', '<?php echo $jugador['facultad']; ?>')" class="p-1.5 rounded-lg transition-all <?php echo $bg_btn; ?>">
                                                <img src="<?php echo $img; ?>" class="w-6 h-6 object-contain <?php echo $estilo_img; ?>">
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <span class="jugador-casa-valor ml-4 text-xs font-bold <?php echo $jugador['entregado'] ? 'text-gray-400 dark:text-gray-600' : 'text-gray-700 dark:text-gray-300'; ?>">
                                        <?php echo !empty($jugador['facultad']) ? $jugador['facultad'] : '<span class="text-red-500 italic">Sin asignar</span>'; ?>
                                    </span>
                                    
                                    <?php if($jugador['entregado']): ?><span class="ml-2 text-[10px]">🔒</span><?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php $kit_disabled = ($evento_iniciado == '1') ? 'disabled title="El evento ya inició, no se pueden modificar los kits"' : ''; ?>
                                <input type="checkbox" id="kit-chk-<?php echo $jugador['id']; ?>" onchange="toggleEntregado(<?php echo $jugador['id']; ?>, this.checked)" class="w-6 h-6 text-emerald-500 rounded border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed" <?php echo $jugador['entregado'] ? 'checked' : ''; ?> <?php echo $kit_disabled; ?>>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php if($jugador['entregado']): 
                                    $disabled = ($evento_terminado == '1' || $evento_iniciado == '0') ? 'disabled' : '';
                                    $titleDisabled = '';
                                    if ($evento_terminado == '1') $titleDisabled = 'title="El evento ha terminado"';
                                    elseif ($evento_iniciado == '0') $titleDisabled = 'title="Debes iniciar el evento en el panel superior primero"';
                                ?>
                                    <input type="number" min="0" value="<?php echo $jugador['partidas_ganadas'] ?? 0; ?>" onchange="actualizarPartidas(<?php echo $jugador['id']; ?>, this.value)" class="w-16 py-1 px-2 text-center bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-lg font-bold text-amber-600 dark:text-amber-400 text-sm outline-none focus:ring-2 focus:ring-amber-400 dark:focus:ring-amber-500 disabled:opacity-50 disabled:bg-gray-100 dark:disabled:bg-slate-800 disabled:cursor-not-allowed transition-colors" <?php echo "$disabled $titleDisabled"; ?>>
                                <?php else: ?>
                                    <span class="text-[10px] text-gray-400 dark:text-gray-600 italic">Pendiente</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if(count($jugadoresDiarios) === 0): ?>
                <div class="p-12 text-center flex flex-col items-center"><span class="text-4xl mb-4">📜</span><p class="text-gray-500 dark:text-gray-400 font-medium">Aún no hay alumnos para el Día <?php echo $dia_activo; ?>.</p></div>
            <?php endif; ?>
        </div>
    </div>

    <!-- BOTÓN FLOTANTE PARA ELIMINAR REGISTROS -->
    <button id="btnEliminar" onclick="eliminarSeleccionados()" class="fixed bottom-8 left-1/2 transform -translate-x-1/2 z-50 bg-red-600 hover:bg-red-500 text-white font-bold py-3 px-8 rounded-full shadow-[0_10px_30px_rgba(220,38,38,0.4)] transition-all duration-300 hidden items-center gap-3 border border-red-500 hover:scale-105">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
        Eliminar <span id="btnEliminarCount" class="bg-white text-red-600 px-2 py-0.5 rounded-full text-sm">0</span>
    </button>

    <div id="modal-limites" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden bg-black/50 dark:bg-black/80 backdrop-blur-sm">
        <div id="limites-caja" class="bg-white dark:bg-slate-800 rounded-3xl p-6 md:p-8 max-w-md w-full shadow-2xl transform scale-95 opacity-0 transition-all duration-300 border border-transparent dark:border-slate-700">
            <div class="text-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Límites Globales</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Ajusta el stock máximo de kits en la tienda.</p>
            </div>
            
            <div class="space-y-3 max-h-[50vh] overflow-y-auto custom-scrollbar px-2 mb-6">
                <?php foreach($limites as $fac => $max): ?>
                    <div class="flex items-center justify-between bg-gray-50 dark:bg-slate-700/50 p-3 rounded-xl border border-gray-200 dark:border-slate-600 shadow-sm">
                        <div class="flex items-center gap-3">
                            <img src="<?php echo $logos[$fac]; ?>" class="w-8 h-8 object-contain">
                            <span class="font-bold text-gray-700 dark:text-gray-200"><?php echo $fac; ?></span>
                        </div>
                        <input type="number" id="modal_lim_<?php echo $fac; ?>" value="<?php echo $max; ?>" class="w-20 py-2 px-2 text-center border border-gray-300 dark:border-slate-500 bg-white dark:bg-slate-800 rounded-lg font-black text-purple-700 dark:text-purple-400 focus:ring-2 focus:ring-purple-500 outline-none transition-shadow">
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="flex flex-row gap-3">
                <button onclick="cerrarModalLimites()" class="w-1/2 bg-gray-200 dark:bg-slate-700 hover:bg-gray-300 dark:hover:bg-slate-600 text-gray-700 dark:text-gray-300 py-3 rounded-xl font-bold transition">Cancelar</button>
                <button id="btnGuardarModal" onclick="guardarLimitesDesdeModal()" class="w-1/2 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-xl font-bold transition shadow-md">Guardar</button>
            </div>
        </div>
    </div>

    <div id="modal-editar-nombre" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden bg-black/50 dark:bg-black/80 backdrop-blur-sm">
        <div id="editar-nombre-caja" class="bg-white dark:bg-slate-800 rounded-3xl p-6 md:p-8 max-w-sm w-full shadow-2xl transform scale-95 opacity-0 transition-all duration-300 border border-transparent dark:border-slate-700">
            <div class="text-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Editar Nombre</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Modifica el nombre del alumno en el archivo central.</p>
            </div>
            
            <input type="hidden" id="edit_jugador_id">
            
            <div class="space-y-4 mb-6 text-left">
                <div>
                    <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-1">Nombre</label>
                    <input type="text" id="edit_nombre" class="w-full py-2.5 px-4 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-700 dark:text-white rounded-xl outline-none focus:ring-2 focus:ring-purple-500 font-bold transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-1">Apellido</label>
                    <input type="text" id="edit_apellido" class="w-full py-2.5 px-4 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-700 dark:text-white rounded-xl outline-none focus:ring-2 focus:ring-purple-500 font-bold transition-colors">
                </div>
            </div>

            <div class="flex flex-row gap-3">
                <button onclick="cerrarModalEditarNombre()" class="w-1/2 bg-gray-200 dark:bg-slate-700 hover:bg-gray-300 dark:hover:bg-slate-600 text-gray-700 dark:text-gray-300 py-3 rounded-xl font-bold transition">Cancelar</button>
                <button id="btnGuardarNombre" onclick="guardarNombre()" class="w-1/2 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-xl font-bold transition shadow-md">Guardar</button>
            </div>
        </div>
    </div>

    <div id="modal-sold-out" class="fixed inset-0 z-[60] flex items-center justify-center p-4 hidden bg-black/60 dark:bg-black/80 backdrop-blur-sm">
        <div id="sold-out-caja" class="bg-white dark:bg-slate-800 rounded-3xl p-8 max-w-md w-full shadow-2xl text-center border-t-4 border-amber-500 transform scale-95 opacity-0 transition-all duration-300">
            <div class="text-amber-500 text-6xl mb-4 font-magical">📦</div>
            <h3 class="text-2xl font-bold mb-2 text-gray-800 dark:text-white tracking-tight">Kits Agotados</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6 text-sm leading-relaxed">Se han asignado todos los kits del inventario global. Las inscripciones han sido <strong>apagadas automáticamente</strong> para evitar más registros.</p>
            <button onclick="cerrarAlertaSoldOut()" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-xl transition shadow-md">Entendido</button>
        </div>
    </div>

    <div id="confirmacion-admin" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden bg-black/50 dark:bg-black/80 backdrop-blur-sm">
        <div id="confirmacion-caja" class="bg-white dark:bg-slate-800 rounded-3xl p-8 max-w-sm md:max-w-md w-full shadow-2xl text-center border-t-4 border-purple-500">
            <h3 id="confirmacion-titulo" class="text-2xl font-bold mb-2 text-gray-800 dark:text-white"></h3>
            <p id="confirmacion-mensaje" class="text-gray-500 dark:text-gray-400 mb-2 text-sm"></p>
            <div id="confirmacion-extra" class="hidden w-full"></div>
            <div class="flex flex-row gap-3 mt-6">
                <button onclick="cerrarConfirmacion()" class="w-1/2 bg-gray-200 dark:bg-slate-700 hover:bg-gray-300 dark:hover:bg-slate-600 text-gray-700 dark:text-gray-300 py-3 rounded-xl font-bold transition">Cancelar</button>
                <button onclick="ejecutarConfirmacion()" class="w-1/2 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-xl font-bold transition shadow-md">Confirmar</button>
            </div>
        </div>
    </div>

    <div id="alerta-admin" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden bg-black/50 dark:bg-black/80 backdrop-blur-sm">
        <div id="alerta-caja" class="bg-white dark:bg-slate-800 rounded-3xl p-8 max-w-sm w-full shadow-2xl text-center border-t-4 border-red-500">
            <div class="text-red-500 text-5xl mb-4">⚠️</div>
            <h3 id="alerta-titulo" class="text-2xl font-bold mb-2 text-gray-800 dark:text-white"></h3>
            <p id="alerta-mensaje" class="text-gray-500 dark:text-gray-400 mb-6 text-sm"></p>
            <button onclick="cerrarAlerta()" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-xl transition shadow-md">Entendido</button>
        </div>
    </div>
</body>
</html>