<?php
session_start();
require_once __DIR__ . '/../../src/View/Layout.php';
require_once __DIR__ . '/../../src/Controller/TripCatalog.php';

$availability = TripCatalog::availability();
$onlyAvailable = ($_GET['disponibles'] ?? '') === '1';
$destinations = TripCatalog::DESTINATIONS;
foreach ($availability as $destination => $trip) {
    $destinations[$destination] ??= ['BusTrip.jpeg', 'Excursion', 'Découvrez cette destination en autocar.'];
}
?>
<!doctype html>
<html lang="fr">
<head><?php basmaHead('Excursions en Tunisie'); ?></head>
<body class="basma">
<?php basmaNav('catalog'); ?>
<main id="main" class="shell">
    <section class="travel-hero">
        <img src="images/sidi_bou_said.jpg" alt="Maisons blanches et terrasses bleues au-dessus du golfe de Tunis" fetchpriority="high">
        <div class="hero-copy">
            <p class="hero-location">Sidi Bou Saïd, Tunisie</p>
            <h1>La Tunisie,<br>une escale à la fois.</h1>
            <p>Des excursions en autocar, de la Méditerranée aux oasis du Sud.</p>
            <a class="button button-light" href="#destinations">Voir les excursions <span aria-hidden="true">↓</span></a>
        </div>
    </section>

    <section id="destinations" class="catalog">
        <header class="section-heading">
            <div>
                <h2>Choisissez votre destination</h2>
                <p>Les places affichées sont mises à jour à chaque réservation.</p>
            </div>
            <nav class="segmented" aria-label="Filtrer les excursions">
                <a href="index.php#destinations" <?= $onlyAvailable ? '' : 'aria-current="true"' ?>>Toutes</a>
                <a href="?disponibles=1#destinations" <?= $onlyAvailable ? 'aria-current="true"' : '' ?>>Places disponibles</a>
            </nav>
        </header>
        <div class="trip-grid">
            <?php $visibleTrips = 0; ?>
            <?php foreach ($destinations as $name => [$image, $region, $description]): ?>
                <?php
                $seats = $availability[$name]['seats'] ?? 0;
                if ($onlyAvailable && !$seats) {
                    continue;
                }
                ++$visibleTrips;
                ?>
                <article class="trip-card">
                    <div class="trip-photo">
                        <img src="images/<?= e($image) ?>" alt="" width="640" height="400" loading="lazy">
                        <span class="status <?= $seats ? 'status-open' : '' ?>"><?= $seats ? e($seats).' place'.($seats === 1 ? '' : 's') : 'Indisponible' ?></span>
                    </div>
                    <div class="trip-body">
                        <p class="trip-region"><?= e($region) ?></p>
                        <h3><?= e($name) ?></h3>
                        <p><?= e($description) ?></p>
                        <?php if ($seats): ?>
                            <a class="trip-link" href="reservation.php?destination=<?= rawurlencode($name) ?>" aria-label="Réserver pour <?= e($name) ?>">Réserver <span aria-hidden="true">↗</span></a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if (!$visibleTrips): ?>
            <p class="notice">Aucune place disponible actuellement. <a href="index.php#destinations">Voir toutes les destinations</a>.</p>
        <?php endif; ?>
    </section>
</main>
<?php basmaFooter(); ?>
</body>
</html>
