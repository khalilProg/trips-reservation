<?php
session_start();
if (($_SESSION['type'] ?? '') !== 'admin') {
    header('Location: ../../FrontOffice/login.php');
    exit;
}
require_once __DIR__ . '/../../../src/View/Layout.php';
?>
<!doctype html>
<html lang="fr">
<head><?php basmaHead('Paiements', '../../FrontOffice/'); ?></head>
<body class="basma">
<?php basmaNav(); ?>
<main id="main" class="shell inner-page">
    <section class="panel">
        <h1>Paiements en ligne</h1>
        <p>Le paiement par carte n’est pas configuré.</p>
        <a class="button" href="liste.php">Voir les dons enregistrés</a>
    </section>
</main>
</body>
</html>
