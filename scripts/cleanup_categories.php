<?php
// Cleanup duplicate categories:
// - Normalize names (collapse NBSP/zero-width spaces, trim, lowercase)
// - Keep the smallest id for each normalized name
// - Reassign produits.categorie_id to the kept id
// - Delete duplicate category rows

require_once __DIR__ . '/../config/database.php';

echo "This script will modify the database. Make a backup first (mysqldump).\n";

// fetch categories
$cats = $pdo->query("SELECT id, nom FROM categorie")->fetchAll(PDO::FETCH_ASSOC);

$groups = [];
foreach ($cats as $c) {
    $rawName = $c['nom'] ?? '';
    $norm = preg_replace('/[\p{Z}\x{200B}]+/u', ' ', $rawName);
    $norm = preg_replace('/\s+/u', ' ', $norm);
    $key = mb_strtolower(trim($norm));
    if ($key === '') $key = mb_strtolower(trim($rawName));
    if (!isset($groups[$key])) $groups[$key] = [];
    $groups[$key][] = ['id' => (int)$c['id'], 'nom' => $rawName, 'norm' => trim($norm)];
}

$toKeep = [];
$toDelete = [];
foreach ($groups as $key => $items) {
    usort($items, function($a,$b){ return $a['id'] <=> $b['id']; });
    $keep = array_shift($items);
    $toKeep[$key] = $keep;
    foreach ($items as $dup) $toDelete[] = $dup;
}

if (empty($toDelete)) {
    echo "No duplicate categories found.\n";
    exit;
}

echo "Found " . count($toDelete) . " duplicate category rows to remove.\n";
foreach ($toDelete as $d) {
    $keep = null;
    foreach ($toKeep as $k) {
        // find which group this id belongs to
        if ($k['norm'] !== '') {
            // nothing here, we only need mapping below
        }
    }
}

// Build mapping from duplicate id -> keep id
$map = [];
foreach ($groups as $key => $items) {
    usort($items, function($a,$b){ return $a['id'] <=> $b['id']; });
    $keep = $items[0]['id'];
    for ($i = 1; $i < count($items); $i++) {
        $map[$items[$i]['id']] = $keep;
    }
}

// Confirm with user
echo "The following ID mappings will be applied (duplicate_id -> keep_id):\n";
foreach ($map as $dup => $keep) {
    echo "  $dup -> $keep\n";
}

echo "Proceed and apply changes? Type 'yes' to continue: ";
$handle = fopen('php://stdin','r');
$line = trim(fgets($handle));
if ($line !== 'yes') {
    echo "Aborted by user. No changes made.\n";
    exit;
}

$pdo->beginTransaction();
try {
    // Reassign produits to kept ids
    $stmtUpdate = $pdo->prepare('UPDATE produit SET categorie_id = ? WHERE categorie_id = ?');
    foreach ($map as $dup => $keep) {
        $stmtUpdate->execute([$keep, $dup]);
    }

    // Delete duplicate categories
    $ids = array_keys($map);
    $in = implode(',', array_map('intval', $ids));
    $sql = "DELETE FROM categorie WHERE id IN ($in)";
    $pdo->exec($sql);

    $pdo->commit();
    echo "Cleanup complete. Deleted " . count($ids) . " duplicate categories.\n";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error: " . $e->getMessage() . "\n";
}

?>
