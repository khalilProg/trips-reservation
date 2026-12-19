<?php
session_start();
require_once __DIR__ . '/../../src/View/Layout.php';
require_once __DIR__ . '/../../src/Controller/TripCatalog.php';
require_once __DIR__ . '/../../src/Controller/GestionReservation.php';

$requested = $_GET['destination'] ?? '';
$destination = is_string($requested) ? $requested : '';
$availability = TripCatalog::availability();
$availableTrips = array_filter($availability, static fn (array $trip) => $trip['seats'] > 0);
$token = $_SESSION['booking_token'] ??= bin2hex(random_bytes(32));
$receipt = $_SESSION['booking_receipt'] ?? null;
unset($_SESSION['booking_receipt']);
$error = '';
$phone = '';
$comment = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $destination = is_string($_POST['destination'] ?? null) ? $_POST['destination'] : '';
    $phone = is_string($_POST['tel'] ?? null) ? trim($_POST['tel']) : '';
    $comment = is_string($_POST['commentaire'] ?? null) ? trim($_POST['commentaire']) : '';

    if (!isset($_SESSION['id'])) {
        header('Location: login.php?booking=1&destination='.rawurlencode($destination), true, 303);
        exit;
    }
    if (!is_string($_POST['token'] ?? null) || !hash_equals($token, $_POST['token'])) {
        $error = 'Le formulaire a expiré. Rechargez la page et réessayez.';
    } elseif (!isset($availableTrips[$destination])) {
        $error = 'Cette excursion est complète ou indisponible. Choisissez un autre départ.';
    } elseif (!preg_match('/^[0-9]{8}$/', $phone)) {
        $error = 'Saisissez un numéro de téléphone à 8 chiffres.';
    } elseif (strlen($comment) > 2000) {
        $error = 'Limitez votre commentaire à 500 caractères.';
    } else {
        $booking = new reservation($_SESSION['nom'], $_SESSION['prenom'], $_SESSION['email'], $phone, $destination, $comment, new DateTime(), null);

        try {
            (new GestionReservation())->createReservation($booking);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = 'La réservation n’a pas pu être enregistrée. Réessayez.';
        } catch (RuntimeException $exception) {
            $error = $exception->getMessage();
        }

        if ($error === '') {
            $smtpHost = getenv('RESERVATION_SMTP_HOST');
            $fromAddress = getenv('RESERVATION_SMTP_FROM');
            if ($smtpHost && $fromAddress) {
                require_once __DIR__ . '/vendor/autoload.php';
                try {
                    $confirmation = new \PHPMailer\PHPMailer\PHPMailer(true);
                    $confirmation->isSMTP();
                    $confirmation->Host = $smtpHost;
                    $confirmation->Port = (int) (getenv('RESERVATION_SMTP_PORT') ?: 1025);
                    $confirmation->setFrom($fromAddress, 'Basma');
                    $confirmation->addAddress($_SESSION['email']);
                    $confirmation->CharSet = 'UTF-8';
                    $confirmation->Subject = 'Confirmation de réservation';
                    $confirmation->Body = 'Votre réservation pour '.$destination.' est confirmée. Référence : #'.$booking->getId();
                    $confirmation->send();
                } catch (\PHPMailer\PHPMailer\Exception $exception) {
                    error_log('Impossible d’envoyer la confirmation de réservation.');
                }
            }
            $_SESSION['booking_receipt'] = [
                'destination' => $destination,
                'id' => $booking->getId(),
                'bus' => $booking->getMatricule(),
            ];
            unset($_SESSION['booking_token']);
            header('Location: reservation.php', true, 303);
            exit;
        }
    }
}

$selected = $availableTrips[$destination] ?? null;
?>
<!doctype html>
<html lang="fr">
<head><?php basmaHead('Réserver une excursion'); ?></head>
<body class="basma">
<?php basmaNav('booking'); ?>
<main id="main" class="shell inner-page">
    <a class="back-link" href="index.php#destinations">← Toutes les excursions</a>
    <?php if ($receipt): ?>
        <section class="receipt panel">
            <p class="status status-open" role="status">Réservation confirmée</p>
            <h1><?= e($receipt['destination']) ?></h1>
            <p>Gardez votre numéro de réservation pour retrouver votre dossier.</p>
            <dl class="summary-list">
                <div><dt>Référence</dt><dd>#<?= e($receipt['id']) ?></dd></div>
                <div><dt>Autocar</dt><dd><?= e($receipt['bus']) ?></dd></div>
            </dl>
            <a class="button" href="index.php#destinations">Explorer les excursions</a>
        </section>
    <?php else: ?>
        <h1>Réserver une excursion</h1>
        <div class="booking-grid">
            <section class="panel">
                <?php if ($error): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
                <?php if (!$availableTrips): ?>
                    <h2>Aucun départ disponible</h2>
                    <p>Consultez les destinations pour voir les prochains départs.</p>
                    <a class="button" href="index.php#destinations">Voir les excursions</a>
                <?php elseif (!isset($_SESSION['id'])): ?>
                    <h2>Connectez-vous pour réserver</h2>
                    <p>Votre destination sera conservée après la connexion.</p>
                    <a class="button" href="login.php?booking=1&amp;destination=<?= rawurlencode($destination) ?>">Se connecter</a>
                <?php else: ?>
                    <h2>Coordonnées du voyageur</h2>
                    <p class="traveller"><?= e($_SESSION['prenom']) ?> <?= e($_SESSION['nom']) ?> <span><?= e($_SESSION['email']) ?></span></p>
                    <form method="post" class="field-stack">
                        <input type="hidden" name="token" value="<?= e($token) ?>">
                        <?php if ($selected): ?>
                            <input type="hidden" name="destination" value="<?= e($destination) ?>">
                        <?php else: ?>
                        <label>Destination
                            <select name="destination" required>
                                <option value="">Choisir une excursion</option>
                                <?php foreach ($availableTrips as $name => $trip): ?>
                                    <option value="<?= e($name) ?>" <?= $name === $destination ? 'selected' : '' ?>><?= e($name) ?> · <?= e($trip['seats']) ?> place(s)</option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <?php endif; ?>
                        <label>Téléphone
                            <input type="tel" name="tel" value="<?= e($phone) ?>" inputmode="numeric" autocomplete="tel-national" pattern="[0-9]{8}" maxlength="8" required>
                            <small>8 chiffres</small>
                        </label>
                        <label>Commentaire <span class="optional">(facultatif)</span>
                            <textarea name="commentaire" rows="3" maxlength="500"><?= e($comment) ?></textarea>
                        </label>
                        <button class="button" type="submit">Confirmer la réservation</button>
                    </form>
                <?php endif; ?>
            </section>
            <?php if ($selected): ?>
                <?php [$image, $region, $description] = TripCatalog::DESTINATIONS[$destination] ?? ['BusTrip.jpeg', 'Excursion', 'Voyage en autocar.']; ?>
                <aside class="trip-card booking-summary">
                    <div class="trip-photo"><img src="images/<?= e($image) ?>" alt=""></div>
                    <div class="trip-body">
                        <p class="trip-region"><?= e($region) ?></p>
                        <h2><?= e($destination) ?></h2>
                        <p><?= e($description) ?></p>
                        <dl class="summary-list">
                            <div><dt>Places libres</dt><dd><?= e($selected['seats']) ?></dd></div>
                            <?php if ($selected['departures']): ?><div><dt>Départs</dt><dd><?= e(implode(', ', $selected['departures'])) ?></dd></div><?php endif; ?>
                        </dl>
                    </div>
                </aside>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>
<?php basmaFooter(); ?>
</body>
</html>
