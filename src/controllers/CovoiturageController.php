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


}
