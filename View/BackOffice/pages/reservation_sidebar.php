<?php $currentAdminPage = basename($_SERVER["SCRIPT_NAME"]); ?>
<nav class="d-xl-none d-flex flex-wrap gap-2 p-3" aria-label="Gestion des réservations">
    <?php foreach ([
        'ReservationDashboard.php' => 'Statistiques',
        'reservation_tables.php' => 'Réservations',
        'bus_tables.php' => 'Bus',
        'ajoutbus.php' => 'Ajouter un bus',
    ] as $href => $label): ?>
        <a class="btn mb-0 <?= $currentAdminPage === $href ? 'btn-dark' : 'btn-outline-dark' ?>"
           href="<?= $href ?>" <?= $currentAdminPage === $href ? 'aria-current="page"' : '' ?>><?= $label ?></a>
    <?php endforeach; ?>
</nav>
<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2 bg-white my-2" id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand px-4 py-3 m-0" href="ReservationDashboard.php">
        <img src="../assets/img/logo-ct-dark.png" class="navbar-brand-img" width="26" height="26" alt="main_logo">
        <span class="ms-1 text-sm text-dark">Emprunt</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0 mb-2">
    <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
      <ul class="navbar-nav">
      <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "dashboard.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="dashboard.php" <?= $currentAdminPage === "dashboard.php" ? 'aria-current="page"' : '' ?>>
            <i class="material-symbols-rounded opacity-5">dashboard</i>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "ReservationDashboard.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="ReservationDashboard.php" <?= $currentAdminPage === "ReservationDashboard.php" ? 'aria-current="page"' : '' ?>>
            <i class="material-symbols-rounded opacity-5">dashboard</i>
            <span class="nav-link-text ms-1">ReservationDashboard</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "table.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="table.php" <?= $currentAdminPage === "table.php" ? 'aria-current="page"' : '' ?>>
            <i class="material-symbols-rounded opacity-5">table_view</i>
            <span class="nav-link-text ms-1">Orders</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "deletecommande.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="deletecommande.php" <?= $currentAdminPage === "deletecommande.php" ? 'aria-current="page"' : '' ?>>
            <i class="material-symbols-rounded opacity-5">table_view</i>
            <span class="nav-link-text ms-1">DeleteOrder</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "updatecommande.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="updatecommande.php" <?= $currentAdminPage === "updatecommande.php" ? 'aria-current="page"' : '' ?>>
            <i class="material-symbols-rounded opacity-5">table_view</i>
            <span class="nav-link-text ms-1">UpdateOrder</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "fetchcommande.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="fetchcommande.php" <?= $currentAdminPage === "fetchcommande.php" ? 'aria-current="page"' : '' ?>>
            <i class="material-symbols-rounded opacity-5">table_view</i>
            <span class="nav-link-text ms-1">fetchOrders</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "reclamation.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="reclamation.php" <?= $currentAdminPage === "reclamation.php" ? 'aria-current="page"' : '' ?>>
            <i class="material-symbols-rounded opacity-5">receipt_long</i>
            <span class="nav-link-text ms-1">Complaints</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "produit.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="produit.php" <?= $currentAdminPage === "produit.php" ? 'aria-current="page"' : '' ?>>
            <i class="material-symbols-rounded opacity-5">dashboard</i>
            <span class="nav-link-text ms-1">Products</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "bib.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="bib.php" <?= $currentAdminPage === "bib.php" ? 'aria-current="page"' : '' ?>>
            <i class="material-symbols-rounded opacity-5">receipt_long</i>
            <span class="nav-link-text ms-1">Gestion theme</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "reservation_tables.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="reservation_tables.php" <?= $currentAdminPage === "reservation_tables.php" ? 'aria-current="page"' : '' ?>>
            <i class="material-symbols-rounded opacity-5">table_view</i>
            <span class="nav-link-text ms-1">Reservation</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "edit_reservation.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="edit_reservation.php" <?= $currentAdminPage === "edit_reservation.php" ? 'aria-current="page"' : '' ?>>
          <i class="material-symbols-rounded opacity-5">table_view</i>
            <span class="nav-link-text ms-1">Modif des reservations</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "ajoutbus.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="ajoutbus.php" <?= $currentAdminPage === "ajoutbus.php" ? 'aria-current="page"' : '' ?>>
          <i class="material-symbols-rounded opacity-5">table_view</i>
            <span class="nav-link-text ms-1">Ajouter un bus</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "bus_tables.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="bus_tables.php" <?= $currentAdminPage === "bus_tables.php" ? 'aria-current="page"' : '' ?>>
          <i class="material-symbols-rounded opacity-5">table_view</i>
            <span class="nav-link-text ms-1">Bus</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentAdminPage === "edit_bus.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="edit_bus.php" <?= $currentAdminPage === "edit_bus.php" ? 'aria-current="page"' : '' ?>>
          <i class="material-symbols-rounded opacity-5">table_view</i>
            <span class="nav-link-text ms-1">Modification des bus</span>
          </a>
        </li>
        <li class="nav-item">
                    <a class="nav-link <?= $currentAdminPage === "liste.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="liste.php" <?= $currentAdminPage === "liste.php" ? 'aria-current="page"' : '' ?>>
                        <i class="material-symbols-rounded opacity-5">table_view</i>
                        <span class="nav-link-text ms-1">Liste</span>
                    </a>
                </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentAdminPage === "admin.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="admin.php" <?= $currentAdminPage === "admin.php" ? 'aria-current="page"' : '' ?>>
                        <i class="material-symbols-rounded opacity-5">table_view</i>
                        <span class="nav-link-text ms-1">Management</span>
                    </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentAdminPage === "jointure.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="jointure.php" <?= $currentAdminPage === "jointure.php" ? 'aria-current="page"' : '' ?>>
                        <i class="material-symbols-rounded opacity-5">table_view</i>
                        <span class="nav-link-text ms-1">Tableaux</span>
                    </a>
                    </li>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentAdminPage === "test.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="test.php" <?= $currentAdminPage === "test.php" ? 'aria-current="page"' : '' ?>>
                        <i class="material-symbols-rounded opacity-5">table_view</i>
                        <span class="nav-link-text ms-1">credit</span>
                    </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentAdminPage === "tables.php" ? "active bg-gradient-dark text-white" : "text-dark" ?>" href="tables.php" <?= $currentAdminPage === "tables.php" ? 'aria-current="page"' : '' ?>>
                        <i class="material-symbols-rounded opacity-5">table_view</i>
                        <span class="nav-link-text ms-1">volontaires</span>
                    </a>
                    </li>
      </ul>
    </div>
  </aside>
