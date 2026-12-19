<?php
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$links = [
    ['index1.php', 'Accueil'],
    ['index.php', 'Excursions'],
    ['traif.php', 'Tarifs'],
    ['index2.php', 'Guides'],
    ['index1.php#section_69', 'Boutique'],
    ['index1.php#section_3', 'Bibliothèque'],
    ['donation.php', 'Dons'],
];
?>
<nav class="navbar navbar-expand-lg site-navbar" aria-label="Navigation principale">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index1.php">
            <img src="images/logo.png" class="navbar-brand-image img-fluid" alt="">
            بصمة
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Afficher le menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-lg-auto">
                <?php foreach ($links as [$href, $label]): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $currentPage === $href ? ' active' : '' ?>" href="<?= $href ?>"
                           <?= $currentPage === $href ? 'aria-current="page"' : '' ?>><?= $label ?></a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item dropdown">
                    <button class="nav-link dropdown-toggle bg-transparent border-0" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">Plus</button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="panier.php">Panier</a></li>
                        <li><a class="dropdown-item" href="index1.php#section_5">Réclamation</a></li>
                        <li><a class="dropdown-item" href="excursions-guide.php#section_1">À propos</a></li>
                        <li><a class="dropdown-item" href="excursions-guide.php#section_3">Avis</a></li>
                        <li><a class="dropdown-item" href="excursions-guide.php#section_4">Contact</a></li>
                    </ul>
                </li>
            </ul>
            <div class="site-navbar-actions">
                <a class="btn custom-btn custom-border-btn" href="reservation.php"
                   <?= $currentPage === 'reservation.php' ? 'aria-current="page"' : '' ?>>Réserver</a>
                <?php if (isset($_SESSION['id'])): ?>
                    <a class="nav-link" href="logout.php">Déconnexion</a>
                <?php else: ?>
                    <a class="nav-link" href="login.php">Connexion</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
