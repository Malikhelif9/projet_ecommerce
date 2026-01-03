<?php

class Produit {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        return $this->pdo->query("SELECT * FROM produit")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoriesWithProducts() {
        $cats = $this->pdo->query("SELECT * FROM categorie ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($cats as &$c) {
            $stmt = $this->pdo->prepare("SELECT * FROM produit WHERE categorie_id = ?");
            $stmt->execute([$c['id']]);
            $c['produits'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return $cats;
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM produit WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
