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

public function filter($filters)
{
    $sql = "SELECT c.*, u.pseudo
            FROM covoiturages c
            JOIN users u ON c.user_id = u.id
            WHERE 1=1";

    $params = [];

    if (!empty($filters['prix_max'])) {
        $sql .= " AND c.prix <= :prix_max";
        $params['prix_max'] = $filters['prix_max'];
    }

    if (!empty($filters['places_min'])) {
        $sql .= " AND c.places >= :places_min";
        $params['places_min'] = $filters['places_min'];
    }

    if (!empty($filters['electrique'])) {
        $sql .= " AND c.electrique = 1";
    }

    $sql .= " ORDER BY c.created_at DESC";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
public function getPrice($id)
{
    $stmt = $this->pdo->prepare(
        "SELECT prix FROM covoiturages WHERE id = :id AND places > 0"
    );
    $stmt->execute(['id' => $id]);
    return $stmt->fetchColumn();
}

public function decrementPlaces($id)
{
    $stmt = $this->pdo->prepare(
        "UPDATE covoiturages SET places = places - 1
         WHERE id = :id AND places > 0"
    );
    return $stmt->execute(['id' => $id]);
}

// Trajets publiés par l'utilisateur (chauffeur)
public function getByDriver($userId)
{
    $stmt = $this->pdo->prepare(
        "SELECT * FROM covoiturages
         WHERE user_id = :id
         ORDER BY created_at DESC"
    );
    $stmt->execute(['id' => $userId]);
    return $stmt->fetchAll();
}

// Trajets auxquels l'utilisateur participe (passager)
public function getByPassenger($userId)
{
    $stmt = $this->pdo->prepare(
        "SELECT c.*
         FROM covoiturages c
         JOIN participations p ON c.id = p.covoiturage_id
         WHERE p.user_id = :id
         ORDER BY p.created_at DESC"
    );
    $stmt->execute(['id' => $userId]);
    return $stmt->fetchAll();
}


}
