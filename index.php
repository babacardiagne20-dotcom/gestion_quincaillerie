<?php
// index.php
session_start();

// 🔒 LE VERROU : Si l'utilisateur n'est pas connecté, on le renvoie au login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/database.php';

try {
    // 1. Récupération des produits avec catégories ET fournisseurs
    $sqlProduits = "SELECT p.*, c.nom AS categorie_nom, f.nom AS fournisseur_nom 
                    FROM produits p 
                    LEFT JOIN categories c ON p.categorie_id = c.id 
                    LEFT JOIN fournisseurs f ON p.fournisseur_id = f.id
                    ORDER BY p.designation ASC";
    $stmtProduits = $pdo->query($sqlProduits);
    $produits = $stmtProduits->fetchAll();

    // 2. Récupération des catégories
    $categories = $pdo->query("SELECT * FROM categories ORDER BY nom ASC")->fetchAll();

    // 3. Récupération des fournisseurs pour les formulaires
    $fournisseurs = $pdo->query("SELECT * FROM fournisseurs ORDER BY nom ASC")->fetchAll();

    // 4. Récupération des 10 derniers mouvements
    $sqlMouvements = "SELECT m.*, p.designation, p.reference 
                      FROM mouvements_stock m
                      JOIN produits p ON m.produit_id = p.id
                      ORDER BY m.date_mouvement DESC 
                      LIMIT 10";
    $mouvements = $pdo->query($sqlMouvements)->fetchAll();

    // 5. Calculs du Tableau de Bord
    $totalReferences = count($produits);
    $valeurTotaleStock = 0;
    $totalAlertes = 0;

    foreach ($produits as $p) {
        $valeurTotaleStock += ($p['quantite_stock'] * $p['prix_unitaire']);
        if ($p['quantite_stock'] <= $p['seuil_alerte']) {
            $totalAlertes++;
        }
    }

} catch (PDOException $e) {
    die("Erreur lors de la récupération des données : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Stock - Quincaillerie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Petit effet au survol sur la carte d'alerte cliquable */
        .hover-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .hover-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg bg-white shadow-sm mb-4">
        <div class="container">
            <div class="d-flex align-items-center">
                <a class="navbar-brand fw-bold text-dark me-3" href="index.php">🛠️ Mon Stock Quincaillerie</a>
                <span class="badge bg-light text-dark border small d-none d-md-inline-block">
                    👤 Connecté : <b><?= htmlspecialchars($_SESSION['username']) ?></b>
                </span>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <a class="btn btn-outline-danger btn-sm fw-semibold" href="commandes.php">📦 Réapprovisionner</a>
                <a class="btn btn-outline-secondary btn-sm" href="inventaire.php">📋 Faire l'inventaire</a>
                <button class="btn btn-dark btn-sm me-2" data-bs-toggle="modal" data-bs-target="#modalAjout">
                    + Nouveau
                </button>
                <a class="btn btn-sm btn-outline-dark border-0" href="logout.php" title="Se déconnecter">❌se déconnecter</a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        
        <?php if (isset($_GET['inventaire']) && $_GET['inventaire'] === 'ok'): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <strong>✨ Inventaire validé !</strong> Les stocks ont été ajustés et les écarts ont été enregistrés dans l'historique.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['modif']) && $_GET['modif'] === 'ok'): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <strong>💾 Modification enregistrée !</strong> Le produit a été mis à jour avec succès.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <div class="row g-3 mb-5">
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                    <div class="text-muted small fw-bold text-uppercase">Articles Référencés</div>
                    <div class="fs-2 fw-bold text-dark mt-1"><?= $totalReferences ?></div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                    <div class="text-muted small fw-bold text-uppercase">Valeur Totale du Stock</div>
                    <div class="fs-2 fw-bold text-dark mt-1"><?= number_format($valeurTotaleStock, 0, ',', ' ') ?> CFA</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <a href="commandes.php" class="text-decoration-none">
                    <div class="card border-0 shadow-sm rounded-3 p-3 h-100 hover-card <?= $totalAlertes > 0 ? 'bg-danger-subtle text-danger' : 'bg-white text-success' ?>">
                        <div class="small fw-bold text-uppercase <?= $totalAlertes > 0 ? 'text-danger' : 'text-muted' ?>">
                            Alertes Rupture <?= $totalAlertes > 0 ? '(Gérer 📦)' : '' ?>
                        </div>
                        <div class="fs-2 fw-bold mt-1"><?= $totalAlertes ?> <?= $totalAlertes > 0 ? '⚠️' : '✅' ?></div>
                    </div>
                </a>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">État du Stock</h2>
            <input type="text" id="rechercheProduit" class="form-control w-25 shadow-sm" placeholder="Rechercher un outil...">
        </div>

        <div class="table-responsive bg-white shadow-sm rounded-3 p-3 mb-5">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Référence</th>
                        <th>Désignation</th>
                        <th>Catégorie</th>
                        <th>Fournisseur</th>
                        <th>Prix Unitaire</th>
                        <th>Stock Actuel</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="listeProduits">
                    <?php if (empty($produits)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Aucun produit en stock.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($produits as $produit): ?>
                            <?php 
                            $estEnAlerte = ($produit['quantite_stock'] <= $produit['seuil_alerte']);
                            $badgeClasse = $estEnAlerte ? 'bg-danger' : 'bg-success';
                            ?>
                            <tr>
                                <td class="text-muted"><?= htmlspecialchars($produit['reference']) ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($produit['designation']) ?></td>
                                <td><?= htmlspecialchars($produit['categorie_nom'] ?? 'Non classé') ?></td>
                                <td class="text-secondary small"><?= htmlspecialchars($produit['fournisseur_nom'] ?? 'Inconnu') ?></td>
                                <td><?= number_format($produit['prix_unitaire'], 0, ',', ' ') ?> CFA</td>
                                <td>
                                    <span id="badge-<?= $produit['id'] ?>" class="badge <?= $badgeClasse ?> rounded-pill px-3 py-2">
                                        <?= $produit['quantite_stock'] ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-outline-secondary btn-sm btn-action" onclick="modifierStock(<?= $produit['id'] ?>, -1)">-</button>
                                    <button class="btn btn-outline-dark btn-sm btn-action me-3" onclick="modifierStock(<?= $produit['id'] ?>, 1)">+</button>
                                    
                                    <button class="btn btn-light btn-sm text-primary rounded-3 btn-modifier" 
                                            data-id="<?= $produit['id'] ?>"
                                            data-reference="<?= htmlspecialchars($produit['reference'], ENT_QUOTES) ?>"
                                            data-designation="<?= htmlspecialchars($produit['designation'], ENT_QUOTES) ?>"
                                            data-prix="<?= $produit['prix_unitaire'] ?>"
                                            data-seuil="<?= $produit['seuil_alerte'] ?>"
                                            data-categorie="<?= $produit['categorie_id'] ?? '' ?>"
                                            data-fournisseur="<?= $produit['fournisseur_id'] ?? '' ?>">
                                        ✏️
                                    </button>

                                    <button class="btn btn-light btn-sm text-danger rounded-3 btn-supprimer" 
                                            data-id="<?= $produit['id'] ?>"
                                            data-designation="<?= htmlspecialchars($produit['designation'], ENT_QUOTES) ?>">
                                        🗑️
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4 mt-5">
            <h3 class="fw-bold text-secondary mb-0">🔄 Flux Récents du Stock</h3>
            <a href="historique.php" class="btn btn-outline-secondary btn-sm">Voir tout l'historique →</a>
        </div>

        <div class="table-responsive bg-white shadow-sm rounded-3 p-3">
            <table class="table table-sm table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date / Heure</th>
                        <th>Produit</th>
                        <th>Type</th>
                        <th>Quantité</th>
                        <th>Détails</th>
                    </tr>
                </thead>
                <tbody id="mouvements">
                    <?php if (empty($mouvements)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Aucun mouvement enregistré.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mouvements as $mouv): ?>
                            <?php 
                            $isEntree = ($mouv['type_mouvement'] === 'entree');
                            $badgeColor = $isEntree ? 'badge bg-light text-success border border-success-subtle' : 'badge bg-light text-danger border border-danger-subtle';
                            ?>
                            <tr>
                                <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($mouv['date_mouvement'])) ?></td>
                                <td><span class="fw-semibold"><?= htmlspecialchars($mouv['designation']) ?></span></td>
                                <td><span class="<?= $badgeColor ?> text-uppercase px-2 py-1" style="font-size: 0.75rem;"><?= $isEntree ? '⬇️ Entrée' : '⬆️ Sortie' ?></span></td>
                                <td class="fw-bold <?= $isEntree ? 'text-success' : 'text-danger' ?>"><?= ($isEntree ? '+ ' : '- ') . $mouv['quantite'] ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($mouv['commentaire']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalAjout" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Ajouter un produit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="actions/ajouter_produit.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Référence</label>
                            <input type="text" name="reference" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Désignation (Nom)</label>
                            <input type="text" name="designation" class="form-control" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label text-muted small fw-bold">Prix Unitaire (CFA)</label>
                                <input type="number" step="1" name="prix_unitaire" class="form-control" required>
                            </div>
                            <div class="col">
                                <label class="form-label text-muted small fw-bold">Stock Initial</label>
                                <input type="number" name="quantite_stock" class="form-control" value="0" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label text-muted small fw-bold">Catégorie</label>
                                <select name="categorie_id" class="form-select">
                                    <option value="">Aucune</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col">
                                <label class="form-label text-muted small fw-bold">Seuil d'alerte</label>
                                <input type="number" name="seuil_alerte" class="form-control" value="5" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">Fournisseur</label>
                            <select name="fournisseur_id" class="form-select">
                                <option value="">Aucun fournisseur</option>
                                <?php foreach ($fournisseurs as $fourn): ?>
                                    <option value="<?= $fourn['id'] ?>"><?= htmlspecialchars($fourn['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="modal-footer border-0 p-0 pt-3">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-dark">Ajouter le produit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalModifier" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Modifier le produit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="actions/modifier_produit.php" method="POST">
                        <input type="hidden" name="id" id="mod_id">

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Référence</label>
                            <input type="text" name="reference" id="mod_reference" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Désignation (Nom)</label>
                            <input type="text" name="designation" id="mod_designation" class="form-control" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label text-muted small fw-bold">Prix Unitaire (CFA)</label>
                                <input type="number" step="1" name="prix_unitaire" id="mod_prix" class="form-control" required>
                            </div>
                            <div class="col">
                                <label class="form-label text-muted small fw-bold">Seuil d'alerte</label>
                                <input type="number" name="seuil_alerte" id="mod_seuil" class="form-control" required>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col">
                                <label class="form-label text-muted small fw-bold">Catégorie</label>
                                <select name="categorie_id" id="mod_categorie" class="form-select">
                                    <option value="">Aucune</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col">
                                <label class="form-label text-muted small fw-bold">Fournisseur</label>
                                <select name="fournisseur_id" id="mod_fournisseur" class="form-select">
                                    <option value="">Aucun</option>
                                    <?php foreach ($fournisseurs as $fourn): ?>
                                        <option value="<?= $fourn['id'] ?>"><?= htmlspecialchars($fourn['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer border-0 p-0 pt-3">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/app.js"></script>
</body>
</html>  
<?php // Tableau de bord par Awa Ba ?> 
