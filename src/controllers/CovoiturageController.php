<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Covoiturage.php';

class CovoiturageController
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    /**
     * Enregistrer un trajet
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Sécurité minimale
            if (!isset($_SESSION['user'])) {
                return false;
            }

            $data = [
                'user_id'       => $_SESSION['user']['id'],
                'ville_depart'  => trim($_POST['ville_depart']),
                'ville_arrivee' => trim($_POST['ville_arrivee']),
                'date_depart'   => $_POST['date_depart'],
                'heure_depart'  => $_POST['heure_depart'],
                'prix'          => (int) $_POST['prix'],
                'places'        => (int) $_POST['places'],
                'electrique'    => isset($_POST['electrique']) ? 1 : 0
            ];

            $model = new Covoiturage($this->pdo);
            return $model->create($data);
        }

        return false;
    }

    public function index()
{
    $model = new Covoiturage($this->pdo);
    return $model->getAll();
}

public function show($id)
{
    $model = new Covoiturage($this->pdo);
    return $model->getById($id);
}

public function filter()
{
    $filters = [
        'prix_max'   => $_GET['prix_max'] ?? null,
        'places_min' => $_GET['places_min'] ?? null,
        'electrique' => isset($_GET['electrique']) ? 1 : null
    ];

    $model = new Covoiturage($this->pdo);
    return $model->filter($filters);
}
public function participer($id)
{
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }

    $userId = $_SESSION['user']['id'];

    $trajetModel = new Covoiturage($this->pdo);
    $price = $trajetModel->getPrice($id);

    if (!$price) {
        return "indisponible";
    }

    require_once __DIR__ . '/../models/User.php';
    $userModel = new User($this->pdo);

    if (!$userModel->hasCredits($userId, $price)) {
        return "credits";
    }

    try {
        $this->pdo->beginTransaction();

        $trajetModel->decrementPlaces($id);
        $userModel->removeCredits($userId, $price);

        $stmt = $this->pdo->prepare(
            "INSERT INTO participations (user_id, covoiturage_id)
             VALUES (:user, :trajet)"
        );
        $stmt->execute([
            'user' => $userId,
            'trajet' => $id
        ]);

        $this->pdo->commit();
        return "ok";

    } catch (Exception $e) {
        $this->pdo->rollBack();
        return "error";
    }
}
public function historique($userId)
{
    $model = new Covoiturage($this->pdo);

    return [
        'chauffeur' => $model->getByDriver($userId),
        'passager'  => $model->getByPassenger($userId)
    ];
}



}
