<?php require "../views/layout.php"; ?>

<div class="card" style="max-width:520px;margin:20px auto">
    <h2>Inscription</h2>

    <?php if (isset($error)): ?>
        <div class="notice error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form" autocomplete="on">
        <label for="nom">Nom</label>
        <input id="nom" name="nom" placeholder="Nom" required>

        <label>Prénom</label>
        <input name="prenom" placeholder="Prénom" required>

        <label>Adresse</label>
        <input name="adresse" placeholder="Adresse" required>

        <label>Ville</label>
        <input name="ville" placeholder="Ville" required>

        <label>Code postal</label>
        <input name="code_postal" placeholder="Code postal" required>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" placeholder="Email" required autocomplete="username">

        <label for="password">Mot de passe</label>
        <input id="password" name="password" type="password" placeholder="Mot de passe" required autocomplete="new-password">

        <button class="btn">Inscription</button>
    </form>
</div>
