<?php require "../views/layout.php"; ?>

<div class="card" style="max-width:900px;margin:18px auto">
    <h2>Mon panier</h2>

    <?php if (!isset($_SESSION["panier"]) || empty($_SESSION["panier"])): ?>
        <p>Panier vide.</p>
    <?php else: ?>

        <div class="cart-list">
            <?php foreach ($items as $it): ?>
                <div class="cart-row">
                    <div style="flex:1">
                        <div style="font-weight:600"><?php echo htmlspecialchars(fixStr($it['nom'])); ?></div>
                        <div style="color:var(--muted)">Prix unitaire: <?php echo number_format($it['prix'],2,',',' '); ?> €</div>
                    </div>

                    <div style="display:flex;align-items:center;gap:8px">
                        <a class="btn secondary" href="index.php?page=retirer-panier&id=<?php echo $it['id']; ?>">−</a>
                        <div>Quantité: <strong><?php echo (int)$it['quantite']; ?></strong></div>
                        <a class="btn" href="index.php?page=ajout-panier&id=<?php echo $it['id']; ?>">+</a>
                    </div>

                    <div style="width:140px;text-align:right">
                        <div>Sous-total:</div>
                        <div style="font-weight:600"><?php echo number_format($it['sous_total'],2,',',' '); ?> €</div>
                    </div>

                    <div style="padding-left:12px">
                        <a class="btn secondary" href="index.php?page=supprimer-panier&id=<?php echo $it['id']; ?>">Supprimer</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="margin-top:12px;text-align:right">
            <div style="font-size:1.1rem">Total: <strong><?php echo number_format($total,2,',',' '); ?> €</strong></div>
            <div style="margin-top:8px;text-align:left">
                <a class="btn" href="index.php?page=valider-commande">Valider la commande</a>
            </div>
        </div>

    <?php endif; ?>
</div>
