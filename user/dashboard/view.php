<?php
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);

  require_once 'single_order.php';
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

          <div class="container my-5">

            <!-- Page title -->
            <div class="mb-4">
                <h3 class="fw-bold" style="color:#22C55E !important">Détails de la commande</h3>
                <p class="text-muted">Consultez les informations détaillées de votre commande</p>
            </div>

            <!-- Order summary card -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Référence de commande :</strong><br>
                            <span class="text-muted"><?= htmlspecialchars($order['transaction_id']) ?></span>
                        </div>

                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <?php if ($order['total_amount'] > 0): ?>
                                <span class="badge bg-success px-3 py-2">Payée</span>
                            <?php elseif ($order['total_amount'] === 0): ?>
                                <span class="badge bg-warning text-dark px-3 py-2">Abandonnée</span>
                            <?php else: ?>
                                <span class="badge bg-secondary px-3 py-2">
                                    En attente
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-4">
                            <strong>Date</strong>
                            <p class="mb-0 text-muted"><?= date('d M Y H:i', strtotime($order['date_created_gmt'])) ?></p>
                        </div>

                        <div class="col-md-4">
                            <strong>Total</strong>
                            <p class="mb-0 text-muted"><?= htmlspecialchars($order['total_amount']) ?> €</p>
                        </div>

                        <div class="col-md-4">
                            <strong>Moyen de paiement</strong>
                            <p class="mb-0 text-muted">Carte bancaire</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Products list -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <strong>Produits commandés</strong>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produit</th>
                                    <th class="text-center">Quantité</th>
                                    <th class="text-end">Prix unitaire</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <!-- Products list  -->
                            <tbody>
                              <?php foreach ($products as $product): ?>
                              <tr>
                                  <td><?= htmlspecialchars($product['product_name']) ?></td>
                                  <td class="text-center"><?= (int)$product['product_qty'] ?></td>
                                  <td class="text-end"><?= htmlspecialchars($order['total_amount']) ?> €</td>
                                  <td class="text-end"><?= htmlspecialchars($order['total_amount']) ?> €</td>
                              </tr>
                              <?php endforeach; ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>

            <!-- Order total summary -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">

                    <div class="d-flex justify-content-between mb-2">
                        <span>Sous-total</span>
                        <span><?= htmlspecialchars($order['total_amount']) ?> €</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Frais de livraison</span>
                        <span>0,00 €</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total payé</span>
                        <span><?= htmlspecialchars($order['total_amount']) ?> €</span>
                    </div>

                </div>
            </div>

            <!-- Actions -->
            <div class="d-flex">
                <a href="index.php" class="btn btn-outline-secondary" style="background-color:#22C55E !important; border-color:#22C55E!important; color:#fff!important">
                    ← Retour aux commandes
                </a>

                <!-- <button class="btn btn-primary">
                    Télécharger la facture
                </button> -->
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