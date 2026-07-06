<?php
// inventaire.php
require_once 'config/database.php';

try {
    $sql = "SELECT p.*, c.nom AS categorie_nom 
            FROM produits p 
            LEFT JOIN categories c ON p.categorie_id = c.id 
            ORDER BY p.designation ASC";
    $produits = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faire l'Inventaire - Quincaillerie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=300;400;600&display=swap" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-white shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark" href="index.php">🛠️ QuincailleriePro</a>
            <a class="btn btn-outline-dark btn-sm" href="index.php">⬅️ Retour au Stock</a>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="mb-4">
            <h2 class="fw-bold">Session d'Inventaire Physique</h2>
            <p class="text-muted">Saisissez les quantités réellement comptées en magasin. Le système ajustera automatiquement les écarts.</p>
        </div>

        <form action="actions/traiter_inventaire.php" method="POST">
            <div class="table-responsive bg-white shadow-sm rounded-3 p-3 mb-4">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Référence</th>
                            <th>Désignation</th>
                            <th>Catégorie</th>
                            <th class="text-center">Stock Théorique (Logiciel)</th>
                            <th class="text-center" style="width: 200px;">Stock Réel (Compté)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produits as $produit): ?>
                            <tr>
                                <td class="text-muted"><?= htmlspecialchars($produit['reference']) ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($produit['designation']) ?></td>
                                <td><?= htmlspecialchars($produit['categorie_nom'] ?? 'Non classé') ?></td>
                                <td class="text-center fw-bold text-secondary">
                                    <?= $produit['quantite_stock'] ?>
                                </td>
                                <td>
                                    <input type="number" 
                                           name="quantites_reelles[<?= $produit['id'] ?>]" 
                                           class="form-control form-control-sm text-center fw-bold border-dark" 
                                           placeholder="<?= $produit['quantite_stock'] ?>" 
                                           min="0" 
                                           required>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end gap-3">
                <a href="index.php" class="btn btn-light px-4 py-2">Annuler</a>
                <button type="submit" class="btn btn-dark px-5 py-2 fw-bold" onclick="return confirm('Êtes-vous sûr de vouloir valider cet inventaire ? Les stocks seront définitivement modifiés.');">
                    💾 Valider et Ajuster le Stock
                </button>
            </div>
        </form>
    </div>

</body>
</html>  
<?php // Gestion des inventaires par Yaya Diedhiou ?> 
