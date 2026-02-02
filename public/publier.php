<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Publier un trajet</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<main class="container my-5" style="max-width:600px;">
  <h2 class="text-center text-success mb-4">Publier un trajet</h2>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Ville de départ</label>
      <input type="text" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Ville d’arrivée</label>
      <input type="text" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Date de départ</label>
      <input type="date" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Heure de départ</label>
      <input type="time" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Prix (crédits)</label>
      <input type="number" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Places disponibles</label>
      <input type="number" class="form-control" required>
    </div>

    <div class="form-check mb-4">
      <input class="form-check-input" type="checkbox" id="eco">
      <label class="form-check-label" for="eco">
        Véhicule électrique 🌱
      </label>
    </div>

    <button class="btn btn-success w-100">Publier</button>
  </form>
</main>

</body>
</html>
