<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>EcoRide - Détail</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<main class="container my-5">

  <a href="covoiturages.php" class="btn btn-link mb-3">← Retour</a>

  <h2 class="text-success mb-4">Détail de covoiturage</h2>

  <!-- INFOS TRAJET -->
  <div class="card p-4 shadow-sm mb-4">
    <h5>Anne ⭐⭐⭐⭐☆</h5>
    <p>
      Paris → Lyon<br>
      Départ : Paris 08:00<br>
      Arrivée : Lyon 12:00<br>
      Places restantes : 2<br>
      Prix : 15 €<br>
      Voyage écologique : Oui ✅
    </p>

    <button class="btn btn-success btn-lg">Réserver ma place</button>
  </div>

  <!-- CONTACT -->
  <div class="card p-4 shadow-sm">
    <h5>Infos et Contacts</h5>
    <p>
      📞 Téléphone : 0687432415<br>
      📧 Email : anne.ecolo@gmail.com
    </p>
  </div>

</main>

<footer class="bg-light text-center py-3">
  <p class="mb-0">contact@ecoride.fr | Mentions légales</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

