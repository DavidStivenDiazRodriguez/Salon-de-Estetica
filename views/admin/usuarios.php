<!-- 
    GlamStudio - Gestión de Usuarios y Staff
    CRUD de usuarios y asignación de servicios a empleados.
-->

<div class="dashboard-header mb-4">
    <div class="d-flex justify-between align-center">
        <div>
            <h1 class="dashboard-title">Gestión de Usuarios</h1>
            <p class="text-muted">Administra clientes, esteticistas y otros administradores.</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="openModal('modalUserAdd')">
            <i class='bx bx-user-plus'></i> Nuevo Usuario
        </button>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/usuario/index" method="GET" class="filter-form d-flex gap-3 align-end">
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

<!-- Tabla de Usuarios -->
<div class="card p-0">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre y Apellido</th>
                    <th>Email y Teléfono</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($usuarios) && is_array($usuarios) && count($usuarios) > 0): ?>
                    <?php foreach ($usuarios as $usr): ?>
                        <tr>
                            <td>#<?= $usr['id_usuario'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($usr['nombre'] . ' ' . $usr['apellido']) ?></strong>
                            </td>
                            <td>
                                <?= htmlspecialchars($usr['email']) ?><br>
                                <span class="text-xs text-muted"><i class='bx bx-phone'></i> <?= htmlspecialchars($usr['telefono'] ?? 'N/A') ?></span>
                            </td>
                            <td>
                                <span class="badge badge-<?= strtolower($usr['nombre_rol']) ?>">
                                    <?= htmlspecialchars($usr['nombre_rol']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($usr['estado'] === 'Activo'): ?>
                                    <span class="badge badge-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-sm text-muted">
                                <?= date('d/m/Y', strtotime($usr['fecha_registro'])) ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <!-- Editar Usuario -->
                                    <button class="btn btn-sm btn-outline" title="Editar Usuario" 
                                            onclick='editUser(<?= json_encode($usr) ?>)'>
                                        <i class='bx bx-edit-alt'></i>
                                    </button>
                                    
                                    <!-- Asignar Servicios (Solo si es Empleado) -->
                                    <?php if ($usr['nombre_rol'] === 'Empleado'): ?>
                                        <button class="btn btn-sm btn-primary-outline" title="Asignar Servicios" 
                                                onclick='openAssignServices(<?= $usr['id_usuario'] ?>, "<?= htmlspecialchars($usr['nombre']) ?>")'>
                                            <i class='bx bx-list-check'></i>
                                        </button>
                                    <?php endif; ?>

                                    <!-- Eliminar / Desactivar (Excepto a sí mismo) -->
                                    <?php if ($usr['id_usuario'] != $currentUser->id_usuario): ?>
                                        <form action="<?= BASE_URL ?>/usuario/delete" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas cambiar el estado de este usuario?');">
                                            <?= AuthMiddleware::csrfField() ?>
                                            <input type="hidden" name="id_usuario" value="<?= $usr['id_usuario'] ?>">
                                            <button type="submit" class="btn btn-sm <?= $usr['estado'] === 'Activo' ? 'btn-danger-outline' : 'btn-success-outline' ?>" title="<?= $usr['estado'] === 'Activo' ? 'Desactivar' : 'Reactivar (A través de edición)' ?>">
                                                <i class='bx <?= $usr['estado'] === 'Activo' ? 'bx-trash' : 'bx-check' ?>'></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No se encontraron usuarios.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ============================================== -->
<!-- MODALES -->
<!-- ============================================== -->

<!-- Modal: Crear Usuario -->
<div id="modalUserAdd" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Nuevo Usuario</h2>
            <span class="close" onclick="closeModal('modalUserAdd')">&times;</span>
        </div>
        <form action="<?= BASE_URL ?>/usuario/store" method="POST">
            <div class="modal-body">
                <?= AuthMiddleware::csrfField() ?>
                
                <div class="form-row">
                    <div class="form-group col-half">
                        <label for="nombre">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="form-group col-half">
                        <label for="apellido">Apellido</label>
                        <input type="text" name="apellido" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-half">
                        <label for="email">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group col-half">
                        <label for="telefono">Teléfono</label>
                        <input type="text" name="telefono" class="form-control">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-half">
                        <label for="id_rol">Rol</label>
                        <select name="id_rol" class="form-control" required>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= $r['id_rol'] ?>"><?= htmlspecialchars($r['nombre_rol']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-half">
                        <label for="estado">Estado Inicial</label>
                        <select name="estado" class="form-control">
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                    <small class="text-muted">Mínimo 8 caracteres, 1 mayúscula, 1 minúscula y 1 número.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalUserAdd')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Crear Usuario</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Editar Usuario -->
<div id="modalUserEdit" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Editar Usuario</h2>
            <span class="close" onclick="closeModal('modalUserEdit')">&times;</span>
        </div>
        <form action="<?= BASE_URL ?>/usuario/update" method="POST" id="formUserEdit">
            <div class="modal-body">
                <?= AuthMiddleware::csrfField() ?>
                <input type="hidden" name="id_usuario" id="edit_id_usuario">
                
                <div class="form-row">
                    <div class="form-group col-half">
                        <label for="edit_nombre">Nombre</label>
                        <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                    </div>
                    <div class="form-group col-half">
                        <label for="edit_apellido">Apellido</label>
                        <input type="text" name="apellido" id="edit_apellido" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-half">
                        <label for="edit_email">Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control" required>
                    </div>
                    <div class="form-group col-half">
                        <label for="edit_telefono">Teléfono</label>
                        <input type="text" name="telefono" id="edit_telefono" class="form-control">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-half">
                        <label for="edit_id_rol">Rol</label>
                        <select name="id_rol" id="edit_id_rol" class="form-control" required>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= $r['id_rol'] ?>"><?= htmlspecialchars($r['nombre_rol']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-half">
                        <label for="edit_estado">Estado</label>
                        <select name="estado" id="edit_estado" class="form-control">
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>

                <div class="form-group border-top mt-3 pt-3">
                    <label for="edit_password">Nueva Contraseña (Dejar en blanco para no cambiar)</label>
                    <input type="password" name="password" id="edit_password" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalUserEdit')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Asignar Servicios a Empleado -->
<!-- Nota: Para simplificar, asumimos que los servicios están disponibles en una variable global o los cargamos por AJAX. 
     Para mantenerlo en línea con el modelo MVC estricto, la vista debería recibir todos los servicios activos del controlador.
     Ya que no están pasados en el controlador actual, lo ideal sería que el botón cargue los servicios vía AJAX,
     o los mandemos desde el UsuarioController::index. Vamos a simular un placeholder, la lógica real requerirá
     modificar UsuarioController para pasar $servicios. 
-->
<div id="modalAssignServices" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Asignar Servicios: <span id="assign_emp_name"></span></h2>
            <span class="close" onclick="closeModal('modalAssignServices')">&times;</span>
        </div>
        <form action="<?= BASE_URL ?>/usuario/asignarServicios" method="POST">
            <div class="modal-body">
                <?= AuthMiddleware::csrfField() ?>
                <input type="hidden" name="id_empleado" id="assign_id_empleado">
                
                <div class="alert alert-info mb-3">
                    <i class='bx bx-info-circle'></i> Selecciona los servicios que este esteticista está capacitado para realizar.
                </div>

                <div class="form-group">
                    <p class="text-muted text-sm">
                        <em>(Esta función requiere que el controlador envíe la lista de servicios o se carguen vía API).</em><br>
                        Por favor, ingrese los IDs de los servicios separados por coma para asignar manualmente:
                    </p>
                    <input type="text" name="servicios[]" class="form-control" placeholder="Ej: 1, 2, 5">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAssignServices')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Asignaciones</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editUser(user) {
        document.getElementById('edit_id_usuario').value = user.id_usuario;
        document.getElementById('edit_nombre').value = user.nombre;
        document.getElementById('edit_apellido').value = user.apellido;
        document.getElementById('edit_email').value = user.email;
        document.getElementById('edit_telefono').value = user.telefono || '';
        document.getElementById('edit_id_rol').value = user.id_rol;
        document.getElementById('edit_estado').value = user.estado;
        document.getElementById('edit_password').value = '';
        
        openModal('modalUserEdit');
    }

    function openAssignServices(id, nombre) {
        document.getElementById('assign_id_empleado').value = id;
        document.getElementById('assign_emp_name').textContent = nombre;
        openModal('modalAssignServices');
    }
</script>
