<!-- partial:../../partials/_sidebar.html -->
<aside class="mdc-drawer mdc-drawer--dismissible mdc-drawer--open">
  <div class="mdc-drawer__header">
    <a href="index.php" class="brand-logo">
      <img src="assets/images/logo.svg" alt="logo Flexifood">
    </a>
  </div>
  <div class="mdc-drawer__content">
    <div class="user-info">
      <p class="name" style="color:#0A0A0A !important"><?php echo $_SESSION['username'] ?></p>
      <p class="email" style="color:#22C55E !important">Tableau de bord</p>
    </div>
    <div class="mdc-list-group">
      <nav class="mdc-list mdc-drawer-menu">
        <div class="mdc-list-item mdc-drawer-item">
          <a class="mdc-drawer-link" style="color:#0A0A0A !important" href="index.php">
            <i class="material-icons mdc-list-item__start-detail mdc-drawer-item-icon" aria-hidden="true">grid_on</i>
            Mes Commandes
          </a>
        </div>

        <div class="mdc-list-item mdc-drawer-item">
          <a class="mdc-drawer-link" style="color:#0A0A0A !important" href="profile.php">
            <i class="material-icons mdc-list-item__start-detail mdc-drawer-item-icon" aria-hidden="true">account_circle</i>
            Mon profile
          </a>
        </div>

      </nav>
    </div>
    <div class="profile-actions">
      <a href="/user/logout.php" style="color:gray !important">Se déconnecter</a>
    </div>
    
  </div>
</aside>
<!-- partial -->