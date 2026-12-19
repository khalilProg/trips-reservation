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
// Database connection settings
$host = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "emprunt";

try {
    // Establish the database connection
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Handle the delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['Id_commande'])) {
        $Id_commande = $_POST['Id_commande'];

        try {
            // Check if the command exists
            $sqlCheck = "SELECT COUNT(*) FROM commande WHERE Id_commande = :Id_commande";
            $stmtCheck = $db->prepare($sqlCheck);
            $stmtCheck->bindParam(':Id_commande', $Id_commande, PDO::PARAM_INT);
            $stmtCheck->execute();
            $commandExists = $stmtCheck->fetchColumn();

            if ($commandExists) {
                // Delete related rows from `ligne_commande` (if they exist)
                $sqlLigne = "DELETE FROM ligne_commande WHERE Id_Commande = :Id_commande";
                $stmtLigne = $db->prepare($sqlLigne);
                $stmtLigne->bindParam(':Id_commande', $Id_commande, PDO::PARAM_INT);
                $stmtLigne->execute();

                // Delete the command from the `commande` table
                $sqlCommande = "DELETE FROM commande WHERE Id_commande = :Id_commande";
                $stmtCommande = $db->prepare($sqlCommande);
                $stmtCommande->bindParam(':Id_commande', $Id_commande, PDO::PARAM_INT);

                if ($stmtCommande->execute()) {
                    $message = "Command deleted successfully!";
                } else {
                    $message = "Failed to delete command.";
                }
            } else {
                $message = "Invalid Command ID.";
            }
        } catch (PDOException $e) {
            $message = "Error deleting command: " . $e->getMessage();
        }
    } else {
        $message = "Command ID is required.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>
    Material Dashboard 3 by Creative Tim
  </title>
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
<?php require_once __DIR__ . '/../../../src/View/Layout.php'; basmaLegacyAssets(); ?>
</head>

<body class="basma basma-admin-legacy">
<?php basmaNav(); ?>

</body>
<main id="main" class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Command</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        form {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        form input, form button {
            margin: 5px 0;
            padding: 10px;
            width: 100%;
        }
        button {
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            margin: 10px 0;
            padding: 10px;
            border-radius: 5px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <h1>Delete a Command</h1>

    <!-- Show a message if available -->
    <?php if (isset($message)): ?>
        <div class="message <?= strpos($message, 'successfully') !== false ? 'success' : 'error' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- Form to delete a command -->
    <form method="POST" action="" onsubmit="return validateDeleteForm()">
    <label for="Id_commande">Command ID:</label>
    <span id="commandIdError" style="color: red;"></span>
    <input type="number" id="Id_commande" name="Id_commande" placeholder="Enter Command ID"><br><br>
    <button type="submit" class="btn bg-gradient-dark px-3 mb-2 active ms-2" data-class="bg-white">Delete Command</button>
</form>

<script>
    function validateDeleteForm() {
        var isValid = true;

        var commandId = document.getElementById('Id_commande').value;

        // Clear previous error messages
        document.getElementById('commandIdError').innerText = '';

        // Validate Command ID
        if (commandId === '') {
            document.getElementById('commandIdError').innerText = 'Command ID is required.';
            isValid = false;
        }

        return isValid;
    }
</script>

</body>
</html>
