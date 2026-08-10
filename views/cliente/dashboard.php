<!-- 
    GlamStudio - Dashboard del Cliente
    Muestra un resumen de las próximas citas, accesos rápidos
    y un historial básico.
-->

<div class="dashboard-header">
    <h1 class="dashboard-title">Hola, <?= htmlspecialchars($currentUser->nombre) ?> 👋</h1>
    <p class="text-muted">Bienvenido a tu espacio personal en GlamStudio.</p>
</div>

<!-- Tarjetas de Métricas / Accesos Rápidos -->
<div class="metrics-grid mb-4">
    <div class="metric-card">
        <div class="metric-icon bg-primary-light">
            <i class='bx bx-calendar-star text-primary'></i>
        </div>
        <div class="metric-info">
            <h3>Agendar Cita</h3>
            <p>Reserva un nuevo servicio</p>
            <a href="<?= BASE_URL ?>/reserva/create" class="btn btn-sm btn-primary mt-2">Agendar Ahora</a>
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-icon bg-secondary-light">
            <i class='bx bx-calendar-event text-secondary'></i>
        </div>
        <div class="metric-info">
            <h3>Tus Citas</h3>
            <p>Gestiona tus reservas actuales</p>
            <a href="<?= BASE_URL ?>/reserva/index" class="btn btn-sm btn-outline mt-2">Ver Todas</a>
        </div>
    </div>
</div>

<!-- Próximas Citas -->
<div class="card mb-4">
    <div class="card-header d-flex justify-between align-center">
        <h2><i class='bx bx-time'></i> Tus Próximas Citas</h2>
        <a href="<?= BASE_URL ?>/reserva/index" class="text-primary text-sm">Ver historial completo</a>
    </div>
    <div class="card-body">
        <?php 
        $hayProximas = false;
        // Solo mostraremos las que son futuras o de hoy, y que no estén canceladas
        if (isset($reservas) && is_array($reservas)): 
        ?>
            <div class="appointments-list">
                <?php foreach ($reservas as $cita): 
                    $fechaCita = strtotime($cita['fecha_reserva'] . ' ' . $cita['hora_inicio']);
                    if ($fechaCita >= time() && !in_array($cita['estado_actual'], ['Cancelada', 'No asistió', 'Finalizada'])):
                        $hayProximas = true;
                ?>
                    <div class="appointment-card">
                        <div class="appointment-date">
                            <span class="day"><?= date('d', strtotime($cita['fecha_reserva'])) ?></span>
                            <span class="month"><?= date('M', strtotime($cita['fecha_reserva'])) ?></span>
                        </div>
                        <div class="appointment-details">
                            <h4><?= htmlspecialchars($cita['nombre_servicio']) ?></h4>
                            <p><i class='bx bx-time-five'></i> <?= date('h:i A', strtotime($cita['hora_inicio'])) ?> - <?= htmlspecialchars($cita['duracion_minutos']) ?> min</p>
                            <p><i class='bx bx-user'></i> Esteticista: <?= htmlspecialchars($cita['nombre_esteticista']) ?></p>
                        </div>
                        <div class="appointment-status">
                            <span class="badge badge-<?= strtolower(str_replace(' ', '-', $cita['estado_actual'])) ?>">
                                <?= htmlspecialchars($cita['estado_actual']) ?>
                            </span>
                        </div>
                        <div class="appointment-actions">
                            <?php if ($cita['estado_actual'] === 'Confirmada' || $cita['estado_actual'] === 'Pendiente'): ?>
                                <form action="<?= BASE_URL ?>/reserva/updateStatus" method="POST" onsubmit="return confirm('¿Estás segura de que deseas cancelar esta cita?');">
                                    <?= AuthMiddleware::csrfField() ?>
                                    <input type="hidden" name="id_reserva" value="<?= $cita['id_reserva'] ?>">
                                    <input type="hidden" name="estado" value="Cancelada">
                                    <button type="submit" class="btn btn-sm btn-danger-outline" title="Cancelar Cita">
                                        <i class='bx bx-x'></i> Cancelar
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php 
                    endif;
                endforeach; 
                ?>
            </div>
        <?php endif; ?>

        <?php if (!$hayProximas): ?>
            <div class="empty-state text-center py-4">
                <i class='bx bx-calendar-x' style='font-size: 4rem; color: var(--color-text-light);'></i>
                <h3 class="mt-2">No tienes citas próximas</h3>
                <p class="text-muted mb-3">¿Qué esperas para consentirte?</p>
                <a href="<?= BASE_URL ?>/reserva/create" class="btn btn-primary">Agendar mi primera cita</a>
            </div>
        <?php endif; ?>
    </div>
</div>
