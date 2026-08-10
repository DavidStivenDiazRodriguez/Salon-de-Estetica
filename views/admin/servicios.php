<!-- 
    GlamStudio - Gestión de Servicios
    CRUD de servicios, precios, duración y categorías.
-->

<div class="dashboard-header mb-4">
    <div class="d-flex justify-between align-center">
        <div>
            <h1 class="dashboard-title">Catálogo de Servicios</h1>
            <p class="text-muted">Gestiona los servicios, precios, duración e imágenes.</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="openModal('modalServiceAdd')">
            <i class='bx bx-plus-circle'></i> Nuevo Servicio
        </button>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/servicio/index" method="GET" class="filter-form d-flex gap-3 align-end">
            <div class="form-group flex-grow">
                <label for="estado">Filtrar por Estado</label>
                <select name="estado" id="estado" class="form-control" onchange="this.form.submit()">
                    <option value="">Todos los estados</option>
                    <option value="Activo" <?= ($filtroEstado ?? '') === 'Activo' ? 'selected' : '' ?>>Activos</option>
                    <option value="Inactivo" <?= ($filtroEstado ?? '') === 'Inactivo' ? 'selected' : '' ?>>Inactivos</option>
                </select>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Servicios -->
<div class="card p-0">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Servicio</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Duración</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($servicios) && is_array($servicios) && count($servicios) > 0): ?>
                    <?php foreach ($servicios as $srv): ?>
                        <tr>
                            <td>#<?= $srv['id_servicio'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($srv['nombre_servicio']) ?></strong><br>
                                <?php if (!empty($srv['imagen_url'])): ?>
                                    <span class="text-xs text-primary"><i class='bx bx-image'></i> Con imagen</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($srv['nombre_categoria']) ?></td>
                            <td>$<?= number_format($srv['precio'], 0, ',', '.') ?></td>
                            <td><?= $srv['duracion_minutos'] ?> min</td>
                            <td>
                                <?php if ($srv['estado'] === 'Activo'): ?>
                                    <span class="badge badge-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-sm btn-outline" title="Editar" 
                                            onclick='editService(<?= json_encode($srv) ?>)'>
                                        <i class='bx bx-edit-alt'></i>
                                    </button>
                                    
                                    <form action="<?= BASE_URL ?>/servicio/delete" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas cambiar el estado de este servicio?');">
                                        <?= AuthMiddleware::csrfField() ?>
                                        <input type="hidden" name="id_servicio" value="<?= $srv['id_servicio'] ?>">
                                        <button type="submit" class="btn btn-sm <?= $srv['estado'] === 'Activo' ? 'btn-danger-outline' : 'btn-success-outline' ?>" title="<?= $srv['estado'] === 'Activo' ? 'Desactivar' : 'Reactivar (A través de edición)' ?>">
                                            <i class='bx <?= $srv['estado'] === 'Activo' ? 'bx-trash' : 'bx-check' ?>'></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No se encontraron servicios.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ============================================== -->
<!-- MODALES -->
<!-- ============================================== -->

<!-- Modal: Crear Servicio -->
<div id="modalServiceAdd" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Nuevo Servicio</h2>
            <span class="close" onclick="closeModal('modalServiceAdd')">&times;</span>
        </div>
        <form action="<?= BASE_URL ?>/servicio/store" method="POST" enctype="multipart/form-data">
            <div class="modal-body">
                <?= AuthMiddleware::csrfField() ?>
                
                <div class="form-group">
                    <label for="nombre_servicio">Nombre del Servicio</label>
                    <input type="text" name="nombre_servicio" class="form-control" required maxlength="100">
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción (Opcional)</label>
                    <textarea name="descripcion" class="form-control" rows="3"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-full">
                        <label for="id_categoria">Categoría</label>
                        <select name="id_categoria" class="form-control" required>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre_categoria']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-half">
                        <label for="precio">Precio ($ COP)</label>
                        <input type="number" name="precio" class="form-control" required min="0" step="100">
                    </div>
                    <div class="form-group col-half">
                        <label for="duracion_minutos">Duración (Minutos)</label>
                        <input type="number" name="duracion_minutos" class="form-control" required min="15" step="15" value="60">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-half">
                        <label for="imagen">Imagen (Opcional, Máx 2MB)</label>
                        <input type="file" name="imagen" class="form-control" accept="image/jpeg, image/png, image/webp">
                    </div>
                    <div class="form-group col-half">
                        <label for="estado">Estado</label>
                        <select name="estado" class="form-control">
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalServiceAdd')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Servicio</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Editar Servicio -->
<div id="modalServiceEdit" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Editar Servicio</h2>
            <span class="close" onclick="closeModal('modalServiceEdit')">&times;</span>
        </div>
        <form action="<?= BASE_URL ?>/servicio/update" method="POST" id="formServiceEdit" enctype="multipart/form-data">
            <div class="modal-body">
                <?= AuthMiddleware::csrfField() ?>
                <input type="hidden" name="id_servicio" id="edit_id_servicio">
                
                <div class="form-group">
                    <label for="edit_nombre_servicio">Nombre del Servicio</label>
                    <input type="text" name="nombre_servicio" id="edit_nombre_servicio" class="form-control" required maxlength="100">
                </div>

                <div class="form-group">
                    <label for="edit_descripcion">Descripción</label>
                    <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="3"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-full">
                        <label for="edit_id_categoria">Categoría</label>
                        <select name="id_categoria" id="edit_id_categoria" class="form-control" required>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre_categoria']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-half">
                        <label for="edit_precio">Precio ($ COP)</label>
                        <input type="number" name="precio" id="edit_precio" class="form-control" required min="0" step="100">
                    </div>
                    <div class="form-group col-half">
                        <label for="edit_duracion">Duración (Minutos)</label>
                        <input type="number" name="duracion_minutos" id="edit_duracion" class="form-control" required min="15" step="15">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-half">
                        <label for="edit_imagen">Actualizar Imagen (Opcional)</label>
                        <input type="file" name="imagen" class="form-control" accept="image/jpeg, image/png, image/webp">
                        <small class="text-muted">Sube una nueva si deseas reemplazar la actual.</small>
                    </div>
                    <div class="form-group col-half">
                        <label for="edit_estado">Estado</label>
                        <select name="estado" id="edit_estado" class="form-control">
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalServiceEdit')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editService(srv) {
        document.getElementById('edit_id_servicio').value = srv.id_servicio;
        document.getElementById('edit_nombre_servicio').value = srv.nombre_servicio;
        document.getElementById('edit_descripcion').value = srv.descripcion || '';
        document.getElementById('edit_id_categoria').value = srv.id_categoria;
        document.getElementById('edit_precio').value = srv.precio;
        document.getElementById('edit_duracion').value = srv.duracion_minutos;
        document.getElementById('edit_estado').value = srv.estado;
        
        openModal('modalServiceEdit');
    }
</script>
