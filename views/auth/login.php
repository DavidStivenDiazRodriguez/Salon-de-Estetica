<!-- 
    GlamStudio - Vista de Login
    Diseño de caja centrada, minimalista y elegante.
-->

<div class="auth-container">
    <div class="auth-box">
        <div class="auth-header text-center">
            <i class='bx bx-spa auth-logo-icon'></i>
            <h2>Bienvenido de Nuevo</h2>
            <p>Ingresa a tu cuenta para gestionar tus citas.</p>
        </div>

        <form action="<?= BASE_URL ?>/auth/login" method="POST" class="auth-form">
            <?= AuthMiddleware::csrfField() ?>

            <!-- Campo Email -->
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <div class="input-icon">
                    <i class='bx bx-envelope'></i>
                    <input type="email" id="email" name="email" class="form-control" 
                           value="<?= htmlspecialchars(Response::old('email')) ?>" 
                           placeholder="tu@correo.com" required autofocus>
                </div>
                <?php if (isset($flashErrors['email'])): ?>
                    <span class="error-text"><?= htmlspecialchars($flashErrors['email']) ?></span>
                <?php endif; ?>
            </div>

            <!-- Campo Contraseña -->
            <div class="form-group">
                <label for="password">Contraseña</label>
                <div class="input-icon">
                    <i class='bx bx-lock-alt'></i>
                    <input type="password" id="password" name="password" class="form-control" 
                           placeholder="••••••••" required>
                    <!-- Opcional: botón para ver contraseña -->
                    <button type="button" class="btn-toggle-pass" id="togglePass">
                        <i class='bx bx-show'></i>
                    </button>
                </div>
                <?php if (isset($flashErrors['password'])): ?>
                    <span class="error-text"><?= htmlspecialchars($flashErrors['password']) ?></span>
                <?php endif; ?>
            </div>

            <!-- Botón Submit -->
            <button type="submit" class="btn btn-primary btn-block btn-lg mt-4">Iniciar Sesión</button>
        </form>

        <div class="auth-footer text-center mt-4">
            <p>¿No tienes una cuenta? <a href="<?= BASE_URL ?>/auth/registro">Regístrate aquí</a></p>
            <p class="mt-2"><a href="<?= BASE_URL ?>" class="text-muted"><i class='bx bx-arrow-back'></i> Volver al inicio</a></p>
        </div>
    </div>
</div>

<script>
    // Script simple para mostrar/ocultar contraseña
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('togglePass');
        const passInput = document.getElementById('password');

        if(toggleBtn && passInput) {
            toggleBtn.addEventListener('click', function() {
                const type = passInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passInput.setAttribute('type', type);
                
                const icon = this.querySelector('i');
                if (type === 'text') {
                    icon.classList.remove('bx-show');
                    icon.classList.add('bx-hide');
                } else {
                    icon.classList.remove('bx-hide');
                    icon.classList.add('bx-show');
                }
            });
        }
    });
</script>
