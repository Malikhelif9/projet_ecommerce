<?php

class Commande {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function creerCommande($userId, $panier) {

        // créer la commande
        $stmt = $this->pdo->prepare("
            INSERT INTO commande (numero_commande, utilisateur_id, total, adresse_livraison, ville_livraison, code_postal_livraison, date_commande)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");

        $numero = uniqid("CMD-");

        $total = 0;
        foreach ($panier as $id => $qte) {
            $p = $this->pdo->query("SELECT prix FROM produit WHERE id=$id")->fetch();
            $total += $p["prix"] * $qte;
        }

        // Récupérer l'adresse de l'utilisateur
        $userStmt = $this->pdo->query("SELECT adresse, ville, code_postal FROM utilisateur WHERE id=$userId");
        $user = $userStmt->fetch();

        $stmt->execute([$numero, $userId, $total, $user["adresse"], $user["ville"], $user["code_postal"]]);

        $commandeId = $this->pdo->lastInsertId();

        // lignes de commande
        foreach ($panier as $id => $qte) {

            $p = $this->pdo->query("SELECT prix FROM produit WHERE id=$id")->fetch();

            $stmt = $this->pdo->prepare("
                INSERT INTO ligne_commande (commande_id, produit_id, quantite, prix_unitaire, sous_total)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $commandeId,
                $id,
                $qte,
                $p["prix"],
                $p["prix"] * $qte
            ]);
        }
    }
}
