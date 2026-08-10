<!-- 
    GlamStudio - Auditoría del Sistema
    Visor del registro de acciones de los usuarios en la aplicación.
-->

<div class="dashboard-header mb-4">
    <h1 class="dashboard-title">Registro de Auditoría</h1>
    <p class="text-muted">Rastreo de seguridad y acciones críticas del sistema.</p>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/reporte/auditoria" method="GET" class="filter-form">
            <div class="form-row align-end">
                <div class="form-group col-3">
                    <label for="accion">Acción</label>
                    <select name="accion" id="accion" class="form-control">
                        <option value="">Todas las acciones</option>
                        <?php if(isset($acciones)): foreach($acciones as $acc): ?>
                            <option value="<?= htmlspecialchars($acc) ?>" <?= (isset($filtros['accion']) && $filtros['accion'] === $acc) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($acc) ?>
                            </option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                
                <div class="form-group col-3">
                    <label for="tabla">Módulo/Tabla</label>
                    <select name="tabla" id="tabla" class="form-control">
                        <option value="">Todos los módulos</option>
                        <?php if(isset($tablas)): foreach($tablas as $tbl): ?>
                            <option value="<?= htmlspecialchars($tbl) ?>" <?= (isset($filtros['tabla']) && $filtros['tabla'] === $tbl) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($tbl) ?>
                            </option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>

                <div class="form-group col-2">
                    <label for="fecha_desde">Desde</label>
                    <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" value="<?= htmlspecialchars($filtros['fecha_desde'] ?? '') ?>">
                </div>

                <div class="form-group col-2">
                    <label for="fecha_hasta">Hasta</label>
                    <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" value="<?= htmlspecialchars($filtros['fecha_hasta'] ?? '') ?>">
                </div>

                <div class="form-group col-2">
                    <button type="submit" class="btn btn-primary btn-block"><i class='bx bx-filter'></i> Filtrar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Logs -->
<div class="card p-0">
    <div class="table-responsive">
        <table class="table text-sm">
            <thead>
                <tr>
                    <th>Fecha y Hora</th>
                    <th>Usuario</th>
                    <th>Acción</th>
                    <th>Módulo Afectado</th>
                    <th>ID Registro</th>
                    <th>Detalles</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($logs) && is_array($logs) && count($logs) > 0): ?>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td class="text-nowrap"><?= date('d/m/Y H:i:s', strtotime($log['fecha_hora'])) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($log['nombre_usuario']) ?></strong><br>
                                <span class="text-xs text-muted"><?= htmlspecialchars($log['rol_usuario']) ?></span>
                            </td>
                            <td>
                                <?php 
                                    $badgeColor = 'secondary';
                                    if(strpos($log['accion'], 'CREAR') !== false || strpos($log['accion'], 'REGISTRO') !== false) $badgeColor = 'success';
                                    if(strpos($log['accion'], 'ACTUALIZAR') !== false || strpos($log['accion'], 'ASIGNAR') !== false) $badgeColor = 'primary';
                                    if(strpos($log['accion'], 'ELIMINAR') !== false) $badgeColor = 'danger';
                                    if(strpos($log['accion'], 'LOGIN') !== false) $badgeColor = 'info';
                                ?>
                                <span class="badge badge-<?= $badgeColor ?> text-xs"><?= htmlspecialchars($log['accion']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($log['tabla_afectada']) ?></td>
                            <td><?= $log['id_registro_afectado'] ? '#' . $log['id_registro_afectado'] : '-' ?></td>
                            <td>
                                <?php if (!empty($log['detalles'])): ?>
                                    <button type="button" class="btn btn-xs btn-outline" onclick="showLogDetails(<?= htmlspecialchars(json_encode($log['detalles'])) ?>)">
                                        <i class='bx bx-code-alt'></i> Ver
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted text-xs">Sin detalles</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class='bx bx-history text-muted' style="font-size: 3rem;"></i>
                            <p class="mt-2 text-muted">No se encontraron registros de auditoría.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Paginación Simple -->
<?php if(isset($totalPaginas) && $totalPaginas > 1): ?>
    <div class="pagination-container mt-4 text-center">
        <?php for($i = 1; $i <= $totalPaginas; $i++): 
            // Construir URL con filtros actuales
            $query = $_GET;
            $query['page'] = $i;
            $urlParams = http_build_query($query);
        ?>
            <a href="?<?= $urlParams ?>" class="btn btn-sm <?= $i == $paginaActual ? 'btn-primary' : 'btn-outline' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<!-- Modal para ver detalles JSON -->
<div id="modalLogDetails" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h2>Detalles de la Acción</h2>
            <span class="close" onclick="closeModal('modalLogDetails')">&times;</span>
        </div>
        <div class="modal-body">
            <pre id="logDetailsContent" class="bg-dark text-light p-3 rounded" style="overflow-x: auto; font-size: 0.85rem;"></pre>
        </div>
    </div>
</div>

<script>
    function showLogDetails(detailsStr) {
        try {
            // Intenta parsear si es JSON
            const obj = JSON.parse(detailsStr);
            document.getElementById('logDetailsContent').textContent = JSON.stringify(obj, null, 2);
        } catch (e) {
            // Si no es JSON válido o es string plano
            document.getElementById('logDetailsContent').textContent = detailsStr;
        }
        openModal('modalLogDetails');
    }
</script>
