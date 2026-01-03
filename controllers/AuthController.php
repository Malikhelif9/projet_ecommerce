<?php

require_once "../models/Utilisateur.php";

class AuthController {

    private $user;

    public function __construct($pdo) {
        $this->user = new Utilisateur($pdo);
    }

    // Connexion
    public function login() {

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $user = $this->user->login($_POST["email"]);

            if ($user && password_verify($_POST["password"], $user["mot_de_passe"])) {
                $_SESSION["user"] = $user;
                header("Location: index.php");
                exit;
            }

            $error = "Identifiants invalides";
        }

        require "../views/auth/login.php";
    }

    // Inscription
    public function register() {

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            // Vérifier si l'email existe déjà
            $existingUser = $this->user->getByEmail($_POST["email"]);
            if ($existingUser) {
                $error = "Cet email est déjà utilisé";
            } else {
                $this->user->register($_POST);
                header("Location: index.php?page=login");
                exit;
            }
        }

        require "../views/auth/register.php";
    }
}
