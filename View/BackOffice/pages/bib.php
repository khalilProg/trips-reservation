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
include __DIR__ . '/../../../src/Controller/theme.php';
$travelOfferC = new ThemeController();
$list = $travelOfferC->listtheme();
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
  <title>Gestion Thèmes</title>
  <style>
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      padding: 10px;
      text-align: left;
      border: 1px solid #ddd;
    }
    th {
      background-color: #f8f9fa;
    }
    img {
      max-width: 100px;
      height: auto;
      border-radius: 5px;
    }
    .btn {
      margin-right: 5px;
    }
  </style>
<?php require_once __DIR__ . '/../../../src/View/Layout.php'; basmaLegacyAssets(); ?>
</head>

<body class="basma basma-admin-legacy">
<?php basmaNav(); ?>


  <main id="main" class="main-content">
    <div class="container-fluid py-4">

      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header pb-0">
              <h6>Liste des Thèmes</h6>
              <a class="btn btn-outline-dark mb-4" href="ct.php">Créer un thème</a>

            </div>
            <div class="card-body">
              <table>
                <thead>
                  <tr>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($list as $theme) { ?>
                    <tr>
                      <td><?php echo htmlspecialchars($theme['titre']); ?></td>
                      <td><?php echo htmlspecialchars($theme['description']); ?></td>
                      <td>
                        <img src="../../FrontOffice/<?php echo htmlspecialchars($theme['image']); ?>" alt="Theme Image">
                      </td>
                      <td>
                        <a href="update.php?id=<?php echo urlencode($theme['id']); ?>" class="btn btn-primary">Modifier</a>
                        <a href="del.php?id=<?php echo urlencode($theme['id']); ?>" class="btn btn-danger">Supprimer</a>
                        <a href="artc.php?id=<?php echo urlencode($theme['id']); ?>" class="btn btn-primary">
                          Gérer les articles 
                        </a>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </main>
</body>
</html>
