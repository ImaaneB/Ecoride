<?php
session_start();

require_once __DIR__ . '/../src/controllers/CovoiturageController.php';

// Vérification de l'ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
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

      <p>
        <strong>👤 Chauffeur :</strong>
        <?= htmlspecialchars($trajet['pseudo']) ?>
      </p>

      <p>
        <strong>📅 Date :</strong>
        <?= htmlspecialchars($trajet['date_depart']) ?>
        à
        <?= htmlspecialchars($trajet['heure_depart']) ?>
      </p>

      <p>
        <strong>💳 Prix :</strong>
        <?= (int) $trajet['prix'] ?> crédits
      </p>

      <p>
        <strong>🪑 Places restantes :</strong>
        <?= (int) $trajet['places'] ?>
      </p>

      <p>
        <strong>🌱 Écologie :</strong>
        <?= $trajet['electrique'] ? 'Véhicule électrique' : 'Véhicule thermique' ?>
      </p>

      <!-- BOUTON PARTICIPER -->
      <?php if (isset($_SESSION['user'])) : ?>

        <?php if ($trajet['places'] > 0) : ?>
          <a href="participer.php?id=<?= $trajet['id'] ?>"
             class="btn btn-success w-100 mt-3">
            Participer au covoiturage
          </a>
        <?php else : ?>
          <div class="alert alert-warning mt-3 text-center">
            Plus de place disponible
          </div>
        <?php endif; ?>

      <?php else : ?>
        <a href="login.php"
           class="btn btn-warning w-100 mt-3">
          Se connecter pour participer
        </a>
      <?php endif; ?>

      <a href="covoiturages.php"
         class="btn btn-outline-secondary w-100 mt-3">
        ← Retour aux covoiturages
      </a>

    </div>
  </div>

</main>

</body>
</html>


