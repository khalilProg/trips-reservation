<?php
session_start();
require_once('../../FrontOffice/session_check.php');
verifierSession();

// Débogage des variables de session
error_log("Contenu de la session : " . print_r($_SESSION, true));

// Vérification de l'ID
if (!isset($_SESSION['id']) || $_SESSION['type']=='user') {
    // Si l'ID n'est pas dans la session, redirigeons vers la page de connexion
    header("Location: ../../FrontOffice/logout.php");
    exit();
}
include(__DIR__ . '/../../../src/Controller/donation_controller.php');

$donationController = new DonationController();
$success = $error = "";

// Gestion des actions POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add-donation'])) {
        $name = htmlspecialchars($_POST['booking-form-name'] ?? '');
        $email = htmlspecialchars($_POST['booking-form-email'] ?? '');
        $amount = htmlspecialchars($_POST['booking-form-number'] ?? '');
        $message = htmlspecialchars($_POST['booking-form-message'] ?? '');

        if (!empty($name) && !empty($email) && is_numeric($amount) && $amount > 0) {
            $donationController->addDonation($name, $email, $amount, $message);
            $success = "Donation ajoutée avec succès !";
        } else {
            $error = "Veuillez remplir correctement tous les champs.";
        }
    }

    if (isset($_POST['delete-donation'])) {
        $id = intval($_POST['id_donation']);
        $donationController->deleteDonation($id);
        $success = "Donation supprimée avec succès.";
    }

    if (isset($_POST['edit-donation'])) {
        $id = intval($_POST['id_donation']);
        $donationToEdit = $donationController->getDonationById($id);
    }

    if (isset($_POST['update-donation'])) {
        $id = intval($_POST['id_donation']);
        $name = htmlspecialchars($_POST['booking-form-name']);
        $email = htmlspecialchars($_POST['booking-form-email']);
        $amount = htmlspecialchars($_POST['booking-form-number']);
        $message = htmlspecialchars($_POST['booking-form-message']);

        if (!empty($name) && !empty($email) && is_numeric($amount) && $amount > 0) {
            $donationController->updateDonation($id, $name, $email, $amount, $message);
            $success = "Donation mise à jour avec succès.";
        } else {
            $error = "Veuillez remplir correctement tous les champs.";
        }
    }
}

$donations = $donationController->listDonations();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <title>Donation Management</title>
    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" rel="stylesheet" />
    <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link id="pagestyle" href="../assets/css/material-dashboard.css?v=3.2.0" rel="stylesheet" />
    <script src="../validation.js"></script>
<?php require_once __DIR__ . '/../../../src/View/Layout.php'; basmaLegacyAssets(); ?>
</head>

<body class="basma basma-admin-legacy">
<?php basmaNav(); ?>


    <main id="main" class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">


        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <?php if ($error) : ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <?php if ($success) : ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <h4>Add a Donation</h4>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="booking-form-name">Name</label>
                            <input type="text" name="booking-form-name" class="form-control" >
                        </div>
                        <div class="mb-3">
                            <label for="booking-form-email">Email</label>
                            <input type="email" name="booking-form-email" class="form-control" >
                        </div>
                        <div class="mb-3">
                            <label for="booking-form-number">Amount</label>
                            <input type="number" name="booking-form-number" class="form-control" >
                        </div>
                        <div class="mb-3">
                            <label for="booking-form-message">Message</label>
                            <textarea name="booking-form-message" class="form-control" rows="4"></textarea>
                        </div>
                        <button type="submit" name="add-donation" class="btn btn-primary">Add Donation</button>
                    </form>
                </div>

                <?php if (isset($donationToEdit)) : ?>
                    <div class="col-md-6">
                        <h4>Edit Donation</h4>
                        <form action="" method="POST">
                            <input type="hidden" name="id_donation" value="<?= $donationToEdit['id_donation'] ?>">
                            <div class="mb-3">
                                <label for="booking-form-name">Name</label>
                                <input type="text" name="booking-form-name" class="form-control" value="<?= $donationToEdit['donor_name'] ?>" >
                            </div>
                            <div class="mb-3">
                                <label for="booking-form-email">Email</label>
                                <input type="email" name="booking-form-email" class="form-control" value="<?= $donationToEdit['donor_email'] ?>" >
                            </div>
                            <div class="mb-3">
                                <label for="booking-form-number">Amount</label>
                                <input type="number" name="booking-form-number" class="form-control" value="<?= $donationToEdit['donation_amount'] ?>" >
                            </div>
                            <div class="mb-3">
                                <label for="booking-form-message">Message</label>
                                <textarea name="booking-form-message" class="form-control" rows="4"><?= $donationToEdit['message'] ?></textarea>
                            </div>
                            <button type="submit" name="update-donation" class="btn btn-primary">Update Donation</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <div class="row mt-5">
                <div class="col-12">
                    <h4>Donation List</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Amount</th>
                                <th>Message</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($donations as $donation) : ?>
                                <tr>
                                    <td><?= $donation['id_donation'] ?></td>
                                    <td><?= $donation['donor_name'] ?></td>
                                    <td><?= $donation['donor_email'] ?></td>
                                    <td><?= $donation['donation_amount'] ?></td>
                                    <td><?= $donation['message'] ?></td>
                                    <td>
                                        <form action="" method="POST" style="display:inline;">
                                            <input type="hidden" name="id_donation" value="<?= $donation['id_donation'] ?>">
                                            <button type="submit" name="delete-donation" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                        <form action="" method="POST" style="display:inline;">
                                            <input type="hidden" name="edit-donation" value="<?= $donation['id_donation'] ?>">
                                            <button type="submit" name="edit-donation-btn" class="btn btn-warning btn-sm">Edit</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    
</body>

</html>
