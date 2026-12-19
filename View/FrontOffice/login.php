<?php
session_start();
require_once __DIR__ . '/../../src/Controller/userscontroller.php';
require_once __DIR__ . '/../../src/View/Layout.php';

$booking = ($_GET['booking'] ?? '') === '1';
$requested = $_GET['destination'] ?? '';
$destination = is_string($requested) ? $requested : '';
$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['mdp'] ?? null) ? $_POST['mdp'] : '';
    $user = (new userscontroller())->authentifier($email, $password);

    if ($user) {
        session_regenerate_id(true);
        foreach (['id', 'classe', 'nom', 'prenom', 'email', 'type'] as $field) {
            $_SESSION[$field] = $user[$field];
        }
        $_SESSION['user_id'] = $user['id'];

        $nextPage = $user['type'] === 'admin' ? '../BackOffice/pages/ReservationDashboard.php' : 'index.php';
        if (($_GET['return'] ?? '') === 'donation') {
            $nextPage = 'donation.php';
        }
        if ($booking) {
            $nextPage = 'reservation.php?destination='.rawurlencode($destination);
        }
        header('Location: '.$nextPage, true, 303);
        exit;
    }
    $error = 'Adresse e-mail ou mot de passe incorrect.';
}
?>
<!doctype html>
<html lang="fr">
<head><?php basmaHead('Connexion'); ?></head>
<body class="basma">
<?php basmaNav('login'); ?>
<main id="main" class="shell inner-page">
    <a class="back-link" href="<?= $booking ? 'reservation.php?destination='.rawurlencode($destination) : 'index.php' ?>">← Revenir aux excursions</a>
    <div class="login-grid">
        <figure class="login-photo">
            <img src="images/carthage.jpg" alt="Vestiges de Carthage en bord de mer">
            <figcaption>Carthage, Tunisie</figcaption>
        </figure>
        <section class="panel login-panel">
            <h1>Connexion</h1>
            <p><?= $booking ? 'Connectez-vous pour continuer votre réservation.' : 'Accédez à votre espace Basma.' ?></p>
            <?php if ($error): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
            <form method="post" class="field-stack">
                <label>Adresse e-mail <input type="email" name="email" value="<?= e($email) ?>" autocomplete="username" required></label>
                <label>Mot de passe <input type="password" name="mdp" autocomplete="current-password" required></label>
                <button class="button" type="submit">Se connecter</button>
                <a href="motdepasse_oublie.php">Mot de passe oublié</a>
            </form>
        </section>
    </div>
</main>
<?php basmaFooter(); ?>
</body>
</html>
