<?php
session_start();
require_once __DIR__ . '/../../src/View/Layout.php';
require_once __DIR__ . '/../../config/database.php';

$success = $_SESSION['donation_saved'] ?? false;
unset($_SESSION['donation_saved']);
$error = '';
$token = $_SESSION['donation_token'] ??= bin2hex(random_bytes(32));
$amount = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = is_string($_POST['amount'] ?? null) ? trim($_POST['amount']) : '';
    $message = is_string($_POST['message'] ?? null) ? trim($_POST['message']) : '';
    if (!isset($_SESSION['id'])) {
        $error = 'Connectez-vous avant d’enregistrer votre intention.';
    } elseif (!is_string($_POST['token'] ?? null) || !hash_equals($token, $_POST['token'])) {
        $error = 'Rechargez la page et réessayez.';
    } elseif (!preg_match('/^\d{1,6}(?:[.,]\d{1,2})?$/', $amount) || (float) str_replace(',', '.', $amount) <= 0) {
        $error = 'Saisissez un montant supérieur à zéro.';
    } elseif (strlen($message) > 2000) {
        $error = 'Limitez votre message à 500 caractères.';
    } else {
        try {
            $insert = Config::getConnexion()->prepare(
                'INSERT INTO donation (donor_name, donor_email, donation_amount, message, donation_date)
                 VALUES (:name, :email, :amount, :message, CURRENT_DATE)'
            );
            $insert->execute([
                'name' => $_SESSION['prenom'].' '.$_SESSION['nom'],
                'email' => $_SESSION['email'],
                'amount' => str_replace(',', '.', $amount),
                'message' => $message,
            ]);
            $_SESSION['donation_saved'] = true;
            unset($_SESSION['donation_token']);
            header('Location: donation.php', true, 303);
            exit;
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = 'Cette intention n’a pas pu être enregistrée.';
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head><?php basmaHead('Intentions de don'); ?></head>
<body class="basma">
<?php basmaNav(); ?>
<main class="shell inner-page" id="main">
    <div class="login-grid">
        <figure class="login-photo"><img src="images/don.webp" alt=""></figure>
        <section class="panel">
            <h1>Soutenir Basma</h1>
            <p>Enregistrez une intention de don. Aucun paiement n’est effectué dans la démonstration.</p>
            <?php if ($success): ?><p class="notice" role="status">Votre intention de don a été enregistrée.</p><?php endif; ?>
            <?php if ($error): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
            <?php if (!isset($_SESSION['id'])): ?>
                <a class="button" href="login.php?return=donation">Se connecter</a>
            <?php else: ?>
                <form method="post" class="field-stack">
                    <input type="hidden" name="token" value="<?= e($token) ?>">
                    <label>Montant en TND
                        <input name="amount" inputmode="decimal" value="<?= e($amount) ?>" required>
                    </label>
                    <label>Message (facultatif)
                        <textarea name="message" rows="4" maxlength="500"><?= e($message) ?></textarea>
                    </label>
                    <button class="button" type="submit">Enregistrer l’intention</button>
                </form>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php basmaFooter(); ?>
</body>
</html>
