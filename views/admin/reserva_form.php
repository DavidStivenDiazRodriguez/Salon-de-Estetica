<!-- 
    GlamStudio - Formulario de Reserva Manual (Admin / Empleado)
    Permite agendar citas para cualquier cliente.
-->

<div class="dashboard-header mb-4">
    <div class="d-flex justify-between align-center">
        <div>
            <h1 class="dashboard-title">Agendar Cita Manual</h1>
            <p class="text-muted">Crea una reserva en nombre de un cliente.</p>
        </div>
        <a href="<?= BASE_URL ?>/reserva/index" class="btn btn-outline"><i class='bx bx-arrow-back'></i> Volver a Reservas</a>
    </div>
</div>

<div class="card p-4">
    <form action="<?= BASE_URL ?>/reserva/store" method="POST" id="adminReservaForm">
        <?= AuthMiddleware::csrfField() ?>
        
        <!-- Campo Oculto de Hora -->
        <input type="hidden" name="hora_inicio" id="form_hora_inicio" value="">

        <div class="form-row border-bottom pb-4 mb-4">
            <!-- Selección de Cliente -->
            <div class="form-group col-full">
                <label for="id_cliente">Seleccionar Cliente</label>
                <select name="id_cliente" id="id_cliente" class="form-control" required>
                    <option value="">-- Buscar Cliente --</option>
                    <?php if(isset($clientes)): foreach($clientes as $cli): ?>
                        <option value="<?= $cli['id_usuario'] ?>">
                            <?= htmlspecialchars($cli['nombre'] . ' ' . $cli['apellido'] . ' (' . $cli['email'] . ')') ?>
                        </option>
                    <?php endforeach; endif; ?>
                </select>
                <small class="text-muted">Si el cliente es nuevo, debe ser registrado primero en la sección de Usuarios.</small>
            </div>
        </div>

        <div class="form-row">
            <!-- Selección de Servicio -->
            <div class="form-group col-half">
                <label for="id_servicio">Servicio</label>
                <select name="id_servicio" id="id_servicio" class="form-control" required onchange="loadEsteticistas()">
                    <option value="">-- Seleccione Servicio --</option>
                    <?php 
                    $currentCat = '';
                    if(isset($servicios)): foreach($servicios as $srv): 
                        if ($currentCat !== $srv['nombre_categoria']):
                            if ($currentCat !== '') echo '</optgroup>';
                            $currentCat = $srv['nombre_categoria'];
                            echo '<optgroup label="' . htmlspecialchars($currentCat) . '">';
                        endif;
                    ?>
                        <option value="<?= $srv['id_servicio'] ?>" data-duracion="<?= $srv['duracion_minutos'] ?>">
                            <?= htmlspecialchars($srv['nombre_servicio']) ?> ($<?= number_format($srv['precio'], 0, ',', '.') ?>)
                        </option>
                    <?php endforeach; echo '</optgroup>'; endif; ?>
                </select>
            </div>

            <!-- Selección de Profesional -->
            <div class="form-group col-half">
                <label for="id_esteticista">Profesional Asignado</label>
                <select name="id_esteticista" id="id_esteticista" class="form-control" required onchange="checkAvailability()" disabled>
                    <option value="">-- Seleccione Primero un Servicio --</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <!-- Selección de Fecha -->
            <div class="form-group col-half">
                <label for="fecha_reserva">Fecha de la Cita</label>
                <input type="date" name="fecha_reserva" id="fecha_reserva" class="form-control" required onchange="checkAvailability()" min="<?= date('Y-m-d') ?>">
            </div>
        </div>

        <!-- Selección de Hora (Dinámica vía AJAX) -->
        <div class="form-group mt-3 border p-3 bg-light rounded" id="availability-section" style="display:none;">
            <label class="font-weight-bold">Seleccionar Hora Disponible</label>
            
            <div id="loading-slots" class="text-center py-2 d-none">
                <i class='bx bx-loader-alt bx-spin' style="color: var(--color-primary);"></i> Buscando huecos...
            </div>

            <div id="no-slots-msg" class="alert alert-warning text-sm d-none mt-2">
                No hay horas disponibles. Intente otra fecha o profesional.
            </div>

            <div class="d-flex flex-wrap gap-2 mt-2" id="time-slots-container">
                <!-- Botones inyectados por JS -->
            </div>
        </div>

        <div class="mt-4 text-right">
            <button type="submit" class="btn btn-primary btn-lg" id="btn-submit" disabled>
                <i class='bx bx-save'></i> Confirmar Reserva
            </button>
        </div>
    </form>
</div>

<script>
    const BASE_URL_API = '<?= BASE_URL ?>/api';
    let selectedHora = null;

    async function loadEsteticistas() {
        const idServicio = document.getElementById('id_servicio').value;
        const selectEst = document.getElementById('id_esteticista');
        
        // Reset 
        selectEst.innerHTML = '<option value="">Cargando...</option>';
        selectEst.disabled = true;
        resetAvailability();

        if (!idServicio) {
            selectEst.innerHTML = '<option value="">-- Seleccione Primero un Servicio --</option>';
            return;
        }

        try {
            const response = await fetch(`${BASE_URL_API}/esteticistasPorServicio?id_servicio=${idServicio}`);
            const data = await response.json();

            if (data.success && data.data.empleados.length > 0) {
                selectEst.innerHTML = '<option value="">-- Seleccione Profesional --</option>';
                data.data.empleados.forEach(emp => {
                    const opt = document.createElement('option');
                    opt.value = emp.id_usuario;
                    opt.textContent = emp.nombre_empleado;
                    selectEst.appendChild(opt);
                });
                selectEst.disabled = false;
            } else {
                selectEst.innerHTML = '<option value="">Sin profesionales para este servicio</option>';
            }
        } catch (e) {
            selectEst.innerHTML = '<option value="">Error de conexión</option>';
        }
    }

    async function checkAvailability() {
        const idServicio = document.getElementById('id_servicio').value;
        const idEsteticista = document.getElementById('id_esteticista').value;
        const fecha = document.getElementById('fecha_reserva').value;

        resetAvailability();

        if (!idServicio || !idEsteticista || !fecha) return;

        const section = document.getElementById('availability-section');
        const loading = document.getElementById('loading-slots');
        const container = document.getElementById('time-slots-container');
        const noSlots = document.getElementById('no-slots-msg');

        section.style.display = 'block';
        loading.classList.remove('d-none');

        try {
            const url = `${BASE_URL_API}/horasDisponibles?fecha=${fecha}&id_esteticista=${idEsteticista}&id_servicio=${idServicio}`;
            const response = await fetch(url);
            const data = await response.json();

            loading.classList.add('d-none');

            if (data.success && data.data.horas.length > 0) {
                container.innerHTML = '';
                data.data.horas.forEach(hora => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'btn btn-sm btn-outline';
                    // Convert HH:MM to 12h
                    const [h, m] = hora.split(':');
                    const numH = parseInt(h);
                    const ampm = numH >= 12 ? 'PM' : 'AM';
                    const displayH = numH % 12 || 12;
                    
                    btn.textContent = `${displayH}:${m} ${ampm}`;
                    btn.dataset.time = hora;
                    btn.onclick = function() { selectTime(this); };
                    container.appendChild(btn);
                });
            } else {
                noSlots.classList.remove('d-none');
            }
        } catch (e) {
            loading.classList.add('d-none');
            noSlots.textContent = "Error al conectar con el servidor.";
            noSlots.classList.remove('d-none');
        }
    }

    function selectTime(btn) {
        // Remover clase primaria de todos
        document.querySelectorAll('#time-slots-container .btn').forEach(b => {
            b.classList.remove('btn-primary');
            b.classList.add('btn-outline');
        });
        
        // Asignar clase al seleccionado
        btn.classList.remove('btn-outline');
        btn.classList.add('btn-primary');

        selectedHora = btn.dataset.time;
        document.getElementById('form_hora_inicio').value = selectedHora;
        document.getElementById('btn-submit').disabled = false;
    }

    function resetAvailability() {
        document.getElementById('availability-section').style.display = 'none';
        document.getElementById('time-slots-container').innerHTML = '';
        document.getElementById('no-slots-msg').classList.add('d-none');
        document.getElementById('form_hora_inicio').value = '';
        document.getElementById('btn-submit').disabled = true;
        selectedHora = null;
    }
</script>
