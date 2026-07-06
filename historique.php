<?php
// historique.php
require_once 'config/database.php';

try {
    // 1. Récupération des filtres depuis l'URL (GET)
    $filtreType = $_GET['type'] ?? '';
    $recherche = trim($_GET['recherche'] ?? '');

    // 2. Construction de la requête SQL dynamique
    $sql = "SELECT m.*, p.designation, p.reference 
            FROM mouvements_stock m
            JOIN produits p ON m.produit_id = p.id
            WHERE 1=1"; // Astuce SQL pour enchaîner les "AND" facilement
            
    $params = [];

    // Filtre par type (Entrée / Sortie)
    if (!empty($filtreType)) {
        $sql .= " AND m.type_mouvement = ?";
        $params[] = $filtreType;
    }

    // Filtre par recherche de texte (Nom ou Référence)
    if (!empty($recherche)) {
        $sql .= " AND (p.designation LIKE ? OR p.reference LIKE ? OR m.commentaire LIKE ?)";
        $params[] = "%$recherche%";
        $params[] = "%$recherche%";
        $params[] = "%$recherche%";
    }

    // Tri du plus récent au plus ancien
    $sql .= " ORDER BY m.date_mouvement DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $mouvements = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Erreur lors de la récupération de l'historique : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des Flux - QuincailleriePro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-white shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark" href="index.php">🛠️ QuincailleriePro</a>
            <a class="btn btn-outline-dark btn-sm" href="index.php">← Retour au Stock</a>
        </div>
    </nav>

    <div class="container mb-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">🔄 Historique Global des Flux</h2>
                <p class="text-muted mb-0">Suivez l'intégralité des entrées et sorties de marchandises.</p>
            </div>
            <span class="badge bg-dark rounded-pill px-3 py-2 fs-6">
                <?= count($mouvements) ?> mouvement(s) au total
            </span>
        </div>

        <div class="card border-0 shadow-sm rounded-3 p-3 mb-4 bg-white">
            <form method="GET" action="historique.php" class="row g-3 align-items-end">
                
                <div class="col-12 col-md-4">
                    <label class="form-label text-muted small fw-bold">Rechercher un produit ou mot-clé</label>
                    <input type="text" name="recherche" class="form-control" 
                           placeholder="Ex: Marteau, REF-123..." 
                           value="<?= htmlspecialchars($recherche) ?>">
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label text-muted small fw-bold">Type de mouvement</label>
                    <select name="type" class="form-select">
                        <option value="">Tous les mouvements</option>
                        <option value="entree" <?= $filtreType === 'entree' ? 'selected' : '' ?>>⬇️ Entrées uniquement</option>
                        <option value="sortie" <?= $filtreType === 'sortie' ? 'selected' : '' ?>>⬆️ Sorties uniquement</option>
                    </select>
                </div>

                <div class="col-12 col-md-5 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">Filtrer la liste</button>
                    <?php if (!empty($filtreType) || !empty($recherche)): ?>
                        <a href="historique.php" class="btn btn-light border">Réinitialiser</a>
                    <?php endif; ?>
                </div>

            </form>
        </div>

        <div class="table-responsive bg-white shadow-sm rounded-3 p-3">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date & Heure</th>
                        <th>Référence</th>
                        <th>Désignation du Produit</th>
                        <th>Action / Type</th>
                        <th>Quantité</th>
                        <th>Commentaire / Motif</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($mouvements)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                🔍 Aucun mouvement ne correspond à vos critères de recherche.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mouvements as $mouv): ?>
                            <?php 
                            $isEntree = ($mouv['type_mouvement'] === 'entree');
                            $badgeColor = $isEntree ? 'badge bg-success-subtle text-success border border-success' : 'badge bg-danger-subtle text-danger border border-danger';
                            ?>
                            <tr>
                                <td class="text-muted small">
                                    <?= date('d/m/Y à H:i:s', strtotime($mouv['date_mouvement'])) ?>
                                </td>
                                <td class="text-secondary small font-monospace">
                                    <?= htmlspecialchars($mouv['reference']) ?>
                                </td>
                                <td>
                                    <span class="fw-semibold"><?= htmlspecialchars($mouv['designation']) ?></span>
                                </td>
                                <td>
                                    <span class="<?= $badgeColor ?> text-uppercase px-2 py-1 small fw-bold">
                                        <?= $isEntree ? '⬇️ Entrée' : '⬆️ Sortie' ?>
                                    </span>
                                </td>
                                <td class="fw-bold <?= $isEntree ? 'text-success' : 'text-danger' ?>">
                                    <?= ($isEntree ? '+ ' : '- ') . $mouv['quantite'] ?>
                                </td>
                                <td class="text-muted small italic">
                                    <?= !empty($mouv['commentaire']) ? htmlspecialchars($mouv['commentaire']) : '---' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>  
<?php // Historique des mouvements par Maimouna Diop ?> 
