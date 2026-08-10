<!-- 
    GlamStudio - Formulario de Reserva (Cliente)
    Wizard de 3 pasos en una sola página (SPA-like) usando JS.
-->

<div class="dashboard-header mb-4">
    <h1 class="dashboard-title">Agendar Nueva Cita</h1>
    <p class="text-muted">Reserva tu momento de relajación y belleza.</p>
</div>

<div class="card p-0">
    <div class="wizard-container">
        <!-- Indicadores de Paso -->
        <div class="wizard-steps">
            <div class="wizard-step active" id="step-indicator-1">
                <div class="step-number">1</div>
                <div class="step-text">Servicio</div>
            </div>
            <div class="wizard-line"></div>
            <div class="wizard-step" id="step-indicator-2">
                <div class="step-number">2</div>
                <div class="step-text">Fecha y Hora</div>
            </div>
            <div class="wizard-line"></div>
            <div class="wizard-step" id="step-indicator-3">
                <div class="step-number">3</div>
                <div class="step-text">Confirmar</div>
            </div>
        </div>

        <form action="<?= BASE_URL ?>/reserva/store" method="POST" id="reservaForm" class="p-4">
            <?= AuthMiddleware::csrfField() ?>
            
            <!-- Campos ocultos para enviar -->
            <input type="hidden" name="id_servicio" id="form_id_servicio" value="">
            <input type="hidden" name="id_esteticista" id="form_id_esteticista" value="">
            <input type="hidden" name="fecha_reserva" id="form_fecha_reserva" value="">
            <input type="hidden" name="hora_inicio" id="form_hora_inicio" value="">

            <!-- PASO 1: SERVICIO -->
            <div class="wizard-panel active" id="step-panel-1">
                <h2 class="mb-3">Selecciona el Servicio</h2>
                
                <div class="services-selection-grid">
                    <?php 
                    $currentCat = '';
                    foreach ($servicios as $servicio): 
                        if ($currentCat !== $servicio['nombre_categoria']):
                            $currentCat = $servicio['nombre_categoria'];
                    ?>
                        <div class="category-header col-full">
                            <h3><?= htmlspecialchars($currentCat) ?></h3>
                        </div>
                    <?php endif; ?>
                    
                        <div class="service-selectable-card" 
                             data-id="<?= $servicio['id_servicio'] ?>"
                             data-nombre="<?= htmlspecialchars($servicio['nombre_servicio']) ?>"
                             data-precio="<?= $servicio['precio'] ?>"
                             data-duracion="<?= $servicio['duracion_minutos'] ?>"
                             onclick="selectService(this)">
                            <div class="d-flex justify-between align-center mb-2">
                                <h4><?= htmlspecialchars($servicio['nombre_servicio']) ?></h4>
                                <span class="badge badge-primary"><?= $servicio['duracion_minutos'] ?> min</span>
                            </div>
                            <p class="text-sm text-muted mb-3"><?= htmlspecialchars($servicio['descripcion'] ?? 'Sin descripción') ?></p>
                            <p class="price">$<?= number_format($servicio['precio'], 0, ',', '.') ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="wizard-actions mt-4 text-right">
                    <button type="button" class="btn btn-primary" onclick="nextStep(2)" id="btn-next-1" disabled>Siguiente Paso <i class='bx bx-right-arrow-alt'></i></button>
                </div>
            </div>

            <!-- PASO 2: FECHA, HORA Y ESTETICISTA -->
            <div class="wizard-panel" id="step-panel-2">
                <h2 class="mb-3">¿Cuándo quieres tu cita?</h2>
                
                <div class="form-row">
                    <!-- Esteticista -->
                    <div class="form-group col-half">
                        <label for="select_esteticista">Selecciona a tu profesional</label>
                        <select id="select_esteticista" class="form-control" onchange="checkAvailability()">
                            <option value="">-- Seleccione Profesional --</option>
                            <!-- Se llena por AJAX -->
                        </select>
                    </div>

                    <!-- Fecha -->
                    <div class="form-group col-half">
                        <label for="select_fecha">Fecha</label>
                        <input type="date" id="select_fecha" class="form-control" 
                               min="<?= date('Y-m-d') ?>" 
                               onchange="checkAvailability()">
                    </div>
                </div>

                <!-- Horas disponibles -->
                <div class="form-group mt-3">
                    <label>Horas Disponibles</label>
                    
                    <div id="loading-slots" class="text-center py-4 d-none">
                        <i class='bx bx-loader-alt bx-spin' style="font-size: 2rem; color: var(--color-primary);"></i>
                        <p class="mt-2">Buscando disponibilidad...</p>
                    </div>

                    <div id="no-slots-msg" class="alert alert-warning d-none">
                        <i class='bx bx-calendar-x'></i> No hay horas disponibles para esta fecha y profesional. Intenta con otro día.
                    </div>

                    <div class="time-slots-grid d-none" id="time-slots-container">
                        <!-- Botones de hora generados por JS -->
                    </div>
                </div>

                <div class="wizard-actions mt-4 d-flex justify-between">
                    <button type="button" class="btn btn-outline" onclick="prevStep(1)"><i class='bx bx-left-arrow-alt'></i> Volver</button>
                    <button type="button" class="btn btn-primary" onclick="nextStep(3)" id="btn-next-2" disabled>Siguiente Paso <i class='bx bx-right-arrow-alt'></i></button>
                </div>
            </div>

            <!-- PASO 3: CONFIRMAR -->
            <div class="wizard-panel" id="step-panel-3">
                <h2 class="mb-3">Confirma tu Reserva</h2>
                
                <div class="resume-card bg-light p-4 rounded mb-4">
                    <h3 class="mb-3 border-bottom pb-2">Resumen de la Cita</h3>
                    <ul class="resume-list">
                        <li>
                            <span class="label">Servicio:</span>
                            <span class="value font-weight-bold" id="resume_servicio"></span>
                        </li>
                        <li>
                            <span class="label">Profesional:</span>
                            <span class="value" id="resume_profesional"></span>
                        </li>
                        <li>
                            <span class="label">Fecha:</span>
                            <span class="value" id="resume_fecha"></span>
                        </li>
                        <li>
                            <span class="label">Hora:</span>
                            <span class="value font-weight-bold text-primary" id="resume_hora"></span>
                        </li>
                        <li class="mt-3 pt-3 border-top">
                            <span class="label">Total a Pagar en el Salón:</span>
                            <span class="value font-weight-bold" style="font-size: 1.25rem; color: var(--color-success);" id="resume_precio"></span>
                        </li>
                    </ul>
                </div>

                <div class="alert alert-info">
                    <i class='bx bx-info-circle'></i> Recuerda llegar 10 minutos antes de tu cita. Las cancelaciones deben hacerse con al menos 24 horas de anticipación.
                </div>

                <div class="wizard-actions mt-4 d-flex justify-between">
                    <button type="button" class="btn btn-outline" onclick="prevStep(2)"><i class='bx bx-left-arrow-alt'></i> Volver</button>
                    <button type="submit" class="btn btn-primary btn-lg"><i class='bx bx-check-circle'></i> Confirmar Reserva</button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    // Variables de estado
    let selectedService = null;
    let selectedEsteticista = null;
    let selectedDate = null;
    let selectedTime = null;

    // Funciones de navegación del Wizard
    function nextStep(step) {
        document.querySelectorAll('.wizard-panel').forEach(el => el.classList.remove('active'));
        document.getElementById('step-panel-' + step).classList.add('active');

        document.querySelectorAll('.wizard-step').forEach((el, index) => {
            if (index < step) {
                el.classList.add('active');
            } else {
                el.classList.remove('active');
            }
        });

        if (step === 2 && selectedService) {
            loadEsteticistas(selectedService.id);
        } else if (step === 3) {
            updateResume();
        }
    }

    function prevStep(step) {
        document.querySelectorAll('.wizard-panel').forEach(el => el.classList.remove('active'));
        document.getElementById('step-panel-' + step).classList.add('active');

        document.querySelectorAll('.wizard-step').forEach((el, index) => {
            if (index < step) {
                el.classList.add('active');
            } else {
                el.classList.remove('active');
            }
        });
    }

    // PASO 1: Selección de Servicio
    function selectService(element) {
        // Remover selección previa
        document.querySelectorAll('.service-selectable-card').forEach(el => el.classList.remove('selected'));
        
        // Agregar selección actual
        element.classList.add('selected');
        
        // Guardar datos
        selectedService = {
            id: element.dataset.id,
            nombre: element.dataset.nombre,
            precio: element.dataset.precio,
            duracion: element.dataset.duracion
        };

        document.getElementById('form_id_servicio').value = selectedService.id;
        document.getElementById('btn-next-1').disabled = false;
        
        // Reset paso 2
        selectedTime = null;
        document.getElementById('form_hora_inicio').value = '';
        document.getElementById('btn-next-2').disabled = true;
        document.getElementById('time-slots-container').classList.add('d-none');
    }

    // PASO 2: Cargar esteticistas por API
    async function loadEsteticistas(idServicio) {
        const select = document.getElementById('select_esteticista');
        select.innerHTML = '<option value="">Cargando profesionales...</option>';
        select.disabled = true;

        try {
            const response = await fetch(`${BASE_URL}/api/esteticistasPorServicio?id_servicio=${idServicio}`);
            const data = await response.json();

            if (data.success && data.data.empleados.length > 0) {
                select.innerHTML = '<option value="">-- Seleccione Profesional --</option>';
                data.data.empleados.forEach(emp => {
                    const option = document.createElement('option');
                    option.value = emp.id_usuario;
                    option.textContent = emp.nombre_empleado;
                    select.appendChild(option);
                });
                select.disabled = false;
            } else {
                select.innerHTML = '<option value="">No hay profesionales disponibles para este servicio</option>';
            }
        } catch (error) {
            console.error('Error cargando esteticistas:', error);
            select.innerHTML = '<option value="">Error al cargar profesionales</option>';
        }
    }

    // PASO 2: Buscar horas disponibles por API
    async function checkAvailability() {
        const idEsteticista = document.getElementById('select_esteticista').value;
        const fecha = document.getElementById('select_fecha').value;
        
        selectedTime = null;
        document.getElementById('form_hora_inicio').value = '';
        document.getElementById('btn-next-2').disabled = true;

        if (!idEsteticista || !fecha || !selectedService) {
            document.getElementById('time-slots-container').classList.add('d-none');
            return;
        }

        selectedEsteticista = {
            id: idEsteticista,
            nombre: document.getElementById('select_esteticista').options[document.getElementById('select_esteticista').selectedIndex].text
        };
        selectedDate = fecha;
        
        document.getElementById('form_id_esteticista').value = selectedEsteticista.id;
        document.getElementById('form_fecha_reserva').value = selectedDate;

        const loading = document.getElementById('loading-slots');
        const container = document.getElementById('time-slots-container');
        const noSlots = document.getElementById('no-slots-msg');

        loading.classList.remove('d-none');
        container.classList.add('d-none');
        noSlots.classList.add('d-none');

        try {
            const url = `${BASE_URL}/api/horasDisponibles?fecha=${fecha}&id_esteticista=${idEsteticista}&id_servicio=${selectedService.id}`;
            const response = await fetch(url);
            const data = await response.json();

            loading.classList.add('d-none');

            if (data.success && data.data.horas.length > 0) {
                container.innerHTML = '';
                data.data.horas.forEach(hora => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'btn-time-slot';
                    btn.textContent = formatTime(hora);
                    btn.dataset.time = hora;
                    btn.onclick = function() { selectTime(this); };
                    container.appendChild(btn);
                });
                container.classList.remove('d-none');
            } else {
                noSlots.classList.remove('d-none');
            }
        } catch (error) {
            console.error('Error consultando disponibilidad:', error);
            loading.classList.add('d-none');
            noSlots.textContent = 'Error al consultar disponibilidad. Intenta de nuevo.';
            noSlots.classList.remove('d-none');
        }
    }

    function selectTime(element) {
        document.querySelectorAll('.btn-time-slot').forEach(el => el.classList.remove('selected'));
        element.classList.add('selected');
        
        selectedTime = element.dataset.time;
        document.getElementById('form_hora_inicio').value = selectedTime;
        document.getElementById('btn-next-2').disabled = false;
    }

    function formatTime(timeString) {
        // Convierte HH:MM a formato 12 horas AM/PM
        const [hour, minute] = timeString.split(':');
        let h = parseInt(hour, 10);
        const ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12;
        h = h ? h : 12; // la hora '0' debe ser '12'
        return h + ':' + minute + ' ' + ampm;
    }

    function formatDate(dateString) {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        // Añadimos T00:00:00 para evitar desfasaje de zona horaria
        const date = new Date(dateString + 'T00:00:00');
        return date.toLocaleDateString('es-ES', options);
    }

    // PASO 3: Actualizar resumen
    function updateResume() {
        document.getElementById('resume_servicio').textContent = selectedService.nombre;
        document.getElementById('resume_profesional').textContent = selectedEsteticista.nombre;
        document.getElementById('resume_fecha').textContent = formatDate(selectedDate);
        document.getElementById('resume_hora').textContent = formatTime(selectedTime);
        
        const formatter = new Intl.NumberFormat('es-CO', {
            style: 'currency',
            currency: 'COP',
            minimumFractionDigits: 0
        });
        document.getElementById('resume_precio').textContent = formatter.format(selectedService.precio);
    }
</script>

<style>
    /* Estilos específicos para el Wizard (Se pueden mover al style.css después) */
    .wizard-container {
        display: flex;
        flex-direction: column;
    }
    .wizard-steps {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 2rem;
        background-color: var(--color-bg);
        border-bottom: 1px solid var(--color-border);
    }
    .wizard-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        opacity: 0.5;
        transition: all 0.3s ease;
    }
    .wizard-step.active {
        opacity: 1;
    }
    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--color-bg-dark);
        color: var(--color-text-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.2rem;
        transition: all 0.3s ease;
    }
    .wizard-step.active .step-number {
        background-color: var(--color-primary);
        color: white;
    }
    .step-text {
        font-weight: 500;
        font-size: 0.9rem;
    }
    .wizard-line {
        flex-grow: 1;
        height: 2px;
        background-color: var(--color-border);
        margin: 0 1rem;
        margin-bottom: 20px;
    }
    .wizard-panel {
        display: none;
        animation: fadeIn 0.4s ease-in-out;
    }
    .wizard-panel.active {
        display: block;
    }
    
    /* Grid de selección de servicios */
    .services-selection-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }
    .category-header {
        grid-column: 1 / -1;
        margin-top: 1rem;
        border-bottom: 2px solid var(--color-primary-light);
        padding-bottom: 0.5rem;
    }
    .category-header h3 {
        color: var(--color-primary);
        font-size: 1.25rem;
    }
    .service-selectable-card {
        border: 2px solid var(--color-border);
        border-radius: 8px;
        padding: 1.5rem;
        cursor: pointer;
        transition: all 0.2s ease;
        background-color: white;
    }
    .service-selectable-card:hover {
        border-color: var(--color-primary-light);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .service-selectable-card.selected {
        border-color: var(--color-primary);
        background-color: rgba(212, 175, 55, 0.05); /* Oro muy claro */
        box-shadow: 0 0 0 2px var(--color-primary-light);
    }
    
    /* Grid de selección de horas */
    .time-slots-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 10px;
        margin-top: 1rem;
    }
    .btn-time-slot {
        background-color: white;
        border: 1px solid var(--color-border);
        border-radius: 6px;
        padding: 0.75rem 0.5rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-time-slot:hover {
        border-color: var(--color-primary);
        color: var(--color-primary);
    }
    .btn-time-slot.selected {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: white;
    }
    
    /* Resumen */
    .resume-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .resume-list li {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
