<?php
  require_once 'orders.php';
  require_once 'stats.php';
?>

<!-- Statistics card  -->
<div class="mdc-layout-grid__inner mb-4">
  <!-- Total Orders  -->
  <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-3-desktop mdc-layout-grid__cell--span-4-tablet">
    <div class="mdc-card info-card info-card--primary">
      <div class="card-inner">
        <h5 class="card-title">Nombre Totale</h5>
        <h5 class="font-weight-light pb-2 mb-1 border-bottom"><?= $totalOrders ?></h5>
        <p class="tx-12 text-muted">Achat(s) effectué(s)</p>
        <div class="card-icon-wrapper">
          <i class="material-icons">dvr</i>
        </div>
      </div>
    </div>
  </div>

  <!-- Total Amount  -->
  <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-3-desktop mdc-layout-grid__cell--span-4-tablet">
    <div class="mdc-card info-card info-card--primary">
      <div class="card-inner">
        <h5 class="card-title">Montant Dépensé</h5>
        <h5 class="font-weight-light pb-2 mb-1 border-bottom"><?= number_format($totalSpent, 2) ?> €</h5>
        <p class="tx-12 text-muted">Dépensé en 2025</p>
        <div class="card-icon-wrapper">
          <i class="material-icons">attach_money</i>
        </div>
      </div>
    </div>
  </div>

  <!-- Successful Orders  -->
  <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-3-desktop mdc-layout-grid__cell--span-4-tablet">
    <div class="mdc-card info-card info-card--primary">
      <div class="card-inner">
        <h5 class="card-title">Achat Validé</h5>
        <h5 class="font-weight-light pb-2 mb-1 border-bottom"><?= $paidOrders ?></h5>
        <p class="tx-12 text-muted"><?= ($paidOrders / $totalOrders) * 100 ?>% des commandes</p>
        <div class="card-icon-wrapper">
          <i class="material-icons">check</i>
        </div>
      </div>
    </div>
  </div>

  <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-3-desktop mdc-layout-grid__cell--span-4-tablet">
    <div class="mdc-card info-card info-card--primary">
      <div class="card-inner">
        <h5 class="card-title">Achat Abandonné</h5>
        <h5 class="font-weight-light pb-2 mb-1 border-bottom"><?= $abandonedOrders ?></h5>
        <p class="tx-12 text-muted"><?= ($abandonedOrders / $totalOrders) * 100 ?>% des commandes</p>
        <div class="card-icon-wrapper">
          <i class="material-icons">close</i>
        </div>
      </div>
    </div>
  </div>
  
</div>



<!-- Table of checks list to inject list of orders -->
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Réf</th>
            <th>Type de box</th>
            <th>Qté</th>
            <th>Montant</th>
            <th>Statut</th>
            <th>Effectué le</th>
          </tr>
        </thead>
          <tbody>

          <?php if (!empty($orders)): ?>
              <?php foreach ($orders as $index => $order): ?>

                  <tr onclick="window.location='view.php?order_id=<?= (int)$order['order_id'] ?>'" style="cursor: pointer;">
                      <!-- Loop index -->
                      <td><?= $index + 1 ?></td>

                      <!-- Order reference -->
                      <td><?= htmlspecialchars($order['transaction_id']) ?></td>

                      <!-- Product name -->
                      <td><?= htmlspecialchars($order['product_name']) ?></td>

                      <!-- Quantity bought -->
                      <td><?= (int) $order['product_qty'] ?></td>

                      <!-- Order amount -->
                      <td><?= htmlspecialchars($order['total_amount']) ?> €</td>
                      
                      <!-- Order status -->
                      <td>
                          <?php if ($order['total_amount'] > 0): ?>
                              <span class="badge bg-success">Payé</span>
                          <?php elseif ($order['total_amount'] === 0): ?>
                              <span class="badge bg-warning text-dark">Abandonné</span>
                          <?php else: ?>
                              <span class="badge bg-secondary">En attente
                          <?php endif; ?>
                      </td>

                      <!-- Transaction date -->
                      <td><?= htmlspecialchars($order['date_created_gmt']) ?></td>
                  </tr>

              <?php endforeach; ?>

          <?php else: ?>

              <tr>
                  <td colspan="7" class="text-center text-muted">
                      Aucune commande pour le moment. Lancez une nouvelle commande sur flexifood.fr
                  </td>
              </tr>

          <?php endif; ?>

          </tbody>

      </table>

      <!-- Pagination  -->
      

    </div>
  </div>
</div>



