<section class="auth-section">
    <div class="container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="<?= BASE_URL ?>public/img/logo-odin.png" alt="ODIN Barbershop" class="auth-logo-img">
                <span class="script-title">Acceso exclusivo</span>
                <h1>EQUIPO ODIN</h1>
                <p>Inicio de sesión únicamente para barberos y estilistas del salón. Si sos cliente, podés reservar tu turno directamente sin crear cuenta.</p>
            </div>

            <form action="<?= BASE_URL ?>ingresar" method="POST">
                <div class="form-group">
                    <label for="email"><i class="fa-regular fa-envelope"></i> Correo del Profesional</label>
                    <input type="email" name="email" id="email" placeholder="nombre@odin.com" required>
                </div>

                <div class="form-group">
                    <label for="password"><i class="fa-solid fa-lock"></i> Contraseña</label>
                    <input type="password" name="password" id="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-gold btn-block">
                    <i class="fa-solid fa-right-to-bracket"></i> INGRESAR A MI AGENDA
                </button>
            </form>

            <div class="auth-footer">
                <p>¿Sos cliente y querés sacar turno? <a href="<?= BASE_URL ?>reservar">Reservá directo acá</a></p>
            </div>

            <div class="demo-box">
                <strong><i class="fa-solid fa-shield-halved"></i> Cuentas de Trabajadores:</strong>
                <ul>
                    <li><code>axel@odin.com</code> — Axel (Corte & Barba)</li>
                    <li><code>jonathan@odin.com</code> — Jonathan (Corte & Barba)</li>
                    <li><code>agustina@odin.com</code> — Agustina (Color, Mechas & Permanente)</li>
                    <li>Contraseña para el equipo: <code>odin1234</code></li>
                </ul>
            </div>
        </div>
    </div>
</section>
