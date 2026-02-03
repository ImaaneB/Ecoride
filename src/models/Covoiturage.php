<?php

class Covoiturage
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($data)
    {
        $sql = "INSERT INTO covoiturages
        (user_id, ville_depart, ville_arrivee, date_depart, heure_depart, prix, places, electrique)
        VALUES
        (:user_id, :ville_depart, :ville_arrivee, :date_depart, :heure_depart, :prix, :places, :electrique)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'user_id'       => $data['user_id'],
            'ville_depart'  => $data['ville_depart'],
            'ville_arrivee' => $data['ville_arrivee'],
            'date_depart'   => $data['date_depart'],
            'heure_depart'  => $data['heure_depart'],
            'prix'          => $data['prix'],
            'places'        => $data['places'],
            'electrique'    => $data['electrique']
        ]);
    }
    
    public function getAll()
{
    $sql = "SELECT c.*, u.pseudo
            FROM covoiturages c
            JOIN users u ON c.user_id = u.id
            ORDER BY c.created_at DESC";

    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll();
}

public function getById($id)
{
    $sql = "SELECT c.*, u.pseudo
            FROM covoiturages c
            JOIN users u ON c.user_id = u.id
            WHERE c.id = :id";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetch();
}


}
