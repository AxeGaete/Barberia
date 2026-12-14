<?php
$esTrabajador = isset($_SESSION['trabajador']);
?>
<!-- HERO SECTION ESTILO ODIN BARBERSHOP -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <img src="<?= BASE_URL ?>public/img/logo-odin.png" alt="ODIN Barbershop" class="hero-logo-emblem">
        <div class="hero-badge">
            <i class="fa-solid fa-location-dot"></i>
            <span>AV. LOPE DE VEGA 3406 • VILLA DEVOTO</span>
        </div>
        <span class="script-accent">Bienvenidos a</span>
        <h1>ODIN<br><span>BARBERSHOP</span></h1>
        <p>Elegí tu profesional según lo que necesitás: <strong>Axel</strong> y <strong>Jonathan</strong> en barbería (corte & barba), o <strong>Agustina</strong> en coloración, mechas y permanentes. También podés combinar color o permanente con corte seguido. Reservá al instante sin registrarte.</p>
        <div class="hero-actions">
            <?php if ($esTrabajador): ?>
                <a href="<?= BASE_URL ?>agenda" class="btn-gold">
                    <i class="fa-solid fa-calendar-days"></i> IR A MI AGENDA DE TURNOS
                </a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>" data-scroll="equipo" class="btn-gold">
                    <i class="fa-solid fa-user-check"></i> ELEGIR PROFESIONAL Y RESERVAR
                </a>
                <a href="https://wa.me/5491123306346" target="_blank" class="btn-ghost">
                    <i class="fa-brands fa-whatsapp"></i> TURNOS AL 11 2330-6346
                </a>
            <?php endif; ?>
        </div>

        <div class="hero-metrics">
            <div class="metric">
                <strong>ESTILISMO</strong>
                <span>Corte & Barba</span>
            </div>
            <div class="metric-divider"></div>
            <div class="metric">
                <strong>COLOR</strong>
                <span>Color, Mechas & Permanente</span>
            </div>
            <div class="metric-divider"></div>
            <div class="metric">
                <strong>MARTES A SÁBADOS</strong>
                <span>De 10:00 a 19:00 hs</span>
            </div>
        </div>
    </div>
</section>

<!-- PASO 1: EQUIPO DE PROFESIONALES POR ESPECIALIDAD -->
<section id="equipo" class="section">
    <div class="container">
        <div class="section-heading">
            <span class="script-title"><?= $esTrabajador ? 'Nuestro' : 'Paso 1 • Elegí tu' ?></span>
            <h2><?= $esTrabajador ? 'EQUIPO DE TRABAJO' : 'PROFESIONAL' ?></h2>
            <div class="ornament-divider"><span>❧</span></div>
            <p>Cada integrante de nuestro equipo tiene su área dedicada.</p>
        </div>

        <div class="barbers-grid">
            <?php foreach ($barberos as $b): 
                $nombreBarbero = ((int)$b['id'] === 2) ? 'Jonathan' : (((int)$b['id'] === 3) ? 'Agustina' : $b['nombre']);
                $fotoBarbero = $b['foto_url'];
                if ((int)$b['id'] === 1 && file_exists(__DIR__ . '/../../public/img/axel.jpg')) {
                    $fotoBarbero = BASE_URL . 'public/img/axel.jpg';
                } elseif ((int)$b['id'] === 2 && file_exists(__DIR__ . '/../../public/img/jonathan.jpg')) {
                    $fotoBarbero = BASE_URL . 'public/img/jonathan.jpg';
                } elseif ((int)$b['id'] === 3 && file_exists(__DIR__ . '/../../public/img/agustina.jpg')) {
                    $fotoBarbero = BASE_URL . 'public/img/agustina.jpg';
                } elseif (!preg_match('#^https?://#i', $fotoBarbero)) {
                    $fotoBarbero = BASE_URL . ltrim($fotoBarbero, '/');
                }

                $igUrl = '';
                $igLabel = '';
                if ((int)$b['id'] === 2) {
                    $igUrl = 'https://www.instagram.com/p/DeflDcCi1HJdeB23eiwWgDsWvhG_DSzYJIp6-00/';
                    $igLabel = '@jonathan__ayala';
                } elseif ((int)$b['id'] === 3) {
                    $igUrl = 'https://www.instagram.com/denettestilista/';
                    $igLabel = '@denettestilista';
                } elseif (!empty($b['instagram'])) {
                    if (preg_match('#^https?://#i', $b['instagram'])) {
                        $igUrl = $b['instagram'];
                        $igLabel = 'Instagram';
                    } else {
                        $igUrl = 'https://www.instagram.com/' . ltrim($b['instagram'], '@') . '/';
                        $igLabel = '@' . ltrim($b['instagram'], '@');
                    }
                }
            ?>
                <div class="barber-card" 
                     data-barbero-id="<?= $b['id'] ?>"
                     data-barbero-nombre="<?= htmlspecialchars($nombreBarbero) ?>"
                     data-barbero-especialidad="<?= htmlspecialchars($b['especialidad']) ?>">
                    <div class="gold-ring barber-ring">
                        <img src="<?= htmlspecialchars($fotoBarbero) ?>" alt="<?= htmlspecialchars($nombreBarbero) ?>">
                    </div>
                    <span class="barber-exp"><?= htmlspecialchars($b['rol']) ?></span>
                    <h3><?= htmlspecialchars($nombreBarbero) ?></h3>
                    <p class="barber-spec"><?= htmlspecialchars($b['especialidad']) ?></p>
                    <?php if (!empty($igUrl)): ?>
                        <a href="<?= htmlspecialchars($igUrl) ?>" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="barber-ig-tag"
                           onclick="event.stopPropagation()">
                            <i class="fa-brands fa-instagram"></i> <?= htmlspecialchars($igLabel) ?>
                        </a>
                    <?php endif; ?>
                    <?php if (!$esTrabajador): ?>
                        <button type="button" class="btn-select-barber">
                            Atenderme con <?= htmlspecialchars($nombreBarbero) ?>
                        </button>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- AGENDA DE TURNOS DIRECTA PARA CLIENTES -->
<section id="reservar" class="section section-paper">
    <div class="container">
        <div class="section-heading">
            <span class="script-title">Reservá tu</span>
            <h2>TURNO ONLINE</h2>
            <div class="ornament-divider"><span>❧</span></div>
            <p>Primero seleccioná el profesional para ver únicamente los servicios de su especialidad.</p>
        </div>

        <?php if ($esTrabajador): ?>
            <div class="login-wall-card">
                <img src="<?= BASE_URL ?>public/img/logo-odin.png" alt="ODIN Barbershop" class="auth-logo-img">
                <h3>Modo Profesional Activo</h3>
                <p>Las cuentas de <strong>barberos y estilistas</strong> no pueden reservar turnos. Desde tu panel podés consultar y gestionar únicamente los turnos asignados a vos.</p>
                <div class="login-wall-actions">
                    <a href="<?= BASE_URL ?>agenda" class="btn-gold">
                        <i class="fa-solid fa-calendar-days"></i> VER MI AGENDA
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="booking-layout">
                <form action="<?= BASE_URL ?>turno/guardar" method="POST" id="formReserva" class="booking-panel">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="barbero_id"><span class="step-num">1</span> Profesional</label>
                            <select name="barbero_id" id="barbero_id" required>
                                <option value="">-- Elegí tu profesional --</option>
                                <?php foreach ($barberos as $b): 
                                    $nombreOpt = ((int)$b['id'] === 2) ? 'Jonathan' : (((int)$b['id'] === 3) ? 'Agustina' : $b['nombre']);
                                ?>
                                    <option value="<?= $b['id'] ?>" 
                                            data-nombre="<?= htmlspecialchars($nombreOpt) ?>"
                                            data-especialidad="<?= htmlspecialchars($b['especialidad']) ?>">
                                        <?= htmlspecialchars($nombreOpt) ?> (<?= htmlspecialchars($b['especialidad']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="servicio_id"><span class="step-num">2</span> Servicio (según especialidad)</label>
                            <select name="servicio_id" id="servicio_id" disabled required>
                                <option value="">-- Primero elegí un profesional --</option>
                            </select>
                        </div>
                    </div>

                    <!-- OPCIÓN COMBINADA: COLOR / PERMANENTE + CORTE SEGUIDO -->
                    <div id="comboCorteBox" class="combo-box" style="display: none;">
                        <label class="combo-toggle" for="combinar_corte">
                            <input type="checkbox" name="combinar_corte" id="combinar_corte" value="1">
                            <div class="combo-toggle-text">
                                <span class="combo-title">
                                    <i class="fa-solid fa-scissors"></i> ¿Querés sumar corte después del color / permanente?
                                    <span class="combo-badge">OPCIONAL</span>
                                </span>
                                <small>Elegí con qué barbero cortarte apenas terminás tu turno con Agustina.</small>
                            </div>
                        </label>

                        <div id="comboCorteFields" class="combo-fields" style="display: none;">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="corte_barbero_id"><i class="fa-solid fa-user-check"></i> Barbero para el corte</label>
                                    <select name="corte_barbero_id" id="corte_barbero_id">
                                        <option value="">-- Elegí quién te corta --</option>
                                        <?php foreach ($barberos as $b): 
                                            if ((int)$b['id'] === 3) continue;
                                            $nombreBarber = ((int)$b['id'] === 2) ? 'Jonathan' : $b['nombre'];
                                        ?>
                                            <option value="<?= $b['id'] ?>" data-nombre="<?= htmlspecialchars($nombreBarber) ?>">
                                                <?= htmlspecialchars($nombreBarber) ?> (<?= htmlspecialchars($b['especialidad']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="corte_servicio_id"><i class="fa-solid fa-scissors"></i> Servicio de corte</label>
                                    <select name="corte_servicio_id" id="corte_servicio_id" disabled>
                                        <option value="">-- Primero elegí el barbero --</option>
                                    </select>
                                </div>
                            </div>

                            <div id="comboHorarioInfo" class="combo-time-pill">
                                <i class="fa-regular fa-clock"></i>
                                <span>El turno de corte se agendará automáticamente al finalizar el servicio de Agustina.</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="fecha"><span class="step-num">3</span> Fecha del Turno (Martes a Sábados)</label>
                        <input type="date" name="fecha" id="fecha" min="<?= date('Y-m-d') ?>" value="<?= $fechaSugerida ?>" required>
                    </div>

                    <div class="form-group">
                        <label><span class="step-num">4</span> Horarios Disponibles (10:00 a 19:00 hs)</label>
                        <input type="hidden" name="hora" id="horaSeleccionada" required>
                        <div id="contenedorHorarios" class="slots-grid">
                            <p class="text-muted"><i class="fa-solid fa-hand-pointer"></i> Seleccioná un profesional para ver sus horarios libres.</p>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="cliente_nombre"><i class="fa-regular fa-user"></i> Tu Nombre y Apellido</label>
                            <input type="text" name="cliente_nombre" id="cliente_nombre" placeholder="Ej: Axel Gaete" required>
                        </div>

                        <div class="form-group">
                            <label for="cliente_telefono"><i class="fa-brands fa-whatsapp"></i> WhatsApp</label>
                            <input type="tel" name="cliente_telefono" id="cliente_telefono" placeholder="Ej: 11 2330-6346" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-gold btn-block">
                        <i class="fa-solid fa-check"></i> CONFIRMAR RESERVA EN ODIN
                    </button>
                </form>

                <!-- Ticket Resumen en Vivo -->
                <aside class="ticket-card">
                    <div class="ticket-header">
                        <span>PASE DE TURNO</span>
                        <img src="<?= BASE_URL ?>public/img/logo-odin.png" alt="ODIN Barbershop" class="ticket-logo-img">
                    </div>
                    <div class="ticket-body">
                        <div class="ticket-row">
                            <span>Profesional</span>
                            <strong id="resumenBarbero" class="highlight-gold">Sin seleccionar</strong>
                        </div>
                        <div class="ticket-row">
                            <span>Especialidad</span>
                            <strong id="resumenEspecialidad">-</strong>
                        </div>
                        <div class="ticket-row">
                            <span>Servicio</span>
                            <strong id="resumenServicio">Sin seleccionar</strong>
                        </div>
                        <div class="ticket-row">
                            <span>Duración</span>
                            <strong id="resumenDuracion">-</strong>
                        </div>
                        <div class="ticket-row">
                            <span>Fecha</span>
                            <strong id="resumenFecha"><?= date('d/m/Y', strtotime($fechaSugerida)) ?></strong>
                        </div>
                        <div class="ticket-row">
                            <span>Horario</span>
                            <strong id="resumenHora" class="highlight-gold">A definir</strong>
                        </div>
                        <div id="resumenComboBlock" class="ticket-combo-block" style="display: none;">
                            <div class="ticket-combo-header">
                                <i class="fa-solid fa-scissors"></i> CORTE COMBINADO SEGUIDO
                            </div>
                            <div class="ticket-row">
                                <span>Barbero</span>
                                <strong id="resumenCorteBarbero" class="highlight-gold">-</strong>
                            </div>
                            <div class="ticket-row">
                                <span>Servicio corte</span>
                                <strong id="resumenCorteServicio">-</strong>
                            </div>
                            <div class="ticket-row">
                                <span>Horario corte</span>
                                <strong id="resumenCorteHora" class="highlight-gold">A definir</strong>
                            </div>
                        </div>
                    </div>

                    <div id="avisoSenaTicket" class="sena-alert" style="display: none;">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Este servicio requiere <strong>seña previa</strong> para confirmar el turno. Cancelación sin cargo hasta 24 hs antes.</span>
                    </div>

                    <div class="ticket-footer">
                        <span>TOTAL ESTIMADO</span>
                        <strong id="resumenPrecio">$0</strong>
                    </div>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CARTA DE SERVICIOS -->
<section id="servicios" class="section">
    <div class="container">
        <div class="section-heading">
            <span class="script-title">Nuestra</span>
            <h2>CARTA DE SERVICIOS</h2>
            <div class="ornament-divider"><span>❧</span></div>
            <p>Conocé nuestros valores y especialidades antes de agendar.</p>
        </div>

        <div class="services-grid">
            <?php 
            $imagenesServicios = [
                BASE_URL . 'public/img/servicio-corte.jpg',
                BASE_URL . 'public/img/servicio-corte-barba.jpg',
                BASE_URL . 'public/img/servicio-barba.jpg',
                BASE_URL . 'public/img/servicio-color.jpg',
                BASE_URL . 'public/img/servicio-mechas.jpg',
                BASE_URL . 'public/img/servicio-permanente.jpg'
            ];
            foreach ($servicios as $idx => $s): 
                $img = $imagenesServicios[$idx % count($imagenesServicios)];
            ?>
                <div class="service-card <?= $s['destacado'] ? 'featured' : '' ?>">
                    <?php if ($s['requiere_sena']): ?>
                        <span class="ribbon ribbon-sena">ESTILISMO • CON SEÑA</span>
                    <?php else: ?>
                        <span class="ribbon">BARBERÍA • AXEL / JONATHAN</span>
                    <?php endif; ?>

                    <div class="service-circle-wrap">
                        <div class="gold-ring">
                            <img src="<?= $img ?>" alt="<?= htmlspecialchars($s['nombre']) ?>">
                        </div>
                    </div>

                    <div class="service-pill">
                        <h3><?= htmlspecialchars($s['nombre']) ?></h3>
                    </div>

                    <span class="service-subtitle"><?= htmlspecialchars($s['subtitulo']) ?></span>
                    <p class="service-desc"><?= htmlspecialchars($s['descripcion']) ?></p>

                    <div class="service-bottom">
                        <span class="service-price">$<?= number_format($s['precio'], 0, ',', '.') ?></span>
                        <span class="duration"><i class="fa-regular fa-clock"></i> <?= $s['duracion_min'] ?> min</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- POLÍTICA DE SEÑAS Y HORARIOS -->
<section id="politica-senas" class="section section-paper">
    <div class="container">
        <div class="policy-grid">
            <div class="gold-frame-card">
                <span class="card-tag">INFO DE SEÑAS</span>
                <h3>Compromiso de Reserva</h3>
                <ul class="policy-list">
                    <li>
                        <i class="fa-solid fa-check"></i>
                        <span>Los turnos para <strong>rulos permanentes, mechas y color</strong> se reservan únicamente con <strong>seña previa</strong>.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-handshake"></i>
                        <span>La seña es un compromiso nuestro de guardar ese lugar y de la otra persona de asistir.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>El turno se cancela con <strong>24 hs de anticipación</strong>, de lo contrario se pierde la seña.</span>
                    </li>
                </ul>
                <a href="https://wa.me/5491123306346?text=Hola%20Odin%20Barbershop!%20Quisiera%20coordinar%20la%20se%C3%B1a%20de%20un%20turno." 
                   target="_blank" class="btn-outline-gold">
                    <i class="fa-brands fa-whatsapp"></i> Coordinar Seña por WhatsApp
                </a>
            </div>

            <div id="ubicacion" class="gold-frame-card">
                <span class="card-tag">HORARIOS & SALÓN</span>
                <h3>Villa Devoto, CABA</h3>
                <div class="ornament-divider left"><span>❧</span></div>
                <div class="info-block">
                    <strong><i class="fa-regular fa-clock"></i> Horarios de Atención</strong>
                    <p>Martes a Sábados de 10:00 a 19:00 hs</p>
                </div>
                <div class="info-block">
                    <strong><i class="fa-solid fa-location-dot"></i> Dirección del Local</strong>
                    <p>Av. Lope de Vega 3406, Villa Devoto</p>
                </div>
                <div class="info-block">
                    <strong><i class="fa-brands fa-whatsapp"></i> Turnos & Consultas</strong>
                    <p>11 2330-6346 • @odinbarbershopok_</p>
                </div>
                <a href="https://www.google.com/maps/search/?api=1&query=Av+Lope+de+Vega+3406+Villa+Devoto+CABA" 
                   target="_blank" class="btn-outline-gold">
                    <i class="fa-solid fa-map-location-dot"></i> Ver en Google Maps
                </a>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($scrollSeccion)): ?>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        const target = document.getElementById(<?= json_encode($scrollSeccion) ?>);
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
</script>
<?php endif; ?>
