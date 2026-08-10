<!-- 
    GlamStudio - Reportes y Métricas
    Muestra estadísticas de ingresos, citas y servicios populares.
-->

<div class="dashboard-header mb-4">
    <h1 class="dashboard-title">Reportes y Métricas</h1>
    <p class="text-muted">Analiza el rendimiento del salón en un período específico.</p>
</div>

<!-- Filtro de Rango de Fechas -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/reporte/index" method="GET" class="filter-form d-flex gap-3 align-end">
            <div class="form-group flex-grow">
                <label for="fecha_desde">Desde</label>
                <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" value="<?= htmlspecialchars($fechaDesde) ?>" required>
            </div>
            <div class="form-group flex-grow">
                <label for="fecha_hasta">Hasta</label>
                <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" value="<?= htmlspecialchars($fechaHasta) ?>" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Generar Reporte</button>
            </div>
        </form>
    </div>
</div>

<div class="form-row">
    <!-- Columna de Métricas Rápidas -->
    <div class="col-half">
        <div class="metrics-grid" style="grid-template-columns: 1fr; margin-bottom: 0;">
            <!-- Ingresos Totales -->
            <div class="metric-card">
                <div class="metric-icon bg-success-light" style="background-color: rgba(40, 167, 69, 0.1);">
                    <i class='bx bx-line-chart' style="color: #28a745;"></i>
                </div>
                <div class="metric-info">
                    <h3>$<?= number_format($ingresos, 0, ',', '.') ?></h3>
                    <p>Ingresos Totales (Completados)</p>
                </div>
            </div>

            <!-- Resumen de Citas -->
            <div class="card mt-3">
                <h3 class="mb-3">Resumen de Citas</h3>
                <ul class="list-group">
                    <li class="d-flex justify-between py-2 border-bottom">
                        <span><i class='bx bx-check-circle text-success'></i> Completadas (Cobradas)</span>
                        <strong><?= $reservasCompletadas ?></strong>
                    </li>
                    <li class="d-flex justify-between py-2 border-bottom">
                        <span><i class='bx bx-x-circle text-danger'></i> Canceladas</span>
                        <strong><?= $reservasCanceladas ?></strong>
                    </li>
                    <li class="d-flex justify-between py-2">
                        <span><i class='bx bx-user-x text-warning'></i> No asistió</span>
                        <strong><?= $reservasNoAsistio ?></strong>
                    </li>
                </ul>
                
                <?php
                    $totalGestionadas = $reservasCompletadas + $reservasCanceladas + $reservasNoAsistio;
                    $tasaEfectividad = $totalGestionadas > 0 ? round(($reservasCompletadas / $totalGestionadas) * 100) : 0;
                ?>
                <div class="mt-4">
                    <div class="d-flex justify-between mb-1">
                        <span class="text-sm">Efectividad de Reservas</span>
                        <span class="text-sm font-weight-bold"><?= $tasaEfectividad ?>%</span>
                    </div>
                    <div class="progress-bar-container">
                        <div class="progress-bar bg-success" style="width: <?= $tasaEfectividad ?>%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Columna de Servicios Populares -->
    <div class="col-half">
        <div class="card h-100">
            <h3 class="mb-3"><i class='bx bx-star text-primary'></i> Top 5 Servicios Populares</h3>
            <p class="text-sm text-muted mb-4">Basado en citas completadas en el rango de fechas seleccionado.</p>
            
            <?php if(isset($serviciosPopulares) && count($serviciosPopulares) > 0): ?>
                <div class="popular-services-list">
                    <?php 
                    $maxCitas = $serviciosPopulares[0]['total_citas']; 
                    foreach($serviciosPopulares as $index => $srv): 
                        $porcentaje = ($srv['total_citas'] / $maxCitas) * 100;
                    ?>
                        <div class="mb-4">
                            <div class="d-flex justify-between mb-1">
                                <strong><?= ($index + 1) ?>. <?= htmlspecialchars($srv['nombre_servicio']) ?></strong>
                                <span><?= $srv['total_citas'] ?> citas</span>
                            </div>
                            <div class="progress-bar-container" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: <?= $porcentaje ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class='bx bx-bar-chart-alt-2 text-muted' style="font-size: 3rem;"></i>
                    <p class="mt-2 text-muted">No hay datos suficientes en este rango de fechas.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .list-group {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .progress-bar-container {
        width: 100%;
        background-color: var(--color-border);
        border-radius: 4px;
        height: 10px;
        overflow: hidden;
    }
    .progress-bar {
        height: 100%;
        border-radius: 4px;
    }
    .bg-success { background-color: var(--color-success); }
    .bg-primary { background-color: var(--color-primary); }
    .text-success { color: var(--color-success); }
    .text-danger { color: var(--color-danger); }
    .text-warning { color: #f39c12; }
</style>
