<?php
session_start();

define("BASE_PATH", dirname(__DIR__));
require_once BASE_PATH . "/config/database.php";
require_once BASE_PATH . "/models/Utilisateur.php";
require_once BASE_PATH . "/controllers/ProduitController.php";



function controller($file) { require_once "../controllers/" . $file; }

$page = $_GET["page"] ?? "home";

switch ($page) {

    case "produits":
        controller("ProduitController.php");
        (new ProduitController($pdo))->liste();
        break;

    case "produit":
        controller("ProduitController.php");
        (new ProduitController($pdo))->detail($_GET["id"]);
        break;

    case "panier":
        controller("PanierController.php");
        (new PanierController($pdo))->index();
        break;

    case "ajout-panier":
        controller("PanierController.php");
        (new PanierController($pdo))->ajouter($_GET["id"]);
        break;

    case "retirer-panier":
        controller("PanierController.php");
        (new PanierController($pdo))->retirer($_GET["id"]);
        break;

    case "supprimer-panier":
        controller("PanierController.php");
        (new PanierController($pdo))->supprimer($_GET["id"]);
        break;


    case "login":
        controller("AuthController.php");
        (new AuthController($pdo))->login();
        break;

    case "register":
        controller("AuthController.php");
        (new AuthController($pdo))->register();
        break;

    case "logout":
        session_destroy();
        header("Location: index.php");
        break;

    case "valider-commande":
        controller("CommandeController.php");
        (new CommandeController($pdo))->valider();
        break;

    default:
        require "../views/layout.php";
        break;
}
