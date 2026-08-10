<!-- 
    GlamStudio - Configuración de Calendario
    Gestiona los horarios semanales del salón y las excepciones/bloqueos de fechas.
-->

<div class="dashboard-header mb-4">
    <div>
        <h1 class="dashboard-title">Configuración de Calendario</h1>
        <p class="text-muted">Ajusta los horarios de atención y administra días festivos o bloqueos.</p>
    </div>
</div>

<div class="form-row">
    <!-- Columna Izquierda: Horarios Semanales -->
    <div class="col-half">
        <div class="card p-0 h-100">
            <div class="card-header border-bottom">
                <h2><i class='bx bx-time-five'></i> Horario Semanal</h2>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/horario/updateHorarios" method="POST">
                    <?= AuthMiddleware::csrfField() ?>
                    
                    <div class="table-responsive">
                        <table class="table text-sm">
                            <thead>
                                <tr>
                                    <th>Día</th>
                                    <th>Estado</th>
                                    <th>Apertura</th>
                                    <th>Cierre</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(isset($horarios)): foreach($horarios as $hor): ?>
                                    <tr>
                                        <td class="font-weight-bold">
                                            <?= htmlspecialchars($hor['dia_semana']) ?>
                                        </td>
                                        <td>
                                            <label class="toggle-switch">
                                                <input type="checkbox" name="horarios[<?= $hor['id_horario'] ?>][estado]" value="Activo" <?= $hor['estado'] === 'Activo' ? 'checked' : '' ?>>
                                                <span class="slider"></span>
                                            </label>
                                        </td>
                                        <td>
                                            <input type="time" name="horarios[<?= $hor['id_horario'] ?>][hora_apertura]" class="form-control form-control-sm" value="<?= date('H:i', strtotime($hor['hora_apertura'])) ?>">
                                        </td>
                                        <td>
                                            <input type="time" name="horarios[<?= $hor['id_horario'] ?>][hora_cierre]" class="form-control form-control-sm" value="<?= date('H:i', strtotime($hor['hora_cierre'])) ?>">
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 text-right pr-3">
                        <button type="submit" class="btn btn-primary"><i class='bx bx-save'></i> Guardar Horarios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Columna Derecha: Excepciones / Bloqueos -->
    <div class="col-half">
        <div class="card p-0 h-100">
            <div class="card-header border-bottom d-flex justify-between align-center">
                <h2><i class='bx bx-calendar-x'></i> Bloqueos / Festivos</h2>
                <button type="button" class="btn btn-sm btn-primary-outline" onclick="openModal('modalBloqueoAdd')">
                    <i class='bx bx-plus'></i> Nuevo
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table text-sm">
                        <thead>
                            <tr>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Motivo</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(isset($bloqueos) && count($bloqueos) > 0): ?>
                                <?php foreach($bloqueos as $b): ?>
                                    <tr>
                                        <td><?= date('d/m/Y H:i', strtotime($b['fecha_inicio'])) ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($b['fecha_fin'])) ?></td>
                                        <td><?= htmlspecialchars($b['motivo'] ?? 'Sin motivo') ?></td>
                                        <td>
                                            <form action="<?= BASE_URL ?>/horario/deleteBloqueo" method="POST" onsubmit="return confirm('¿Desea eliminar este bloqueo? Las horas volverán a estar disponibles.');">
                                                <?= AuthMiddleware::csrfField() ?>
                                                <input type="hidden" name="id_bloqueo" value="<?= $b['id_bloqueo'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger-outline" title="Eliminar"><i class='bx bx-trash'></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">No hay bloqueos activos configurados.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL: Crear Bloqueo -->
<!-- ============================================== -->
<div id="modalBloqueoAdd" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Nuevo Bloqueo de Agenda</h2>
            <span class="close" onclick="closeModal('modalBloqueoAdd')">&times;</span>
        </div>
        <form action="<?= BASE_URL ?>/horario/storeBloqueo" method="POST">
            <div class="modal-body">
                <?= AuthMiddleware::csrfField() ?>
                
                <div class="alert alert-info">
                    Las reservas no estarán disponibles durante el rango seleccionado. Ideal para días festivos o mantenimientos.
                </div>

                <div class="form-row">
                    <div class="form-group col-half">
                        <label for="fecha_inicio">Desde</label>
                        <input type="datetime-local" name="fecha_inicio" class="form-control" required min="<?= date('Y-m-d\TH:i') ?>">
                    </div>
                    <div class="form-group col-half">
                        <label for="fecha_fin">Hasta</label>
                        <input type="datetime-local" name="fecha_fin" class="form-control" required min="<?= date('Y-m-d\TH:i') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="motivo">Motivo (Opcional)</label>
                    <input type="text" name="motivo" class="form-control" placeholder="Ej: Festivo Nacional" maxlength="255">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalBloqueoAdd')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Crear Bloqueo</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Estilos para el toggle switch */
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
    }
    .toggle-switch input { 
        opacity: 0;
        width: 0;
        height: 0;
    }
    .toggle-switch .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: var(--color-border);
        transition: .4s;
        border-radius: 24px;
    }
    .toggle-switch .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    .toggle-switch input:checked + .slider {
        background-color: var(--color-success);
    }
    .toggle-switch input:focus + .slider {
        box-shadow: 0 0 1px var(--color-success);
    }
    .toggle-switch input:checked + .slider:before {
        transform: translateX(20px);
    }
</style>
