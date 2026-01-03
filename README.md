<<<<<<< HEAD
# projet_ecommerce
=======
# Projet E-Commerce (PHP Vanilla)

Ce projet est un mini-site e-commerce réalisé en PHP pur (sans framework) avec une base de données MySQL. Il respecte le cahier des charges du TP : pages produits, détail produit, panier, authentification, passage de commande et un bonus possible (historique commandes).

---

## Structure du projet

- `public/` : point d'entrée (fichier `index.php`) et assets (`css/`).
- `controllers/` : contrôleurs (ProduitController, PanierController, AuthController, CommandeController).
- `models/` : modèles d'accès aux données (Produit.php, Utilisateur.php, Commande.php).
- `views/` : templates / vues (layout + pages : produit, panier, auth, commande).
- `config/` : configuration (connexion PDO) — `database.php`.
- `scripts/` : scripts utilitaires (ex : `cleanup_categories.php`).
- `schema.sql` : script de création de la base de données.
- `fixtures.sql` : données d'exemple / jeu de test.
- `backup_ecommerce_mvc.sql` : dump de sauvegarde (optionnel).

---

# Projet E-Commerce (PHP Vanilla)

Ce projet est un mini-site e-commerce réalisé en PHP pur (sans framework) avec une base de données MySQL. Il respecte le cahier des charges du TP : pages produits, détail produit, panier, authentification, passage de commande et un bonus possible (historique commandes).

---

## Structure du projet

- `public/` : point d'entrée (fichier `index.php`) et assets (`css/`).
- `controllers/` : contrôleurs (ProduitController, PanierController, AuthController, CommandeController).
- `models/` : modèles d'accès aux données (Produit.php, Utilisateur.php, Commande.php).
- `views/` : templates / vues (layout + pages : produit, panier, auth, commande).
- `config/` : configuration (connexion PDO) — `database.php`.
- `scripts/` : scripts utilitaires (ex : `cleanup_categories.php`).
- `schema.sql` : script de création de la base de données.
- `fixtures.sql` : données d'exemple / jeu de test.
- `backup_ecommerce_mvc.sql` : dump de sauvegarde (optionnel).

---

## Installation (local avec XAMPP)

1. Placer le dossier `ecommerce-php` dans le répertoire `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL via le panneau XAMPP.
3. Créer la base de données et importer le schéma + fixtures.

   Ouvrir PowerShell et exécuter (exemples) :

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -p < schema.sql
C:\xampp\mysql\bin\mysql.exe -u root -p ecommerce_mvc < fixtures.sql
# si le mot de passe root est vide, appuyez juste sur Entrée lorsque demandé
```

4. Vérifier `config/database.php` si les identifiants MySQL diffèrent (hôte, utilisateur, mot de passe, nom de base).

5. Ouvrir le site dans le navigateur :

```
http://localhost/ecommerce-php/public/index.php
```

---

## Comptes de test fournis (fixtures)

- Super admin : `superadmin@mail.com` / `mdp123`
- Admin : `admin@mail.com` / `password`
- Utilisateurs clients :
  - `john@mail.com` / `12345`
  - `anna@mail.com` / `12345`
  - `marc@mail.com` / `12345`

Utilisez ces comptes pour tester l'inscription, la connexion et le passage de commande.

---

## Points techniques & changements importants

- Connexion PDO configurée dans `config/database.php` (charset `utf8mb4`).
- Les catégories sont regroupées côté serveur par nom normalisé (pour éviter sections dupliquées causées par variations invisibles dans la DB).
- Les vues utilisent une fonction `fixStr()` (dans `views/layout.php`) qui tente de normaliser les encodages mal formés provenant de la base de données.
- Le panier est géré via la session (`$_SESSION['panier']`) ; actions disponibles : ajouter (`?page=ajout-panier&id=`), retirer (`?page=retirer-panier&id=`), supprimer (`?page=supprimer-panier&id=`).
- Script utilitaire : `scripts/cleanup_categories.php` (permets de fusionner et supprimer doublons de catégories dans la base — à lancer manuellement après backup).

---

## Tests et vérifications recommandés

1. Importer `schema.sql` puis `fixtures.sql`.
2. Ouvrir la page produits, vérifier qu'il n'y a pas de sections de catégories dupliquées.
3. S'inscrire / se connecter (testez les comptes fournis).
4. Ajouter des produits au panier, tester `+` et `-`, puis finaliser la commande.

---

## Nettoyage / debug

- Les scripts de debug (anciens tests) ont été regroupés / nettoyés ; un script de nettoyage de catégories est disponible dans `scripts/`.
- Avant d'exécuter des scripts qui modifient la base, faites un dump :

```powershell
C:\xampp\mysql\bin\mysqldump.exe -u root ecommerce_mvc > "C:\xampp\htdocs\ecommerce-php\backup_before_changes.sql"
```

---

Si tu veux que j'organise davantage (ex : déplacer les vues publiques dans `public/views`, ajouter tests unitaires simples, ou convertir certaines actions vers AJAX), dis‑le et je m'en occupe.

Bonne chance pour la remise du TP !
