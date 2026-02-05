<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">

    <!-- LOGO -->
    <a class="navbar-brand logo-ecoride d-flex align-items-center" href="index.php">
      <i class="bi bi-leaf-fill me-2"></i>
      <span>EcoRide</span>
    </a>

    <!-- TOGGLER -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarEcoRide">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarEcoRide">

      <!-- MENU -->
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="covoiturages.php">Covoiturages</a></li>
        <li class="nav-item"><a class="nav-link" href="publier.php">Publier un trajet</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="historique.php">Mon historique</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>

      </ul>

      <!-- ZONE UTILISATEUR -->
      <div class="d-flex align-items-center gap-3">

        <?php if (isset($_SESSION['user'])) : ?>

          <!-- Infos utilisateur -->
          <span class="fw-semibold">
            👤 <?= htmlspecialchars($_SESSION['user']['pseudo']) ?>
          </span>

          <span class="badge bg-success">
            💳 <?= (int) $_SESSION['user']['credits'] ?> crédits
          </span>

          <a href="logout.php" class="btn btn-outline-danger btn-sm">
            Déconnexion
          </a>

        <?php else : ?>

          <a href="login.php" class="btn btn-outline-success btn-sm">
            Connexion
          </a>
          <a href="register.php" class="btn btn-success btn-sm">
            Inscription
          </a>

        <?php endif; ?>

      </div>

    </div>
  </div>
</nav>
