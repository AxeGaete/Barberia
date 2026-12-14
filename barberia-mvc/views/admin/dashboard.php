<section class="section admin-section">
    <div class="container">
        <div class="admin-header">
            <div>
                <span class="section-tag">ᛟ PANEL DE CONTROL ODIN ᛟ</span>
                <h1>AGENDA DE TURNOS</h1>
            </div>

            <form action="<?= BASE_URL ?>admin/index" method="GET" class="filter-form">
                <input type="date" name="fecha" value="<?= htmlspecialchars($fechaFiltro ?? '') ?>">
                <button type="submit" class="btn-gold">Filtrar Día</button>
                <?php if (!empty($fechaFiltro)): ?>
                    <a href="<?= BASE_URL ?>admin/index" class="btn-ghost">Ver Todos</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-regular fa-calendar"></i></div>
                <div>
                    <span>Turnos Listados</span>
                    <strong><?= count($turnos) ?></strong>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon warning"><i class="fa-regular fa-hourglass-half"></i></div>
                <div>
                    <span>Pendientes</span>
                    <strong><?= $pendientes ?></strong>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon success"><i class="fa-solid fa-coins"></i></div>
                <div>
                    <span>Caja Completada</span>
                    <strong>$<?= number_format($totalIngresos, 0, ',', '.') ?></strong>
                </div>
            </div>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Cliente</th>
                        <th>WhatsApp</th>
                        <th>Barbero</th>
                        <th>Servicio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($turnos)): ?>
                        <tr>
                            <td colspan="7" class="empty-row">No hay turnos agendados para la fecha seleccionada.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($turnos as $t): ?>
                            <tr>
                                <td>
                                    <strong><?= date('d/m/Y', strtotime($t['fecha'])) ?></strong><br>
                                    <span class="badge-time"><i class="fa-regular fa-clock"></i> <?= $t['hora_formateada'] ?> hs</span>
                                </td>
                                <td><strong><?= htmlspecialchars($t['cliente_nombre']) ?></strong></td>
                                <td>
                                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $t['cliente_telefono']) ?>" 
                                       target="_blank" class="wa-link">
                                        <i class="fa-brands fa-whatsapp"></i> <?= htmlspecialchars($t['cliente_telefono']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($t['barbero_nombre']) ?></td>
                                <td>
                                    <?= htmlspecialchars($t['servicio_nombre']) ?><br>
                                    <small class="text-muted">$<?= number_format($t['servicio_precio'], 0, ',', '.') ?> • <?= $t['servicio_duracion'] ?> min</small>
                                </td>
                                <td>
                                    <form action="<?= BASE_URL ?>admin/estado" method="POST">
                                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                        <select name="estado" onchange="this.form.submit()" class="status-select status-<?= strtolower($t['estado']) ?>">
                                            <option value="Pendiente" <?= $t['estado'] === 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                            <option value="Completado" <?= $t['estado'] === 'Completado' ? 'selected' : '' ?>>Completado</option>
                                            <option value="Cancelado" <?= $t['estado'] === 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>admin/eliminar/<?= $t['id'] ?>" 
                                       class="btn-delete"
                                       onclick="return confirm('¿Eliminar este turno permanentemente?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
