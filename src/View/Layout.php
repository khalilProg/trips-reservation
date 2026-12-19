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

function basmaRoot(): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $view = strpos($script, '/View/');

    return $view === false ? '/View/' : substr($script, 0, $view).'/View/';
}

function basmaLogo(): void
{
    $front = basmaRoot().'FrontOffice/';
    ?>
    <a class="wordmark" href="<?= e($front) ?>">
        <img class="fingerprint-mark" src="<?= e($front) ?>images/logo.png" alt="" width="40" height="40">
        <span class="wordmark-text"><b>Basma</b><span lang="ar" dir="rtl">بصمة</span></span>
    </a>
    <?php
}

function basmaNav(string $active = ''): void
{
    $front = basmaRoot().'FrontOffice/';
    $admin = basmaRoot().'BackOffice/pages/';
    $page = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $isAdmin = ($_SESSION['type'] ?? '') === 'admin' || str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/BackOffice/');
    $links = [
        'Excursions' => 'index.php',
        'Réserver' => 'reservation.php',
        'Guides' => 'index2.php',
    ];
    ?>
    <a class="skip-link" href="#main">Aller au contenu</a>
    <header class="site-header basma-header">
        <div class="shell topbar">
            <?php basmaLogo(); ?>
            <nav class="topnav" aria-label="Navigation principale">
                <?php foreach ($links as $label => $href): ?>
                    <a href="<?= e($front.$href) ?>" <?= $page === $href ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
                <?php endforeach; ?>
                <details class="nav-menu">
                    <summary>Découvrir</summary>
                    <div class="nav-menu-links">
                        <?php foreach ([
                            'excursions-guide.php' => 'Carnet de voyage',
                            'traif.php' => 'Tarifs',
                            'index1.php#section_69' => 'Boutique',
                            'index1.php#section_3' => 'Bibliothèque',
                            'panier.php' => 'Panier',
                            'donation.php' => 'Dons',
                        ] as $href => $label): ?>
                            <a href="<?= e($front.$href) ?>"><?= e($label) ?></a>
                        <?php endforeach; ?>
                    </div>
                </details>
                <?php if ($isAdmin): ?>
                <details class="nav-menu">
                    <summary>Gestion</summary>
                    <div class="nav-menu-links">
                        <?php foreach ([
                            'ReservationDashboard.php' => 'Vue d’ensemble',
                            'reservation_tables.php' => 'Réservations',
                            'bus_tables.php' => 'Autocars',
                            'ajoutbus.php' => 'Ajouter un autocar',
                            'produit.php' => 'Produits',
                            'table.php' => 'Commandes',
                            'bib.php' => 'Bibliothèque',
                            'portfolio.php' => 'Guides',
                            'liste.php' => 'Dons',
                            'reclamation.php' => 'Réclamations',
                        ] as $href => $label): ?>
                            <a href="<?= e($admin.$href) ?>" <?= ($active ?: $page) === $href ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
                        <?php endforeach; ?>
                    </div>
                </details>
                <?php endif; ?>
            </nav>
            <?php if (isset($_SESSION['id'])): ?>
                <a class="account-link" href="<?= e($front) ?>logout.php">Déconnexion</a>
            <?php else: ?>
                <a class="account-link" href="<?= e($front) ?>login.php">Connexion</a>
            <?php endif; ?>
        </div>
    </header>
    <?php
}

function basmaFooter(): void
{
    $front = basmaRoot().'FrontOffice/';
    ?>
    <footer class="shell site-footer">
        <?php basmaLogo(); ?>
        <div class="footer-links">
            <a href="<?= e($front) ?>excursions-guide.php">Carnet de voyage</a>
            <a href="<?= e($front) ?>index1.php#section_3">Bibliothèque</a>
            <a href="<?= e($front) ?>donation.php">Dons</a>
        </div>
    </footer>
    <?php
}

function basmaLegacyAssets(): void
{
    $front = basmaRoot().'FrontOffice/';
    ?>
    <link rel="icon" href="<?= e($front) ?>images/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Newsreader:opsz,wght@6..72,500;6..72,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($front) ?>css/basma.css">
    <?php
}
