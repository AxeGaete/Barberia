<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo ?? 'ODIN BARBERSHOP') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>public/img/favicon-odin.png">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>public/img/favicon-odin.png">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="container nav-content">
            <a href="<?= BASE_URL ?><?= isset($_SESSION['trabajador']) ? 'agenda' : '' ?>" class="brand">
                <img src="<?= BASE_URL ?>public/img/logo-odin.png" alt="ODIN Barbershop" class="nav-logo-img">
                <div>
                    <span class="brand-title">ODIN</span>
                    <span class="brand-sub">BARBERSHOP • VILLA DEVOTO</span>
                </div>
            </a>

            <nav class="nav-links">
                <?php if (isset($_SESSION['trabajador'])): ?>
                    <a href="<?= BASE_URL ?>">Ver Sitio</a>
                    <a href="<?= BASE_URL ?>agenda" class="nav-cta">
                        <i class="fa-solid fa-calendar-days"></i> Mi Agenda
                    </a>
                    <div class="user-pill">
                        <i class="fa-solid fa-scissors"></i>
                        <span><?= htmlspecialchars(explode(' ', $_SESSION['trabajador']['nombre'])[0]) ?></span>
                        <a href="<?= BASE_URL ?>salir" class="logout-icon" title="Cerrar Sesión">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>" data-scroll="equipo">Profesionales</a>
                    <a href="<?= BASE_URL ?>" data-scroll="servicios">Servicios</a>
                    <a href="<?= BASE_URL ?>" data-scroll="politica-senas">Señas</a>
                    <a href="<?= BASE_URL ?>reservar" data-scroll="reservar" class="nav-cta">Reservar Turno</a>
                    <a href="<?= BASE_URL ?>acceso" class="btn-admin" title="Iniciar sesión solo para barberos y estilistas">
                        <i class="fa-solid fa-scissors"></i> Acceso Equipo
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="container flash-container">
            <div class="alert alert-<?= $_SESSION['flash']['tipo'] ?>">
                <i class="fa-solid <?= $_SESSION['flash']['tipo'] === 'exito' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
                <span><?= $_SESSION['flash']['mensaje'] ?></span>
            </div>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
