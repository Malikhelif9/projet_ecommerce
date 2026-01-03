<?php require "../views/layout.php"; ?>

<h2>Commande validée !</h2>

<p>Merci pour votre commande.</p>
<p>Numéro de commande : <strong><?php echo htmlspecialchars($numero ?? ''); ?></strong></p>

<a href="index.php?page=produits">Continuer les achats</a>
