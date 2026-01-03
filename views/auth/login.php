<?php require "../views/layout.php"; ?>

<div class="card" style="max-width:420px;margin:20px auto">
    <h2>Connexion</h2>

    <?php if (isset($error)): ?>
        <div class="notice error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" class="form" autocomplete="on">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" placeholder="Email" required autocomplete="username" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';?>">

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" placeholder="" required autocomplete="current-password" />

        <div style="margin-top:8px">
            <label style="font-weight:normal"><input type="checkbox" id="show-password-toggle"> Afficher le mot de passe</label>
        </div>

        <button type="submit" class="btn">Connexion</button>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
    var cb = document.getElementById('show-password-toggle');
    var pwd = document.getElementById('password');
    if (cb && pwd) {
        cb.addEventListener('change', function(){
            pwd.type = this.checked ? 'text' : 'password';
        });
    }
});
</script>
