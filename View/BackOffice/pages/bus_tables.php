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
require_once __DIR__ . '/../../../Controller/GestionBus.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$gestionBus = new GestionBus();
$success = $error = "";

// Handle actions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['delete-bus'])) {
        $matricule = $_POST['matricule'] ?? '';  // Get the matricule from the POST data
        try {
            $gestionBus->deleteBus($matricule);  // Pass matricule to the deleteBus method
            $success = "Bus supprimé avec succès.";
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}

// Fetch buses
try {
    $buses = $gestionBus->getAllBuses();
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Gestion des Bus</title>
    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">

  <!--     Fonts and icons     -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
  <!-- Nucleo Icons -->
  <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- Material Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
  <!-- CSS Files -->
  <link id="pagestyle" href="../assets/css/material-dashboard.css?v=3.2.0" rel="stylesheet" />
    <?php require_once __DIR__ . '/../../FrontOffice/basma-layout.php'; ?>
    <link rel="stylesheet" href="../../FrontOffice/css/basma.css">
</head>

<body class="basma basma-admin-legacy">
<?php basmaAdminNav('bus_tables.php'); ?>
    
    <main id="main" class="shell inner-page">
        <div class="container-fluid py-2">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4">
                        <div class="card-header">
                            <h6>Gestion des Bus</h6>
                        </div>
                        <div class="card-body">
                            <?php if ($success): ?>
                                <div class="alert alert-success"><?= $success ?></div>
                            <?php endif; ?>
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php endif; ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Matricule</th>
                                            <th>Nom Chauffeur</th>
                                            <th>Départ</th>
                                            <th>Nombre de Places</th>
                                            <th>Destination</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($buses as $bus): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($bus['matricule'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($bus['nom_chauffeur'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($bus['depart'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($bus['nbr_place'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($bus['destination'] ?? '') ?></td>
                                                <td>
                                                    <!-- Modifier Button -->
                                                    <form method="GET" action="edit_bus.php" style="display:inline-block;">
                                                        <input type="hidden" name="matricule" value="<?= htmlspecialchars($bus['matricule'] ?? '') ?>">
                                                        <button type="submit" class="btn btn-sm btn-primary">Modifier</button>
                                                    </form>
                                                    
                                                    <!-- Supprimer Button -->
                                                    <form method="POST" style="display:inline-block;">
                                                        <input type="hidden" name="matricule" value="<?= htmlspecialchars($bus['matricule'] ?? '') ?>">
                                                        <button type="submit" name="delete-bus" class="btn btn-sm btn-danger">Supprimer</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
