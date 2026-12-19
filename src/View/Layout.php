<?php
function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function basmaHead(string $title, string $assetPath = ''): void
{
    ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Basma</title>
    <link rel="icon" href="<?= e($assetPath) ?>images/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Newsreader:opsz,wght@6..72,500;6..72,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($assetPath) ?>css/basma.css">
    <?php
}

function basmaNav(string $active): void
{
    ?>
    <a class="skip-link" href="#main">Aller au contenu</a>
    <header class="site-header">
        <div class="shell topbar">
            <a class="wordmark" href="index.php"><span lang="ar">بصمة</span> Basma</a>
            <nav class="topnav" aria-label="Navigation principale">
                <a href="index.php" <?= $active === 'catalog' ? 'aria-current="page"' : '' ?>>Excursions</a>
                <a href="reservation.php" <?= $active === 'booking' ? 'aria-current="page"' : '' ?>>Réserver</a>
                <a href="index2.php">Guides</a>
            </nav>
            <?php if (($_SESSION['type'] ?? '') === 'admin'): ?>
                <a class="account-link" href="../BackOffice/pages/ReservationDashboard.php">Administration</a>
            <?php elseif (isset($_SESSION['id'])): ?>
                <a class="account-link" href="logout.php">Déconnexion</a>
            <?php else: ?>
                <a class="account-link" href="login.php">Connexion</a>
            <?php endif; ?>
        </div>
    </header>
    <?php
}

function basmaFooter(): void
{
    ?>
    <footer class="shell site-footer">
        <span class="wordmark"><span lang="ar">بصمة</span> Basma</span>
        <nav aria-label="Autres services">
            <a href="excursions-guide.php">Carnet de voyage</a>
            <a href="index1.php">Boutique et bibliothèque</a>
            <a href="donation.php">Dons</a>
        </nav>
    </footer>
    <?php
}

function basmaAdminNav(string $active): void
{
    ?>
    <a class="skip-link" href="#main">Aller au contenu</a>
    <header class="site-header">
        <div class="shell topbar">
            <a class="wordmark" href="ReservationDashboard.php"><span lang="ar">بصمة</span> Basma</a>
            <nav class="topnav" aria-label="Gestion des excursions">
                <?php foreach (['ReservationDashboard.php' => 'Vue d’ensemble', 'reservation_tables.php' => 'Réservations', 'bus_tables.php' => 'Autocars'] as $href => $label): ?>
                    <a href="<?= e($href) ?>" <?= $active === $href ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
                <?php endforeach; ?>
            </nav>
            <a class="account-link" href="../../FrontOffice/index.php">Voir le catalogue</a>
        </div>
    </header>
    <?php
}
