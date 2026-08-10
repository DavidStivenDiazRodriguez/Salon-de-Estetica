<!-- 
    GlamStudio - Historial de Reservas (Cliente)
    Muestra todas las reservas del cliente con opción a filtrar.
-->

<div class="dashboard-header mb-4">
    <div class="d-flex justify-between align-center">
        <div>
            <h1 class="dashboard-title">Mis Citas</h1>
            <p class="text-muted">Revisa tu historial y próximas visitas.</p>
        </div>
        <a href="<?= BASE_URL ?>/reserva/create" class="btn btn-primary"><i class='bx bx-plus'></i> Nueva Cita</a>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/reserva/index" method="GET" class="filter-form">
            <div class="form-row align-end">
                <div class="form-group col-4">
                    <label for="estado">Estado</label>
                    <select name="estado" id="estado" class="form-control">
                        <option value="">Todos</option>
                        <option value="Confirmada" <?= ($filtroEstado ?? '') === 'Confirmada' ? 'selected' : '' ?>>Confirmadas</option>
                        <option value="En proceso" <?= ($filtroEstado ?? '') === 'En proceso' ? 'selected' : '' ?>>En proceso</option>
                        <option value="Finalizada" <?= ($filtroEstado ?? '') === 'Finalizada' ? 'selected' : '' ?>>Finalizadas</option>
                        <option value="Cancelada" <?= ($filtroEstado ?? '') === 'Cancelada' ? 'selected' : '' ?>>Canceladas</option>
                        <option value="No asistió" <?= ($filtroEstado ?? '') === 'No asistió' ? 'selected' : '' ?>>No asistió</option>
                    </select>
                </div>
                <div class="form-group col-4">
                    <label for="fecha">Fecha exacta</label>
                    <input type="date" name="fecha" id="fecha" class="form-control" value="<?= htmlspecialchars($filtroFecha ?? '') ?>">
                </div>
                <div class="form-group col-4">
                    <button type="submit" class="btn btn-primary btn-block">Filtrar</button>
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
                    <th>Servicio</th>
                    <th>Esteticista</th>
                    <th>Duración</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($reservas) && is_array($reservas) && count($reservas) > 0): ?>
                    <?php foreach ($reservas as $cita): ?>
                        <tr>
                            <td>
                                <strong><?= date('d/m/Y', strtotime($cita['fecha_reserva'])) ?></strong><br>
                                <span class="text-sm text-muted"><?= date('h:i A', strtotime($cita['hora_inicio'])) ?></span>
                            </td>
                            <td><?= htmlspecialchars($cita['nombre_servicio']) ?></td>
                            <td><?= htmlspecialchars($cita['nombre_esteticista']) ?></td>
                            <td><?= htmlspecialchars($cita['duracion_minutos']) ?> min</td>
                            <td>$<?= number_format($cita['precio_servicio'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge badge-<?= strtolower(str_replace(' ', '-', $cita['estado_actual'])) ?>">
                                    <?= htmlspecialchars($cita['estado_actual']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($cita['estado_actual'] === 'Confirmada' || $cita['estado_actual'] === 'Pendiente'): ?>
                                    <form action="<?= BASE_URL ?>/reserva/updateStatus" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas cancelar esta cita?');">
                                        <?= AuthMiddleware::csrfField() ?>
                                        <input type="hidden" name="id_reserva" value="<?= $cita['id_reserva'] ?>">
                                        <input type="hidden" name="estado" value="Cancelada">
                                        <button type="submit" class="btn btn-sm btn-danger-outline" title="Cancelar Cita">
                                            <i class='bx bx-x'></i> Cancelar
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted text-sm">Sin acciones</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class='bx bx-calendar-x text-muted' style="font-size: 3rem;"></i>
                            <p class="mt-2">No se encontraron reservas con los filtros aplicados.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
