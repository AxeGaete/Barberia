    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <div class="footer-logo-wrap">
                    <img src="<?= BASE_URL ?>public/img/logo-odin.png" alt="ODIN Barbershop" class="footer-logo-img">
                </div>
                <p>Barbería y estilismo unisex en Villa Devoto. Cortes, fades, barba, coloración global, mechas y permanentes.</p>
                <a href="https://www.instagram.com/odinbarbershopok_/" target="_blank" class="footer-ig-btn">
                    <i class="fa-brands fa-instagram"></i> @odinbarbershopok_
                </a>
            </div>

            <div class="footer-info">
                <h4>Horarios de Atención</h4>
                <ul>
                    <li><i class="fa-regular fa-clock"></i> Martes a Sábados: 10:00 a 19:00 hs</li>
                    <li><i class="fa-solid fa-ban"></i> Domingos y Lunes: Cerrado</li>
                    <li><i class="fa-solid fa-circle-info"></i> Cancelaciones con 24 hs de anticipación</li>
                </ul>
            </div>

            <div class="footer-info">
                <h4>Ubicación & Turnos</h4>
                <ul>
                    <li><i class="fa-solid fa-location-dot"></i> Av. Lope de Vega 3406, Villa Devoto (CABA)</li>
                    <li>
                        <a href="https://wa.me/5491123306346" target="_blank" class="footer-wa-link">
                            <i class="fa-brands fa-whatsapp"></i> Turnos al 11 2330-6346
                        </a>
                    </li>
                    <li><i class="fa-brands fa-instagram"></i> @odinbarbershopok_</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> ODIN BARBERSHOP — Av. Lope de Vega 3406, Villa Devoto</p>
        </div>
    </footer>

    <a href="https://wa.me/5491123306346" target="_blank" class="floating-wa" title="Consultar por WhatsApp 11 2330-6346">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <script>const BASE_URL = "<?= BASE_URL ?>";</script>
    <script src="<?= BASE_URL ?>public/js/app.js"></script>
</body>
</html>
