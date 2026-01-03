<?php

class PanierController {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;

        if (!isset($_SESSION["panier"])) {
            $_SESSION["panier"] = [];
        }
    }

    public function index() {

        $items = [];
        $total = 0;


        foreach ($_SESSION["panier"] as $productId => $quantity) {
            $stmt = $this->pdo->prepare("SELECT * FROM produit WHERE id = ?");
            $stmt->execute([$productId]);
            $produit = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($produit) {
                $produit["quantite"] = $quantity;
                $produit["sous_total"] = $produit["prix"] * $quantity;
                $total += $produit["sous_total"];
                $items[] = $produit;
            }
        }

        require "../views/panier/index.php";
    }


    public function ajouter($id) {
        if (!isset($_SESSION["panier"][$id])) {
            $_SESSION["panier"][$id] = 1;
        } else {
            $_SESSION["panier"][$id]++;
        }

        header("Location: index.php?page=panier");
    }

    public function retirer($id) {
        // decrease quantity by 1, remove if reaches zero
        if (isset($_SESSION["panier"][$id])) {
            if ($_SESSION["panier"][$id] > 1) {
                $_SESSION["panier"][$id]--;
            } else {
                unset($_SESSION["panier"][$id]);
            }
        }
        header("Location: index.php?page=panier");
    }

    public function supprimer($id) {
        if (isset($_SESSION["panier"][$id])) {
            unset($_SESSION["panier"][$id]);
        }

        header("Location: index.php?page=panier");
    }
}
