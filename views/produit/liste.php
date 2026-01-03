<?php require "../views/layout.php"; ?>

<h2>Nos produits</h2>

<?php foreach ($categories as $cat): ?>
    <section style="margin-bottom:18px">
        <h3><?= htmlspecialchars(fixStr($cat['nom']), ENT_QUOTES, 'UTF-8') ?></h3>

        <?php if (!empty($cat['produits'])): ?>
            <div class="product-grid">
                <?php foreach ($cat['produits'] as $p): ?>
                    <div class="product card">
                        <div class="title"><?= htmlspecialchars(fixStr($p['nom']), ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="price"><?= number_format($p['prix'],2,',',' ') ?> €</div>
                        <div style="margin-top:8px">
                            <a class="btn" href="index.php?page=produit&id=<?= $p['id'] ?>">Voir</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Exemples: affichés seulement si la catégorie est vide -->
        <?php if (empty($cat['produits'])): ?>
        <div style="margin-top:12px">
            <div class="card">
                <p style="color:var(--muted)">Exemples pour cette categorie :</p>
                <div class="product-grid">
                    <div class="product card">
                        <div class="title">Exemple Produit 1</div>
                        <div class="price">19,99 €</div>
                    </div>
                    <div class="product card">
                        <div class="title">Exemple Produit 2</div>
                        <div class="price">49,99 €</div>
                    </div>
                    <div class="product card">
                        <div class="title">Exemple Produit 3</div>
                        <div class="price">9,99 €</div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </section>
<?php endforeach; ?>
