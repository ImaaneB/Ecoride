<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/User.php";

class AuthController
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    /**
     * Inscription utilisateur
     */
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $pseudo   = trim($_POST['pseudo'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($pseudo) || empty($email) || empty($password)) {
                return "Tous les champs sont obligatoires.";
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return "Email invalide.";
            }

            if (strlen($password) < 6) {
                return "Le mot de passe doit contenir au moins 6 caractères.";
            }

            $user = new User($this->pdo);
            $result = $user->create($pseudo, $email, $password);

            if ($result === true) {
                header("Location: login.php");
                exit;
            }

            return $result;
        }

        return null;
    }

    /**
     * Connexion utilisateur (sera utilisée pour US 8)
     */
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                return "Tous les champs sont obligatoires.";
            }

            $userModel = new User($this->pdo);
            $user = $userModel->findByEmail($email);

            if (!$user || !password_verify($password, $user['password'])) {
                return "Email ou mot de passe incorrect.";
            }

            session_start();
            $_SESSION['user'] = [
                'id'      => $user['id'],
                'pseudo'  => $user['pseudo'],
                'email'   => $user['email'],
                'credits' => $user['credits'],
                'role'    => $user['role']
            ];

            header("Location: index.php");
            exit;
        }

        return null;
    }
}

