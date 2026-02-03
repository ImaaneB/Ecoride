<?php
require_once __DIR__ . '/../src/controllers/CovoiturageController.php';

if (!isset($_GET['id'])) {
    header("Location: covoiturages.php");
    exit;
}

$controller = new CovoiturageController();
$trajet = $controller->show((int) $_GET['id']);

if (!$trajet) {
    header("Location: covoiturages.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Détail du covoiturage</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<main class="container my-5" style="max-width:700px;">
  <h2 class="text-center text-success mb-4">
    <?= htmlspecialchars($trajet['ville_depart']) ?>
    →
    <?= htmlspecialchars($trajet['ville_arrivee']) ?>
  </h2>

  <div class="card shadow-sm">
    <div class="card-body">

      <p><strong>👤 Chauffeur :</strong> <?= htmlspecialchars($trajet['pseudo']) ?></p>

      <p><strong>📅 Date :</strong> <?= $trajet['date_depart'] ?> à <?= $trajet['heure_depart'] ?></p>

      <p><strong>💳 Prix :</strong> <?= (int) $trajet['prix'] ?> crédits</p>

      <p><strong>🪑 Places restantes :</strong> <?= (int) $trajet['places'] ?></p>

      <p>
        <strong>🌱 Écologie :</strong>
        <?php if ($trajet['electrique']) : ?>
          Véhicule électrique
        <?php else : ?>
          Véhicule thermique
        <?php endif; ?>
      </p>

      <a href="covoiturages.php" class="btn btn-outline-secondary mt-3">
        ← Retour aux covoiturages
      </a>

    </div>
  </div>
</main>

</body>
</html>


