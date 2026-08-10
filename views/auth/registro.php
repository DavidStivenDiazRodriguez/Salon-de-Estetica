<!-- 
    GlamStudio - Vista de Registro
    Diseño de caja centrada para creación de cuentas de cliente.
-->

<div class="auth-container">
    <div class="auth-box auth-box-lg">
        <div class="auth-header text-center">
            <i class='bx bx-spa auth-logo-icon'></i>
            <h2>Únete a GlamStudio</h2>
            <p>Crea tu cuenta para empezar a agendar tus citas.</p>
        </div>

        <form action="<?= BASE_URL ?>/auth/registro" method="POST" class="auth-form">
            <?= AuthMiddleware::csrfField() ?>

            <div class="form-row">
                <!-- Nombre -->
                <div class="form-group col-half">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" 
                           value="<?= htmlspecialchars(Response::old('nombre')) ?>" 
                           placeholder="Tu nombre" required>
                    <?php if (isset($flashErrors['nombre'])): ?>
                        <span class="error-text"><?= htmlspecialchars($flashErrors['nombre']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Apellido -->
                <div class="form-group col-half">
                    <label for="apellido">Apellido</label>
                    <input type="text" id="apellido" name="apellido" class="form-control" 
                           value="<?= htmlspecialchars(Response::old('apellido')) ?>" 
                           placeholder="Tu apellido" required>
                    <?php if (isset($flashErrors['apellido'])): ?>
                        <span class="error-text"><?= htmlspecialchars($flashErrors['apellido']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <!-- Email -->
                <div class="form-group col-half">
                    <label for="email">Correo Electrónico</label>
                    <div class="input-icon">
                        <i class='bx bx-envelope'></i>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?= htmlspecialchars(Response::old('email')) ?>" 
                               placeholder="tu@correo.com" required>
                    </div>
                    <?php if (isset($flashErrors['email'])): ?>
                        <span class="error-text"><?= htmlspecialchars($flashErrors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Teléfono -->
                <div class="form-group col-half">
                    <label for="telefono">Teléfono</label>
                    <div class="input-icon">
                        <i class='bx bx-phone'></i>
                        <input type="tel" id="telefono" name="telefono" class="form-control" 
                               value="<?= htmlspecialchars(Response::old('telefono')) ?>" 
                               placeholder="Ej: 3001234567" required>
                    </div>
                    <?php if (isset($flashErrors['telefono'])): ?>
                        <span class="error-text"><?= htmlspecialchars($flashErrors['telefono']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <!-- Contraseña -->
                <div class="form-group col-half">
                    <label for="password">Contraseña</label>
                    <div class="input-icon">
                        <i class='bx bx-lock-alt'></i>
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="Mínimo 8 caracteres" required>
                    </div>
                    <?php if (isset($flashErrors['password'])): ?>
                        <span class="error-text"><?= htmlspecialchars($flashErrors['password']) ?></span>
                    <?php endif; ?>
                    <small class="form-text text-muted">Debe contener mayúscula, minúscula y número.</small>
                </div>

                <!-- Confirmar Contraseña -->
                <div class="form-group col-half">
                    <label for="password_confirm">Confirmar Contraseña</label>
                    <div class="input-icon">
                        <i class='bx bx-check-shield'></i>
                        <input type="password" id="password_confirm" name="password_confirm" class="form-control" 
                               placeholder="Repite tu contraseña" required>
                    </div>
                    <?php if (isset($flashErrors['password_confirm'])): ?>
                        <span class="error-text"><?= htmlspecialchars($flashErrors['password_confirm']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Botón Submit -->
            <button type="submit" class="btn btn-primary btn-block btn-lg mt-4">Crear Cuenta</button>
        </form>

        <div class="auth-footer text-center mt-4">
            <p>¿Ya tienes una cuenta? <a href="<?= BASE_URL ?>/auth/login">Inicia Sesión aquí</a></p>
            <p class="mt-2"><a href="<?= BASE_URL ?>" class="text-muted"><i class='bx bx-arrow-back'></i> Volver al inicio</a></p>
        </div>
    </div>
</div>
