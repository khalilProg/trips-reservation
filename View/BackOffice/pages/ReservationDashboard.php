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
// Include the database connection file
require_once __DIR__ . '/../../../config.php';

try {
    // Get the database connection
    $db = Config::getConnexion();

    // Query to get reservation statistics by destination
    $reservationQuery = $db->query("
        SELECT destination, COUNT(*) AS total_reservations 
        FROM reservation 
        GROUP BY destination
    ");
    $reservationsData = $reservationQuery->fetchAll();

    // Query to get bus statistics by destination
    $busQuery = $db->query("
        SELECT destination, COUNT(*) AS total_buses 
        FROM bus 
        GROUP BY destination
    ");
    $busesData = $busQuery->fetchAll();
} catch (Exception $e) {
    die('Error: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>Reservation Dashboard</title>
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
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="g-sidenav-show bg-gray-100">
  <!-- Sidebar -->
  <?php require __DIR__ . '/reservation_sidebar.php'; ?>

  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <div class="container-fluid py-2">
      <div class="row">
        <div class="ms-3">
          <h3 class="mb-0 h4 font-weight-bolder">Dashboard</h3>
          <p class="mb-4">Check the reservation and bus statistics.</p>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-12 col-lg-6">
          <div class="card h-100 p-3 p-md-4">
            <h2 class="h5 mb-3">Reservation Statistics</h2>
            <div class="position-relative" style="height: 18rem;">
              <canvas id="reservationChart" role="img" aria-label="Reservation Statistics"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-lg-6">
          <div class="card h-100 p-3 p-md-4">
            <h2 class="h5 mb-3">Bus Statistics</h2>
            <div class="position-relative" style="height: 18rem;">
              <canvas id="busChart" role="img" aria-label="Bus Statistics"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="footer py-4">
      <div class="container-fluid">
        <div class="row align-items-center justify-content-lg-between">
          <div class="col-lg-6 mb-lg-0 mb-4">
            <div class="copyright text-center text-sm text-muted text-lg-start">
              © <script>document.write(new Date().getFullYear())</script>, made <i class="fa fa-heart"></i> by <a href="../../FrontOffice/index.php" target="_blank">Emprunt</a>
            </div>
          </div>
          <div class="col-lg-6">
            <ul class="nav nav-footer justify-content-center justify-content-lg-end">
              <a href="../../FrontOffice/index.php" class="nav-link text-muted" target="_blank">About Us</a>
            </ul>
          </div>
        </div>
      </div>
    </footer>
  </main>

  <script>
    // Reservation data (PHP to JavaScript)
    const reservationData = <?php echo json_encode($reservationsData, JSON_HEX_TAG); ?>;
    const reservationLabels = reservationData.map(item => item.destination);
    const reservationCounts = reservationData.map(item => item.total_reservations);

    // Bus data (PHP to JavaScript)
    const busData = <?php echo json_encode($busesData, JSON_HEX_TAG); ?>;
    const busLabels = busData.map(item => item.destination);
    const busCounts = busData.map(item => item.total_buses);

    // Reservation Chart
    const reservationCtx = document.getElementById("reservationChart").getContext("2d");
    new Chart(reservationCtx, {
      type: "bar",
      data: {
        labels: reservationLabels,
        datasets: [{
          label: "Reservations",
          data: reservationCounts,
          backgroundColor: "rgba(75, 192, 192, 0.6)",
          borderColor: "rgba(75, 192, 192, 1)",
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 1 // Adjusts the scale to increment by 1
            }
          }
        }
      }
    });

    // Bus Chart
    const busCtx = document.getElementById("busChart").getContext("2d");
    new Chart(busCtx, {
      type: "bar",
      data: {
        labels: busLabels,
        datasets: [{
          label: "Buses",
          data: busCounts,
          backgroundColor: "rgba(153, 102, 255, 0.6)",
          borderColor: "rgba(153, 102, 255, 1)",
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 1 // Adjusts the scale to increment by 1
            }
          }
        }
      }
    });

  </script>

  <!-- Core JS Files -->
  <script src="../assets/js/core/popper.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
  <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script src="../assets/js/plugins/chartjs.min.js"></script>
</body>
</html>