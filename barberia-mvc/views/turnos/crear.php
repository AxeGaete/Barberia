<!-- HERO SECTION ESTILO ODIN -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="hero-badge">
            <span class="rune">ᛟ ᛞ ᛁ ᚾ</span>
            <span>@ODINBARBERSHOPOK_</span>
        </div>
        <h1>FORJÁ TU<br><span>PROPIO ESTILO</span></h1>
        <p>Fades milimétricos, cortes urbanos de autor y rituales de barba con navaja y toalla caliente. Reservá tu sillón online sin demoras.</p>
        <div class="hero-actions">
            <a href="#reservar" class="btn-gold">
                <i class="fa-regular fa-calendar-check"></i> RESERVAR TURNO AHORA
            </a>
            <a href="https://www.instagram.com/odinbarbershopok_/" target="_blank" class="btn-ghost">
                <i class="fa-brands fa-instagram"></i> VER TRABAJOS EN IG
            </a>
        </div>

        <div class="hero-metrics">
            <div class="metric">
                <strong>FADES & DISEÑO</strong>
                <span>Degradés de Alta Precisión</span>
            </div>
            <div class="metric-divider"></div>
            <div class="metric">
                <strong>RITUAL ODIN</strong>
                <span>Toalla Caliente & Navaja</span>
            </div>
            <div class="metric-divider"></div>
            <div class="metric">
                <strong>AGENDA ONLINE</strong>
                <span>Confirmación Instantánea</span>
            </div>
        </div>
    </div>
</section>

<!-- SERVICIOS -->
<section id="servicios" class="section">
    <div class="container">
        <div class="section-heading">
            <span class="section-tag">ᛟ CARTA DE SERVICIOS ᛟ</span>
            <h2>NUESTROS CORTES & RITUALES</h2>
            <p>Tocá el servicio que buscás para cargarlo directo en tu reserva.</p>
        </div>

        <div class="services-grid">
            <?php foreach ($servicios as $s): ?>
                <div class="service-card <?= $s['destacado'] ? 'featured' : '' ?>" 
                     data-servicio-id="<?= $s['id'] ?>"
                     data-servicio-nombre="<?= htmlspecialchars($s['nombre']) ?>"
                     data-servicio-precio="<?= number_format($s['precio'], 0, ',', '.') ?>"
                     data-servicio-duracion="<?= $s['duracion_min'] ?>">
                    <?php if ($s['destacado']): ?>
                        <span class="ribbon">★ COMBO INSIGNIA</span>
                    <?php endif; ?>
                    <div class="service-top">
                        <h3><?= htmlspecialchars($s['nombre']) ?></h3>
                        <span class="service-price">$<?= number_format($s['precio'], 0, ',', '.') ?></span>
                    </div>
                    <p class="service-desc"><?= htmlspecialchars($s['descripcion']) ?></p>
                    <div class="service-bottom">
                        <span class="duration"><i class="fa-regular fa-clock"></i> <?= $s['duracion_min'] ?> min</span>
                        <span class="select-hint">Elegir servicio <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- BARBEROS -->
<section id="barberos" class="section section-alt">
    <div class="container">
        <div class="section-heading">
            <span class="section-tag">ᛟ EL CLAN ᛟ</span>
            <h2>NUESTROS BARBEROS</h2>
            <p>Seleccioná con quién te querés cortar para ver sus horarios libres en vivo.</p>
        </div>

        <div class="barbers-grid">
            <?php foreach ($barberos as $b): ?>
                <div class="barber-card" 
                     data-barbero-id="<?= $b['id'] ?>"
                     data-barbero-nombre="<?= htmlspecialchars($b['nombre']) ?>">
                    <div class="barber-img-wrap">
                        <img src="<?= htmlspecialchars($b['foto_url']) ?>" alt="<?= htmlspecialchars($b['nombre']) ?>">
                        <span class="barber-exp"><?= htmlspecialchars($b['experiencia']) ?></span>
                    </div>
                    <div class="barber-info">
                        <h3><?= htmlspecialchars($b['nombre']) ?></h3>
                        <p><?= htmlspecialchars($b['especialidad']) ?></p>
                        <button type="button" class="btn-select-barber">Cortarme con <?= explode(' ', $b['nombre'])[0] ?></button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- LOOKBOOK / INSPIRACIÓN VISUAL -->
<section id="galeria" class="section lookbook-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-tag">ᛟ @ODINBARBERSHOPOK_ ᛟ</span>
            <h2>ESTILO & PRECISIÓN EN CADA DETALLE</h2>
            <p>Seguinos en Instagram para ver los últimos fades, texturizados y cambios de look del salón.</p>
        </div>

        <div class="lookbook-grid">
            <div class="lookbook-item">
                <img src="https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=700&q=80" alt="Fade de precisión">
                <div class="lookbook-caption">
                    <span>SKIN FADE</span>
                    <small>Degradé limpio a navaja</small>
                </div>
            </div>
            <div class="lookbook-item">
                <img src="https://images.unsplash.com/photo-1599351431202-1e0f0137899a?auto=format&fit=crop&w=700&q=80" alt="Ritual de barba">
                <div class="lookbook-caption">
                    <span>RITUAL DE BARBA</span>
                    <small>Toalla caliente & perfilado</small>
                </div>
            </div>
            <div class="lookbook-item">
                <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=700&q=80" alt="Corte moderno texturizado">
                <div class="lookbook-caption">
                    <span>CROP & TEXTURA</span>
                    <small>Styling con acabado mate</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- AGENDA DE TURNOS -->
<section id="reservar" class="section section-alt">
    <div class="container">
        <div class="section-heading">
            <span class="section-tag">ᛟ AGENDA ONLINE ᛟ</span>
            <h2>RESERVÁ TU SILLÓN</h2>
            <p>Elegí servicio, barbero, fecha y horario disponible.</p>
        </div>

        <div class="booking-layout">
            <form action="<?= BASE_URL ?>turno/guardar" method="POST" id="formReserva" class="booking-panel">
                <div class="form-row">
                    <div class="form-group">
                        <label for="servicio_id"><span class="step-num">1</span> Servicio</label>
                        <select name="servicio_id" id="servicio_id" required>
                            <option value="">-- Elegí un servicio --</option>
                            <?php foreach ($servicios as $s): ?>
                                <option value="<?= $s['id'] ?>" 
                                        data-nombre="<?= htmlspecialchars($s['nombre']) ?>"
                                        data-precio="<?= number_format($s['precio'], 0, ',', '.') ?>"
                                        data-duracion="<?= $s['duracion_min'] ?>">
                                    <?= htmlspecialchars($s['nombre']) ?> ($<?= number_format($s['precio'], 0, ',', '.') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="barbero_id"><span class="step-num">2</span> Barbero</label>
                        <select name="barbero_id" id="barbero_id" required>
                            <option value="">-- Elegí tu barbero --</option>
                            <?php foreach ($barberos as $b): ?>
                                <option value="<?= $b['id'] ?>" data-nombre="<?= htmlspecialchars($b['nombre']) ?>">
                                    <?= htmlspecialchars($b['nombre']) ?> — <?= htmlspecialchars($b['especialidad']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="fecha"><span class="step-num">3</span> Fecha del Turno</label>
                    <input type="date" name="fecha" id="fecha" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label><span class="step-num">4</span> Horarios Disponibles</label>
                    <input type="hidden" name="hora" id="horaSeleccionada" required>
                    <div id="contenedorHorarios" class="slots-grid">
                        <p class="text-muted"><i class="fa-solid fa-hand-pointer"></i> Seleccioná un barbero para ver los horarios libres.</p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="cliente_nombre"><i class="fa-regular fa-user"></i> Tu Nombre y Apellido</label>
                        <input type="text" name="cliente_nombre" id="cliente_nombre" placeholder="Ej: Axel Gaete" required>
                    </div>

                    <div class="form-group">
                        <label for="cliente_telefono"><i class="fa-brands fa-whatsapp"></i> WhatsApp</label>
                        <input type="tel" name="cliente_telefono" id="cliente_telefono" placeholder="Ej: 11 5544-3322" required>
                    </div>
                </div>

                <button type="submit" class="btn-gold btn-block">
                    <i class="fa-solid fa-check"></i> CONFIRMAR TURNO EN ODIN
                </button>
            </form>

            <!-- Ticket Resumen en Vivo -->
            <aside class="ticket-card">
                <div class="ticket-header">
                    <span>ᛟ PASE DE TURNO</span>
                    <strong>ODIN</strong>
                </div>
                <div class="ticket-body">
                    <div class="ticket-row">
                        <span>Servicio</span>
                        <strong id="resumenServicio">Sin seleccionar</strong>
                    </div>
                    <div class="ticket-row">
                        <span>Duración</span>
                        <strong id="resumenDuracion">-</strong>
                    </div>
                    <div class="ticket-row">
                        <span>Barbero</span>
                        <strong id="resumenBarbero">Sin seleccionar</strong>
                    </div>
                    <div class="ticket-row">
                        <span>Fecha</span>
                        <strong id="resumenFecha"><?= date('d/m/Y') ?></strong>
                    </div>
                    <div class="ticket-row">
                        <span>Horario</span>
                        <strong id="resumenHora" class="highlight-gold">A definir</strong>
                    </div>
                </div>
                <div class="ticket-footer">
                    <span>VALOR TOTAL</span>
                    <strong id="resumenPrecio">$0</strong>
                </div>
                <p class="ticket-note">Abonás en el local al finalizar tu corte (Efectivo, Mercado Pago o Transferencia).</p>
            </aside>
        </div>
    </div>
</section>
