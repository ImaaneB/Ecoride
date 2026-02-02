<?php
require_once __DIR__ . '/../src/controllers/AuthController.php';

$controller = new AuthController();
$error = $controller->login();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>EcoRide - Connexion</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- CSS -->
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<main class="container my-5" style="max-width: 450px;">
  <h2 class="text-center text-success mb-4">Connexion</h2>

  <?php if (!empty($error)) : ?>
    <div class="alert alert-danger">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <form method="POST">

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Mot de passe</label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <button class="btn btn-success w-100">Se connecter</button>
  </form>

</main>

<footer class="bg-light text-center py-3 mt-5">
  <p class="mb-0">contact@ecoride.fr | Mentions légales</p>
</footer>

</body>
</html>
