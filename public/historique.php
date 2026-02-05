<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../src/controllers/CovoiturageController.php';

$controller = new CovoiturageController();
$historique = $controller->historique($_SESSION['user']['id']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mon historique</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<main class="container my-5">

  <h2 class="text-center text-success mb-4">Mon historique</h2>

  <!-- TRAJETS EN TANT QUE CHAUFFEUR -->
  <h4 class="mb-3">🚗 Mes trajets publiés</h4>

  <?php if (empty($historique['chauffeur'])) : ?>
    <p>Aucun trajet publié.</p>
  <?php else : ?>
    <div class="row g-4 mb-5">
      <?php foreach ($historique['chauffeur'] as $trajet) : ?>
        <div class="col-md-6">
          <div class="card">
            <div class="card-body">
              <strong>
                <?= htmlspecialchars($trajet['ville_depart']) ?>
                →
                <?= htmlspecialchars($trajet['ville_arrivee']) ?>
              </strong>
              <p class="mb-1">
                📅 <?= $trajet['date_depart'] ?> à <?= $trajet['heure_depart'] ?>
              </p>
              <p class="mb-0">
                🪑 Places restantes : <?= $trajet['places'] ?>
              </p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- TRAJETS EN TANT QUE PASSAGER -->
  <h4 class="mb-3">🙋 Mes participations</h4>

  <?php if (empty($historique['passager'])) : ?>
    <p>Aucune participation enregistrée.</p>
  <?php else : ?>
    <div class="row g-4">
      <?php foreach ($historique['passager'] as $trajet) : ?>
        <div class="col-md-6">
          <div class="card">
            <div class="card-body">
              <strong>
                <?= htmlspecialchars($trajet['ville_depart']) ?>
                →
                <?= htmlspecialchars($trajet['ville_arrivee']) ?>
              </strong>
              <p class="mb-1">
                📅 <?= $trajet['date_depart'] ?> à <?= $trajet['heure_depart'] ?>
              </p>
              <p class="mb-0">
                💳 Prix : <?= $trajet['prix'] ?> crédits
              </p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</main>

</body>
</html>
