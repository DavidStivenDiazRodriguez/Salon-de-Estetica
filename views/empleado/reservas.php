<!-- 
    GlamStudio - Historial de Citas (Empleado)
    Muestra todas las citas asignadas a este esteticista.
-->

<div class="dashboard-header mb-4">
    <div class="d-flex justify-between align-center">
        <div>
            <h1 class="dashboard-title">Todas mis Citas</h1>
            <p class="text-muted">Historial completo y próximas citas asignadas a ti.</p>
        </div>
        <a href="<?= BASE_URL ?>/admin/dashboard" class="btn btn-outline"><i class='bx bx-time'></i> Ver Hoy</a>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/reserva/index" method="GET" class="filter-form">
            <div class="form-row align-end">
                <div class="form-group col-4">
                    <label for="estado">Filtrar por Estado</label>
                    <select name="estado" id="estado" class="form-control">
                        <option value="">Todos los estados</option>
                        <option value="Confirmada" <?= ($filtroEstado ?? '') === 'Confirmada' ? 'selected' : '' ?>>Confirmadas</option>
                        <option value="En proceso" <?= ($filtroEstado ?? '') === 'En proceso' ? 'selected' : '' ?>>En proceso</option>
                        <option value="Finalizada" <?= ($filtroEstado ?? '') === 'Finalizada' ? 'selected' : '' ?>>Finalizadas</option>
                        <option value="No asistió" <?= ($filtroEstado ?? '') === 'No asistió' ? 'selected' : '' ?>>No asistió</option>
                    </select>
                </div>
                <div class="form-group col-4">
                    <label for="fecha">Filtrar por Fecha</label>
                    <input type="date" name="fecha" id="fecha" class="form-control" value="<?= htmlspecialchars($filtroFecha ?? '') ?>">
                </div>
                <div class="form-group col-4">
                    <button type="submit" class="btn btn-primary btn-block"><i class='bx bx-filter'></i> Filtrar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Reservas -->
<div class="card p-0">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Fecha y Hora</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Duración</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($reservas) && is_array($reservas) && count($reservas) > 0): ?>
                    <?php foreach ($reservas as $cita): ?>
                        <tr>
                            <td>
                                <strong><?= date('d/m/Y', strtotime($cita['fecha_reserva'])) ?></strong><br>
                                <span class="text-sm text-muted">
                                    <?= date('h:i A', strtotime($cita['hora_inicio'])) ?> - <?= date('h:i A', strtotime($cita['hora_fin'])) ?>
                                </span>
                            </td>
                            <td>
                                <?= htmlspecialchars($cita['nombre_cliente']) ?><br>
                                <span class="text-xs text-muted"><i class='bx bx-phone'></i> <?= htmlspecialchars($cita['telefono_cliente']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($cita['nombre_servicio']) ?></td>
                            <td><?= htmlspecialchars($cita['duracion_minutos']) ?> min</td>
                            <td>
                                <span class="badge badge-<?= strtolower(str_replace(' ', '-', $cita['estado_actual'])) ?>">
                                    <?= htmlspecialchars($cita['estado_actual']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class='bx bx-calendar-x text-muted' style="font-size: 3rem;"></i>
                            <p class="mt-2 text-muted">No se encontraron citas con los filtros aplicados.</p>
                            <a href="<?= BASE_URL ?>/reserva/index" class="btn btn-sm btn-outline mt-2">Limpiar filtros</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
