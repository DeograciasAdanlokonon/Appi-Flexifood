<?php
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);

  require_once 'auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Tableau de bord - Flexifood Éco</title>

  <!-- ========== BASIC SEO ========== -->
  <meta name="description" content="Flexifood Eco : Votre espace dédié à l'impact positif." />
  <link rel="canonical" href="https://appi.flexifood.fr/" />
  <meta name="robots" content="index, follow" />

  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <!-- LINK REL  -->
  <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="assets/css/demo/style.css">
  
  <link rel="shortcut icon" href="assets/images/favicon.ico" type="image/x-icon">

  <style>
    a {
      text-decoration: none!important;
      color: mdc-theme-primary!important;
    }

    p {
      margin-bottom: 0!important;
      font-size: 0.90rem!important;
    }
    .divider {
      height: 16px!important;
    }
  </style>
</head>
<body>
  <script src="assets/js/preloader.js"></script>
  <div class="body-wrapper">
    <!-- include aside  -->
    <?php include 'aside.php' ?>

    <div class="main-wrapper mdc-drawer-app-content">
      <!-- include header  -->
      <?php include 'header.php' ?>
      <!-- partial -->

      <div class="page-wrapper mdc-toolbar-fixed-adjust">

        <!-- Main content block  -->
        <main class="content-wrapper">
          <?php include 'main_content.php' ?>
        </main>

        <!-- include footer  -->
        <?php include 'footer.php' ?>

        <!-- partial -->
      </div>
    </div>
  </div>

  <!-- Customized Scripts -->
  <script src="assets/vendors/js/vendor.bundle.base.js"></script>
  <script src="assets/js/material.js"></script>
  <script src="assets/js/misc.js"></script>

</body>
</html>