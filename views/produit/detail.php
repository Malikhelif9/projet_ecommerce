<?php require "../views/layout.php"; ?>

<div class="card" style="max-width:900px;margin:18px auto;">
	<h2><?= htmlspecialchars(fixStr($produit["nom"]), ENT_QUOTES, 'UTF-8') ?></h2>
	<p style="color:var(--muted)"><?= nl2br(htmlspecialchars(fixStr($produit["description"]), ENT_QUOTES, 'UTF-8')) ?></p>
	<p class="price" style="font-size:1.3rem;margin-top:8px"><?= number_format($produit["prix"],2,',',' ') ?> €</p>
	<a class="btn" href="index.php?page=ajout-panier&id=<?= $produit['id'] ?>">Ajouter au panier</a>
</div>
