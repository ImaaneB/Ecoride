<?php
require_once __DIR__ . '/../src/controllers/CovoiturageController.php';

$controller = new CovoiturageController();
$covoiturages = $controller->index();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Covoiturages</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<main class="container my-5">
  <h2 class="text-center text-success mb-4">Covoiturages disponibles</h2>

  <?php if (empty($covoiturages)) : ?>
    <div class="alert alert-info text-center">
      Aucun covoiturage disponible pour le moment.
    </div>
  <?php else : ?>

    <div class="row g-4">
      <?php foreach ($covoiturages as $trajet) : ?>
        <div class="col-md-6 col-lg-4">
          <div class="card shadow-sm h-100">
            <div class="card-body">

              <h5 class="card-title">
                <?= htmlspecialchars($trajet['ville_depart']) ?>
                →
                <?= htmlspecialchars($trajet['ville_arrivee']) ?>
              </h5>

              <p class="mb-1">
                👤 Chauffeur : <strong><?= htmlspecialchars($trajet['pseudo']) ?></strong>
              </p>

              <p class="mb-1">
                📅 <?= $trajet['date_depart'] ?> à <?= $trajet['heure_depart'] ?>
              </p>

              <p class="mb-1">
                💳 Prix : <?= (int) $trajet['prix'] ?> crédits
              </p>

              <p class="mb-1">
                🪑 Places restantes : <?= (int) $trajet['places'] ?>
              </p>

              <?php if ($trajet['electrique']) : ?>
                <span class="badge bg-success">🌱 Écologique</span>
              <?php else : ?>
                <span class="badge bg-secondary">🚗 Classique</span>
              <?php endif; ?>

            </div>

            <div class="card-footer bg-white border-0">
              <a href="detail.php?id=<?= $trajet['id'] ?>" class="btn btn-outline-success w-100">
                Détail
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  <?php endif; ?>
</main>

</body>
</html>
