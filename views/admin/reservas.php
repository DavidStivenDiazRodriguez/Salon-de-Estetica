<!-- 
    GlamStudio - Gestión Global de Reservas (Admin)
    Muestra todas las reservas, permite filtrar y cambiar estados.
-->

<div class="dashboard-header mb-4">
    <div class="d-flex justify-between align-center">
        <div>
            <h1 class="dashboard-title">Todas las Reservas</h1>
            <p class="text-muted">Control total de la agenda del salón.</p>
        </div>
        <a href="<?= BASE_URL ?>/reserva/create" class="btn btn-primary"><i class='bx bx-plus-circle'></i> Agendar Manualmente</a>
    </div>
</div>

<!-- Filtros Globales -->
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
                        <option value="Cancelada" <?= ($filtroEstado ?? '') === 'Cancelada' ? 'selected' : '' ?>>Canceladas</option>
                        <option value="No asistió" <?= ($filtroEstado ?? '') === 'No asistió' ? 'selected' : '' ?>>No asistió</option>
                    </select>
                </div>
                <div class="form-group col-4">
                    <label for="fecha">Filtrar por Fecha</label>
                    <input type="date" name="fecha" id="fecha" class="form-control" value="<?= htmlspecialchars($filtroFecha ?? '') ?>">
                </div>
                <div class="form-group col-4">
                    <button type="submit" class="btn btn-primary btn-block"><i class='bx bx-filter-alt'></i> Aplicar Filtros</button>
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
                    <th>ID</th>
                    <th>Fecha y Hora</th>
                    <th>Cliente</th>
                    <th>Esteticista</th>
                    <th>Servicio</th>
                    <th>Monto</th>
                    <th>Estado Actual</th>
                    <th>Acción Rápida</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($reservas) && is_array($reservas) && count($reservas) > 0): ?>
                    <?php foreach ($reservas as $cita): ?>
                        <tr>
                            <td>#<?= $cita['id_reserva'] ?></td>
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
                            <td><?= htmlspecialchars($cita['nombre_esteticista']) ?></td>
                            <td><?= htmlspecialchars($cita['nombre_servicio']) ?></td>
                            <td>$<?= number_format($cita['monto_total'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge badge-<?= strtolower(str_replace(' ', '-', $cita['estado_actual'])) ?>">
                                    <?= htmlspecialchars($cita['estado_actual']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!in_array($cita['estado_actual'], ['Finalizada', 'Cancelada', 'No asistió'])): ?>
                                    <form action="<?= BASE_URL ?>/reserva/updateStatus" method="POST" class="d-inline">
                                        <?= AuthMiddleware::csrfField() ?>
                                        <input type="hidden" name="id_reserva" value="<?= $cita['id_reserva'] ?>">
                                        
                                        <div class="d-flex gap-2">
                                            <select name="estado" class="form-control form-control-sm text-sm" style="width: auto;" required>
                                                <option value="" disabled selected>Cambiar...</option>
                                                <?php if ($cita['estado_actual'] === 'Confirmada'): ?>
                                                    <option value="En proceso">Marcar: En proceso</option>
                                                    <option value="No asistió">Marcar: No asistió</option>
                                                    <option value="Cancelada">Marcar: Cancelada</option>
                                                <?php elseif ($cita['estado_actual'] === 'En proceso'): ?>
                                                    <option value="Finalizada">Marcar: Finalizada</option>
                                                <?php endif; ?>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-outline"><i class='bx bx-check'></i></button>
                                        </div>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted text-xs"><i class='bx bx-lock-alt'></i> Cerrada</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class='bx bx-calendar-x text-muted' style="font-size: 3rem;"></i>
                            <p class="mt-2">No se encontraron reservas con los criterios actuales.</p>
                            <a href="<?= BASE_URL ?>/reserva/index" class="btn btn-sm btn-outline mt-2">Limpiar filtros</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
