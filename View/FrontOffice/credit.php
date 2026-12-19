<?php
session_start();
require_once __DIR__ . '/../../src/View/Layout.php';
?>
<!doctype html>
<html lang="fr">
<head><?php basmaHead('Paiement'); ?></head>
<body class="basma">
<?php basmaNav(); ?>
<main id="main" class="shell inner-page">
    <a class="back-link" href="donation.php">← Revenir aux dons</a>
    <div class="booking-grid">
        <section class="panel">
            <h1>Paiement en ligne</h1>
            <p>Le paiement par carte n’est pas disponible dans la démonstration.</p>
            <a class="button" href="donation.php">Voir les options de don</a>
        </section>
        <figure class="login-photo">
            <img src="images/don.webp" alt="">
        </figure>
    </div>
</main>
<?php basmaFooter(); ?>
</body>
</html>
