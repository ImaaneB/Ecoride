<?php

class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Création d'un utilisateur
     */
    public function create($pseudo, $email, $password)
    {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (pseudo, email, password, credits)
                    VALUES (:pseudo, :email, :password, 20)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'pseudo'   => $pseudo,
                'email'    => $email,
                'password' => $hash
            ]);

            return true;

        } catch (PDOException $e) {

            // Email déjà utilisé
            if ($e->getCode() == 23000) {
                return "Cet email est déjà utilisé.";
            }

            return "Erreur lors de la création du compte.";
        }
    }

    /**
     * Récupération d'un utilisateur par email
     */
    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }
    public function hasCredits($userId, $price)
{
    $stmt = $this->pdo->prepare(
        "SELECT credits FROM users WHERE id = :id"
    );
    $stmt->execute(['id' => $userId]);
    return $stmt->fetchColumn() >= $price;
}

public function removeCredits($userId, $price)
{
    $stmt = $this->pdo->prepare(
        "UPDATE users SET credits = credits - :price
         WHERE id = :id"
    );
    return $stmt->execute([
        'price' => $price,
        'id' => $userId
    ]);
}

}
