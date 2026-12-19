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
    $dbname = "emprunt";
    $username = "root";
    $password = "";

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }

    // Fetch all products for the dropdown
    $products = [];
    try {
        $stmt = $pdo->query("SELECT id_produit, Nom_Produit, Qte FROM produit");
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        echo "<p style='color: red;'>Error fetching products: " . $e->getMessage() . "</p>";
    }

    // Check if the form was submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom_produit = $_POST['Nom_Produit'] ?? null;
        $new_quantity = $_POST['Qte'] ?? null;

        // Validate inputs
        if (!$nom_produit || $new_quantity === null || $new_quantity < 0) {
            echo "<p style='color: red;'>Invalid input. Please provide a valid product name and quantity.</p>";
        } else {
            try {
                // Update product quantity
                $update_sql = "UPDATE produit SET Qte = :new_quantity WHERE Nom_Produit = :nom_produit";
                $stmt = $pdo->prepare($update_sql);
                $stmt->execute([
                    'new_quantity' => $new_quantity,
                    'nom_produit' => $nom_produit
                ]);

                echo "<p style='color: green;'>Quantity updated successfully for product: " . htmlspecialchars($nom_produit) . "</p>";
            } catch (Exception $e) {
                echo "<p style='color: red;'>Error updating product: " . $e->getMessage() . "</p>";
            }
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

    <main id="main" class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Update Product Quantity</title>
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
            padding: 8px;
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
        #ordersList div {
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>Update Product Quantity</h1>
    
   

    <!-- Form to update product quantity -->
    <form method="POST" action="">
        <label for="Nom_Produit">Select Product:</label><br>
        <select id="Nom_Produit" name="Nom_Produit" required>
            <option value="" disabled selected>-- Select a Product --</option>
            <?php foreach ($products as $product): ?>
                <option value="<?php echo htmlspecialchars($product['Nom_Produit']); ?>">
                    <?php echo htmlspecialchars($product['Nom_Produit']) . " (Current Quantity: " . $product['Qte'] . ")"; ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="Qte">New Quantity:</label><br>
        <input type="number" id="Qte" name="Qte" placeholder="Enter new quantity" required><br><br>

        <button type="submit" class="btn bg-gradient-dark px-3 mb-2  active ms-2" data-class="bg-white">Update Quantity</button>
    </form>
</body>
</html>
