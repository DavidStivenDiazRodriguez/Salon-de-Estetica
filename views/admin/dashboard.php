<!-- 
    GlamStudio - Dashboard Admin
    Muestra KPIs principales y las citas del día.
-->

<div class="dashboard-header mb-4">
    <div class="d-flex justify-between align-center">
        <div>
            <h1 class="dashboard-title">Panel de Control</h1>
            <p class="text-muted">Resumen general de tu negocio para hoy, <?= date('d/m/Y') ?>.</p>
        </div>
        <a href="<?= BASE_URL ?>/reserva/create" class="btn btn-primary"><i class='bx bx-plus'></i> Nueva Cita Manual</a>
    </div>
</div>

<!-- KPIs (Key Performance Indicators) -->
<div class="metrics-grid mb-4">
    <!-- Citas de hoy -->
    <div class="metric-card">
        <div class="metric-icon bg-primary-light">
            <i class='bx bx-calendar-check text-primary'></i>
        </div>
        <div class="metric-info">
            <h3><?= $citasHoy ?></h3>
            <p>Citas de Hoy</p>
        </div>
    </div>

    <!-- Ingresos del mes -->
    <div class="metric-card">
        <div class="metric-icon bg-success-light" style="background-color: rgba(40, 167, 69, 0.1);">
            <i class='bx bx-dollar-circle' style="color: #28a745;"></i>
        </div>
        <div class="metric-info">
            <h3>$<?= number_format($ingresosMes, 0, ',', '.') ?></h3>
            <p>Ingresos del Mes</p>
        </div>
    </div>

    <!-- Total de Clientes -->
    <div class="metric-card">
        <div class="metric-icon bg-secondary-light">
            <i class='bx bx-group text-secondary'></i>
        </div>
        <div class="metric-info">
            <h3><?= $totalClientes ?></h3>
            <p>Clientes Activos</p>
        </div>
    </div>
</div>

<!-- Citas del Día -->
<div class="card p-0">
    <div class="card-header border-bottom">
        <h2><i class='bx bx-list-ul'></i> Citas Agendadas para Hoy</h2>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Hora</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Esteticista</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($reservasHoy) && count($reservasHoy) > 0): ?>
                    <?php foreach ($reservasHoy as $cita): ?>
                        <tr>
                            <td>
                                <strong><?= date('h:i A', strtotime($cita['hora_inicio'])) ?></strong>
                            </td>
                            <td>
                                <?= htmlspecialchars($cita['nombre_cliente']) ?><br>
                                <span class="text-xs text-muted"><?= htmlspecialchars($cita['telefono_cliente']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($cita['nombre_servicio']) ?></td>
                            <td><?= htmlspecialchars($cita['nombre_esteticista']) ?></td>
                            <td>
                                <span class="badge badge-<?= strtolower(str_replace(' ', '-', $cita['estado_actual'])) ?>">
                                    <?= htmlspecialchars($cita['estado_actual']) ?>
                                </span>
                            </td>
                            <td>
                                <form action="<?= BASE_URL ?>/reserva/updateStatus" method="POST" class="d-inline">
                                    <?= AuthMiddleware::csrfField() ?>
                                    <input type="hidden" name="id_reserva" value="<?= $cita['id_reserva'] ?>">
                                    
                                    <select name="estado" class="form-control d-inline-block text-sm" style="width: auto; padding: 0.25rem;" onchange="this.form.submit()">
                                        <option value="" disabled selected>Cambiar estado...</option>
                                        <option value="Confirmada">Confirmada</option>
                                        <option value="En proceso">En proceso</option>
                                        <option value="Finalizada">Finalizada</option>
                                        <option value="Cancelada">Cancelada</option>
                                        <option value="No asistió">No asistió</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class='bx bx-calendar-star text-muted' style="font-size: 3rem;"></i>
                            <p class="mt-2">No hay citas agendadas para el día de hoy.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
