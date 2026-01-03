<?php
class Utilisateur {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function login($email) {
        return $this->getByEmail($email);
    }

    public function register($data) {

        $stmt = $this->pdo->prepare("
            INSERT INTO utilisateur 
            (nom, prenom, adresse, ville, code_postal, role, email, mot_de_passe) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            $data["nom"],
            $data["prenom"],
            $data["adresse"],
            $data["ville"],
            $data["code_postal"],
            "client",
            $data["email"],
            password_hash($data["password"], PASSWORD_DEFAULT)
        ]);
    }
}
