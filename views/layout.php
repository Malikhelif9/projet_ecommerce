<!DOCTYPE html>
<?php
// helper to fix encoding issues coming from DB (try convert Windows-1252 -> UTF-8)
if (!function_exists('fixStr')) {
    function fixStr($s) {
        if ($s === null) return '';
        if (!function_exists('mb_detect_encoding')) {
            // fallback simple replace for common broken characters
            $replacements = ["Ã©" => 'e', "Ã¨" => 'e', "Ã" => 'e', "Ãª" => 'e'];
            $s = strtr($s, $replacements);
            // also replace remaining accented bytes by simple letters
            $map = [
                'à'=>'a','á'=>'a','â'=>'a','ã'=>'a','ä'=>'a','å'=>'a',
                'è'=>'e','é'=>'e','ê'=>'e','ë'=>'e',
                'ì'=>'i','í'=>'i','î'=>'i','ï'=>'i',
                'ò'=>'o','ó'=>'o','ô'=>'o','õ'=>'o','ö'=>'o',
                'ù'=>'u','ú'=>'u','û'=>'u','ü'=>'u',
                'ç'=>'c','Ç'=>'C','ÿ'=>'y','Ý'=>'Y'
            ];
            return strtr($s, $map);
        }
        $enc = mb_detect_encoding($s, ['UTF-8','ISO-8859-1','Windows-1252'], true);
        if ($enc !== 'UTF-8') {
            $s = mb_convert_encoding($s, 'UTF-8', $enc ?: 'Windows-1252');
        }
        // normalize common accented letters to unaccented equivalents
        $map = [
            'À'=>'A','Á'=>'A','Â'=>'A','Ã'=>'A','Ä'=>'A','Å'=>'A',
            'à'=>'a','á'=>'a','â'=>'a','ã'=>'a','ä'=>'a','å'=>'a',
            'È'=>'E','É'=>'E','Ê'=>'E','Ë'=>'E',
            'è'=>'e','é'=>'e','ê'=>'e','ë'=>'e',
            'Ì'=>'I','Í'=>'I','Î'=>'I','Ï'=>'I',
            'ì'=>'i','í'=>'i','î'=>'i','ï'=>'i',
            'Ò'=>'O','Ó'=>'O','Ô'=>'O','Õ'=>'O','Ö'=>'O',
            'ò'=>'o','ó'=>'o','ô'=>'o','õ'=>'o','ö'=>'o',
            'Ù'=>'U','Ú'=>'U','Û'=>'U','Ü'=>'U',
            'ù'=>'u','ú'=>'u','û'=>'u','ü'=>'u',
            'Ç'=>'C','ç'=>'c','Ÿ'=>'Y','ÿ'=>'y'
        ];
        $s = strtr($s, $map);
        return $s;
    }
}

?>

<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>E-Commerce</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <header class="site-header">
        <div class="site-title">E-Commerce</div>
        <nav class="nav-links">
            <a href="index.php?page=produits">Produits</a>
            <a href="index.php?page=panier">Panier</a>
            <?php if (!isset($_SESSION["user"])): ?>
                <a href="index.php?page=login">Connexion</a>
                <a href="index.php?page=register">Inscription</a>
            <?php else: ?>
                <a href="index.php?page=logout">Déconnexion</a>
            <?php endif; ?>
        </nav>
    </header>

    <hr>

    <main class="page">
        <!-- Le contenu de chaque vue est inclus après ce fichier -->
    </main>

    <div class="footer">&copy; <?php echo date('Y'); ?> E-Commerce</div>
</div>

</body>
</html>
