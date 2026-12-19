<?php
session_start();
if (!isset($_SESSION['id']) || ($_SESSION['type'] ?? '') !== 'admin') {
    header('Location: ../../FrontOffice/login.php');
    exit;
}

require_once __DIR__ . '/../../../Controller/TripCatalog.php';
require_once __DIR__ . '/../../FrontOffice/basma-layout.php';

$db = Config::getConnexion();
$availability = TripCatalog::availability();
$counts = $db->query('SELECT destination, COUNT(*) AS bookings FROM reservation GROUP BY destination ORDER BY bookings DESC, destination')->fetchAll();
$recent = $db->query('SELECT id_reservation, nom, prenom, destination, date FROM reservation ORDER BY date DESC, id_reservation DESC LIMIT 5')->fetchAll();
$fleet = (int) $db->query('SELECT COUNT(*) FROM bus')->fetchColumn();
$totalBookings = array_sum(array_column($counts, 'bookings'));
$maxBookings = max([1, ...array_column($counts, 'bookings')]);
?>
<!doctype html>
<html lang="fr">
<head><?php basmaHead('Tableau des excursions', '../../FrontOffice/'); ?></head>
<body class="basma">
<?php basmaAdminNav('ReservationDashboard.php'); ?>
<main id="main" class="shell inner-page">
    <header class="section-heading">
        <div>
            <h1>Tableau des excursions</h1>
            <p>Réservations, capacité et départs du réseau Basma.</p>
        </div>
        <a class="button" href="ajoutbus.php">Ajouter un autocar</a>
    </header>
    <dl class="metric-strip">
        <div><dt>Réservations</dt><dd><?= e($totalBookings) ?></dd></div>
        <div><dt>Autocars</dt><dd><?= e($fleet) ?></dd></div>
        <div><dt>Places libres</dt><dd><?= e(array_sum(array_column($availability, 'seats'))) ?></dd></div>
    </dl>
    <div class="dashboard-grid">
        <section class="panel">
            <h2>Réservations par destination</h2>
            <?php if (!$counts): ?><p class="notice">Les premières réservations apparaîtront ici.</p><?php endif; ?>
            <ul class="booking-chart">
                <?php foreach ($counts as $row): ?>
                    <li>
                        <div><span><?= e($row['destination']) ?></span><strong><?= e($row['bookings']) ?></strong></div>
                        <progress max="<?= e($maxBookings) ?>" value="<?= e($row['bookings']) ?>" aria-label="<?= e($row['destination']) ?>"></progress>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <section class="panel">
            <h2>Réservations récentes</h2>
            <?php if (!$recent): ?><p class="notice">Aucune réservation pour le moment.</p><?php endif; ?>
            <ul class="recent-bookings">
                <?php foreach ($recent as $row): ?>
                    <li>
                        <a href="edit_reservation.php?id=<?= e($row['id_reservation']) ?>"><?= e($row['prenom']) ?> <?= e($row['nom']) ?></a>
                        <span><?= e($row['destination']) ?> · <?= e(date('d/m/Y', strtotime($row['date']))) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a href="reservation_tables.php">Toutes les réservations</a>
        </section>
    </div>
</main>
</body>
</html>
