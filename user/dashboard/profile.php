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
  <title>Mon profile - Flexifood Éco</title>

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

          <div class="container-fluid px-0">
            <div class="row justify-content-center">

              <!-- Error Message Displaying  -->
              <?php if (!empty($_SESSION['errorMessage'])): ?>
                  <div class="alert alert-info col-lg-8 col-md-10">
                      <?= htmlspecialchars($_SESSION['errorMessage']) ?>
                  </div>
              <?php
                  unset($_SESSION['errorMessage']);
              endif;
              ?>

              <div class="col-lg-8 col-md-10">

                <div class="card shadow-sm border-0 mb-4">
                  <div class="card-header bg-white border-bottom-0">
                    <h5 class="mb-0 mdc-theme--primary"><i class="bi bi-person-circle me-2"></i>Informations du compte</h5>
                  </div>
                  
                  <div class="card-body">
                    
                    <!-- Profile form -->
                      <form method="POST" action="action_profile.php">
                        <div class="mb-3">
                          <label class="form-label" for="username">Votre nom d'utilisateur</label>
                          <input class="form-control mb-3" id="username" maxlength="80" minlength="4" name="username" required type="text" value="<?php echo $_SESSION['username'] ?>">

                        </div>

                        <div class="mb-3">
                          <label class="form-label" for="email">Votre email</label>
                          <input class="form-control mb-3" id="email" maxlength="120" minlength="8" name="email" required type="email" value="<?php echo $_SESSION['email'] ?>">

                        </div>

                        <div class="mb-3">
                          <label class="form-label" for="new_password">Nouveau mot de passe</label>
                          <input class="form-control mb-3" id="new_password" name="new_password" placeholder="Nouveau mot de passe (laisser vide si inchangé)" type="password">

                        </div>

                        <div class="text-end">
                          <input class="btn btn-primary btn-md mdc-button mdc-button--raised mdc-ripple-upgraded" id="submit" name="submit" type="submit" value="Sauvegarder" style="background-color:#22C55E !important; border-color:#22C55E!important">
                        </div>
                      </form>
                    
                  </div>
                </div>

                <div class="card border-0 shadow-sm">
                  <div class="card-body text-center">
                    <p class="text-muted mb-2">Dernière mise à jour :</p>
                    <h6><?php echo $_SESSION['created_at'] ?></h6>
                  </div>
                </div>

              </div>
            </div>
          </div>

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