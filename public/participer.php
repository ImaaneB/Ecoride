<?php
session_start();
require_once __DIR__ . '/../src/controllers/CovoiturageController.php';

if (!isset($_GET['id'])) {
    header("Location: covoiturages.php");
    exit;
}

$controller = new CovoiturageController();
$result = $controller->participer((int) $_GET['id']);

switch ($result) {
    case "credits":
        echo "<p>❌ Crédits insuffisants</p>";
        break;

    case "indisponible":
        echo "<p>❌ Plus de place disponible</p>";
        break;

    case "error":
        echo "<p>❌ Erreur lors de la participation</p>";
        break;

    default:
        header("Location: covoiturages.php");
        exit;
}
