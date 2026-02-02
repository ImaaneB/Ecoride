<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>EcoRide - Accueil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- CSS -->
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand logo-ecoride" href="index.php">
      <i class="bi bi-leaf-fill"></i> EcoRide
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="covoiturages.php">Covoiturages</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Connexion</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-content">
    <h1>Voyagez autrement</h1>
    <p>Le covoiturage écologique et économique</p>
  </div>
</section>

<!-- RECHERCHE -->
<section class="container my-5">
  <div class="card p-4 shadow-sm">
    <form class="row g-3">
      <div class="col-12 col-md-4">
        <input type="text" class="form-control" placeholder="Ville de départ">
      </div>
      <div class="col-12 col-md-4">
        <input type="text" class="form-control" placeholder="Ville d’arrivée">
      </div>
      <div class="col-12 col-md-2">
        <input type="date" class="form-control">
      </div>
      <div class="col-12 col-md-2 d-grid">
        <button class="btn btn-success btn-lg">Rechercher</button>
      </div>
    </form>
  </div>
</section>

<footer class="bg-light text-center py-3">
  <p class="mb-0">contact@ecoride.fr | Mentions légales</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

