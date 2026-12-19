<?php
session_start();
require_once __DIR__ . '/../../src/View/Layout.php';
require_once __DIR__ . '/../../src/Controller/PortfolioC.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$guide = $id ? ((new PortfolioC())->findone($id)[0] ?? null) : null;
if (!$guide) {
    header('Location: index2.php#section_2');
    exit;
}
?>
<!doctype html>
<html lang="fr">
<head><?php basmaHead($guide['prenom'].' '.$guide['nom']); ?></head>
<body class="basma">
<?php basmaNav(); ?>
<main id="main" class="shell inner-page">
    <a class="back-link" href="index2.php#section_2">← Tous les guides</a>
    <div class="login-grid">
        <figure class="login-photo"><img src="images/<?= rawurlencode(basename($guide['photo'])) ?>" alt=""></figure>
        <section class="panel">
            <h1><?= e($guide['prenom']) ?> <?= e($guide['nom']) ?></h1>
            <p><?= e($guide['biographie']) ?></p>
            <dl class="summary-list">
                <div><dt>Spécialité</dt><dd><?= e($guide['specialite']) ?></dd></div>
                <div><dt>Langues</dt><dd><?= e($guide['langue']) ?></dd></div>
            </dl>
            <a class="button" href="index.php#destinations">Voir les excursions</a>
        </section>
    </div>
</main>
<?php basmaFooter(); ?>
</body>
</html>
