<!-- 
    GlamStudio - Dashboard Empleado (Esteticista)
    Muestra el resumen de la agenda de hoy para el empleado autenticado.
-->

<div class="dashboard-header mb-4">
    <h1 class="dashboard-title">Mi Agenda de Hoy</h1>
    <p class="text-muted">Hola, <?= htmlspecialchars($currentUser->nombre) ?>. Este es tu resumen para hoy, <?= date('d/m/Y') ?>.</p>
</div>

<!-- KPIs Rápidos -->
<div class="metrics-grid mb-4" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
    <div class="metric-card">
        <div class="metric-icon bg-primary-light">
            <i class='bx bx-time text-primary'></i>
        </div>
        <div class="metric-info">
            <h3><?= $pendientes ?></h3>
            <p>Citas Pendientes</p>
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-icon bg-success-light" style="background-color: rgba(40, 167, 69, 0.1);">
            <i class='bx bx-check-circle' style="color: #28a745;"></i>
        </div>
        <div class="metric-info">
            <h3><?= $finalizadas ?></h3>
            <p>Completadas Hoy</p>
        </div>
    </div>
</div>

<!-- Lista de citas del día -->
<div class="card p-0">
    <div class="card-header border-bottom">
        <h2><i class='bx bx-calendar-event'></i> Tus Citas de Hoy</h2>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Hora</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Duración</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($misCitasHoy) && is_array($misCitasHoy) && count($misCitasHoy) > 0): ?>
                    <?php foreach ($misCitasHoy as $cita): ?>
                        <tr>
                            <td>
                                <strong><?= date('h:i A', strtotime($cita['hora_inicio'])) ?></strong><br>
                                <span class="text-xs text-muted">a <?= date('h:i A', strtotime($cita['hora_fin'])) ?></span>
                            </td>
                            <td>
                                <?= htmlspecialchars($cita['nombre_cliente']) ?><br>
                                <span class="text-xs text-muted"><i class='bx bx-phone'></i> <?= htmlspecialchars($cita['telefono_cliente']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($cita['nombre_servicio']) ?></td>
                            <td><?= $cita['duracion_minutos'] ?> min</td>
                            <td>
                                <span class="badge badge-<?= strtolower(str_replace(' ', '-', $cita['estado_actual'])) ?>">
                                    <?= htmlspecialchars($cita['estado_actual']) ?>
                                </span>
                            </td>
                            <td>
                                <!-- El empleado solo puede cambiar a En proceso, Finalizada o No asistió -->
                                <?php if (!in_array($cita['estado_actual'], ['Finalizada', 'Cancelada', 'No asistió'])): ?>
                                    <form action="<?= BASE_URL ?>/reserva/updateStatus" method="POST" class="d-inline">
                                        <?= AuthMiddleware::csrfField() ?>
                                        <input type="hidden" name="id_reserva" value="<?= $cita['id_reserva'] ?>">
                                        
                                        <div class="d-flex gap-2">
                                            <select name="estado" class="form-control form-control-sm text-sm" style="width: auto;" required>
                                                <option value="" disabled selected>Cambiar...</option>
                                                <?php if ($cita['estado_actual'] === 'Confirmada'): ?>
                                                    <option value="En proceso">Comenzar (En proceso)</option>
                                                    <option value="No asistió">Cliente no asistió</option>
                                                <?php elseif ($cita['estado_actual'] === 'En proceso'): ?>
                                                    <option value="Finalizada">Marcar Completada</option>
                                                <?php endif; ?>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-outline"><i class='bx bx-check'></i></button>
                                        </div>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted text-xs">Cerrada</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class='bx bx-coffee text-muted' style="font-size: 3rem;"></i>
                            <p class="mt-2 text-muted">No tienes citas agendadas para el día de hoy. ¡Aprovecha para descansar!</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
