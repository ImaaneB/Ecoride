<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact – EcoRide</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<main class="container my-5" style="max-width:600px;">
    <h2 class="text-center text-success mb-4">Contactez-nous 🌱</h2>

    <p class="text-center mb-4">
        Une question, une remarque ou un problème ?  
        N’hésitez pas à nous contacter via le formulaire ci-dessous.
    </p>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" class="form-control" placeholder="Votre nom" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Adresse email</label>
            <input type="email" class="form-control" placeholder="votre@email.com" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Sujet</label>
            <input type="text" class="form-control" placeholder="Sujet de votre message" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea class="form-control" rows="5" placeholder="Votre message..." required></textarea>
        </div>

        <button type="submit" class="btn btn-success w-100">
            Envoyer le message
        </button>
    </form>

    <div class="alert alert-info mt-4">
        📩 Ce formulaire est informatif.  
        L’envoi de messages sera implémenté dans une version ultérieure.
    </div>
</main>

</body>
</html>
