<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo ?? 'ODIN BARBER SHOP') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Oswald:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="container nav-content">
            <a href="<?= BASE_URL ?>turno/crear" class="brand">
                <div class="odin-emblem">
                    <span class="rune-mark">ᛟ</span>
                </div>
                <div>
                    <span class="brand-title">ODIN</span>
                    <span class="brand-sub">BARBER SHOP</span>
                </div>
            </a>

            <nav class="nav-links">
                <a href="<?= BASE_URL ?>turno/crear#servicios">Servicios</a>
                <a href="<?= BASE_URL ?>turno/crear#barberos">Barberos</a>
                <a href="<?= BASE_URL ?>turno/crear#galeria">Estilo</a>
                <a href="https://www.instagram.com/odinbarbershopok_/" target="_blank" class="ig-nav" title="Instagram @odinbarbershopok_">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="<?= BASE_URL ?>turno/crear#reservar" class="nav-cta">Reservar Turno</a>
                <a href="<?= BASE_URL ?>admin/index" class="btn-admin" title="Panel de Administración">
                    <i class="fa-solid fa-shield-halved"></i> Admin
                </a>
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
