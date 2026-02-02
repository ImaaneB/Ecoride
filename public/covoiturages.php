<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>EcoRide - Covoiturages</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<main class="container my-5">

  <div class="row">

    <!-- FILTRES -->
    <aside class="col-12 col-md-4 mb-4">
      <div class="card p-3 shadow-sm">
        <h5 class="mb-3 text-success">Filtres</h5>

        <div class="mb-3">
          <label class="form-label">Prix max</label>
          <input type="number" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">Durée max</label>
          <input type="number" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">Note minimale</label>
          <select class="form-select">
            <option>3 ⭐</option>
            <option>4 ⭐</option>
            <option>5 ⭐</option>
          </select>
        </div>

        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox">
          <label class="form-check-label">Voyage écologique</label>
        </div>
      </div>
    </aside>

    <!-- LISTE TRAJETS -->
    <section class="col-12 col-md-8">

      <!-- Trajet 1 -->
      <div class="card p-3 mb-4 shadow-sm">
        <div class="d-flex align-items-center mb-2">
          <strong>Anna</strong>
          <span class="ms-2 text-warning">★★★★☆</span>
        </div>

        <p>
          Départ : Paris 08:00<br>
          Arrivée : Lyon 12:00<br>
          Places restantes : 2<br>
          Prix : 15 €
        </p>

        <a href="detail.php" class="btn btn-success btn-sm">Détail</a>
      </div>

      <!-- Trajet 2 -->
      <div class="card p-3 shadow-sm">
        <div class="d-flex align-items-center mb-2">
          <strong>Thomas</strong>
          <span class="ms-2 text-warning">★★★★★</span>
        </div>

        <p>
          Départ : Marseille 00:00<br>
          Arrivée : Paris 04:00<br>
          Places restantes : 1<br>
          Prix : 20 €
        </p>

        <a href="detail.php" class="btn btn-success btn-sm">Détail</a>
      </div>

    </section>

  </div>

</main>

<footer class="bg-light text-center py-3">
  <p class="mb-0">contact@ecoride.fr | Mentions légales</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
