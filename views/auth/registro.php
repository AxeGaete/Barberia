<section class="auth-section">
    <div class="container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="odin-crest auth-crest">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <span class="script-title">Creá tu</span>
                <h1>CUENTA DE CLIENTE</h1>
                <p>Registrate en segundos para reservar turnos y consultar tus próximas visitas en Villa Devoto.</p>
            </div>

            <form action="<?= BASE_URL ?>auth/registrar" method="POST">
                <div class="form-group">
                    <label for="nombre"><i class="fa-regular fa-user"></i> Nombre y Apellido</label>
                    <input type="text" name="nombre" id="nombre" placeholder="Ej: Axel Gaete" required>
                </div>

                <div class="form-group">
                    <label for="email"><i class="fa-regular fa-envelope"></i> Correo Electrónico</label>
                    <input type="email" name="email" id="email" placeholder="tu@correo.com" required>
                </div>

                <div class="form-group">
                    <label for="telefono"><i class="fa-brands fa-whatsapp"></i> WhatsApp / Teléfono</label>
                    <input type="tel" name="telefono" id="telefono" placeholder="Ej: 11 2330-6346" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password"><i class="fa-solid fa-lock"></i> Contraseña</label>
                        <input type="password" name="password" id="password" placeholder="Mínimo 6 caracteres" required>
                    </div>

                    <div class="form-group">
                        <label for="password_confirm"><i class="fa-solid fa-lock"></i> Repetir Contraseña</label>
                        <input type="password" name="password_confirm" id="password_confirm" placeholder="Repetila acá" required>
                    </div>
                </div>

                <button type="submit" class="btn-gold btn-block">
                    <i class="fa-solid fa-check"></i> CREAR MI CUENTA
                </button>
            </form>

            <div class="auth-footer">
                <p>¿Ya tenés cuenta? <a href="<?= BASE_URL ?>auth/login">Iniciá sesión</a></p>
            </div>
        </div>
    </div>
</section>
