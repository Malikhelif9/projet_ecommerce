<?php

require_once "../models/Commande.php";
require_once "../models/Produit.php";

class CommandeController {

    private $commande;

    public function __construct($pdo) {
        $this->commande = new Commande($pdo);
    }

    public function valider() {

        if (!isset($_SESSION["user"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if (empty($_SESSION["panier"])) {
            die("Panier vide");
        }

        $this->commande->creerCommande($_SESSION["user"]["id"], $_SESSION["panier"]);

        $_SESSION["panier"] = [];

        require "../views/commande/merci.php";
    }
}
