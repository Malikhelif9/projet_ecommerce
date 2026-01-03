<?php

require_once "../models/Produit.php";

class ProduitController {

    private $produit;

    public function __construct($pdo) {
        $this->produit = new Produit($pdo);
    }

    public function liste() {
        $raw = $this->produit->getCategoriesWithProducts();

        // Merge categories that have the same name (avoid duplicate sections)
        // Normalize whitespace, NBSP and zero-width spaces when computing the key
        $map = [];
        foreach ($raw as $c) {
            $rawName = $c['nom'] ?? '';
            // Replace all Unicode separator characters (including NBSP) and
            // zero-width spaces with a single regular space, then collapse spaces
            $norm = preg_replace('/[\p{Z}\x{200B}]+/u', ' ', $rawName);
            $norm = preg_replace('/\s+/u', ' ', $norm);
            $nameKey = mb_strtolower(trim($norm));

            if (!isset($map[$nameKey])) {
                $map[$nameKey] = [
                    'nom' => trim($norm) === '' ? $rawName : trim($norm),
                    'produits' => [],
                ];
            }

            if (!empty($c['produits'])) {
                foreach ($c['produits'] as $p) {
                    $map[$nameKey]['produits'][] = $p;
                }
            }
        }

        // Normalize products list (remove duplicates by id)
        $categories = [];
        foreach ($map as $group) {
            $seen = [];
            $unique = [];
            foreach ($group['produits'] as $p) {
                if (!isset($seen[$p['id']])) {
                    $seen[$p['id']] = true;
                    $unique[] = $p;
                }
            }
            $categories[] = ['nom' => $group['nom'], 'produits' => $unique];
        }

        require "../views/produit/liste.php";
    }

    public function detail($id) {
        $produit = $this->produit->getById($id);
        require "../views/produit/detail.php";
    }
}
