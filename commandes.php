<?php
// commandes.php
require_once 'config/database.php';

try {
    // On récupère uniquement les produits sous le seuil d'alerte
    $sql = "SELECT p.*, f.nom AS fournisseur_nom, f.email AS fournisseur_email, c.nom AS categorie_nom
            FROM produits p
            LEFT JOIN fournisseurs f ON p.fournisseur_id = f.id
            LEFT JOIN categories c ON p.categorie_id = c.id
            WHERE p.quantite_stock <= p.seuil_alerte
            ORDER BY f.nom ASC, p.designation ASC";
            
    $produitsEnAlerte = $pdo->query($sql)->fetchAll();

    // On regroupe les produits par fournisseur en PHP pour l'affichage
    $commandesParFournisseur = [];
    foreach ($produitsEnAlerte as $p) {
        $fournisseurNom = $p['fournisseur_nom'] ?? 'Sans fournisseur attitré';
        $commandesParFournisseur[$fournisseurNom]['email'] = $p['fournisseur_email'] ?? '';
        $commandesParFournisseur[$fournisseurNom]['produits'][] = $p;
    }

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réapprovisionnement - Quincaillerie</title>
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
            <h2 class="fw-bold">📦 Bons de Commande Automatiques</h2>
            <p class="text-muted">Voici la liste des articles en rupture ou en alerte, triés par fournisseur. Générez vos demandes de réapprovisionnement en un clic.</p>
        </div>

        <?php if (empty($commandesParFournisseur)): ?>
            <div class="card border-0 shadow-sm rounded-3 p-5 text-center bg-white">
                <div class="fs-1">🎉</div>
                <h4 class="fw-bold mt-3">Tous vos stocks sont au top !</h4>
                <p class="text-muted mb-0">Aucun produit n'a atteint son seuil d'alerte pour le moment.</p>
            </div>
        <?php else: ?>
            
            <?php foreach ($commandesParFournisseur as $fournisseur => $infos): ?>
                <div class="card border-0 shadow-sm rounded-3 p-4 bg-white mb-4">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                        <div>
                            <h4 class="fw-bold text-dark mb-0">🏢 <?= htmlspecialchars($fournisseur) ?></h4>
                            <?php if (!empty($infos['email'])): ?>
                                <small class="text-muted">✉️ <?= htmlspecialchars($infos['email']) ?></small>
                            <?php endif; ?>
                        </div>
                        <div>
                            <?php 
                            // Génération d'un lien mailto pré-rempli magique
                            $sujet = "Commande de réapprovisionnement - QuincailleriePro";
                            $corps = "Bonjour,\n\nMerci de bien vouloir préparer la commande suivante :\n";
                            foreach ($infos['produits'] as $p) {
                                $qteSuggeree = ($p['seuil_alerte'] * 2) - $p['quantite_stock'];
                                $corps .= "- " . $p['designation'] . " (Réf: " . $p['reference'] . ") : Quantité conseillée : " . $qteSuggeree . " unités\n";
                            }
                            $corps .= "\nCordialement,\nL'équipe QuincailleriePro.";
                            $mailtoLink = "mailto:" . $infos['email'] . "?subject=" . rawurlencode($sujet) . "&body=" . rawurlencode($corps);
                            ?>
                            <?php if ($fournisseur !== 'Sans fournisseur attitré' && !empty($infos['email'])): ?>
                                <a href="<?= $mailtoLink ?>" class="btn btn-dark btn-sm fw-semibold">📧 Envoyer le Bon par Mail</a>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Attribuez un fournisseur & email</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-borderless align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Référence</th>
                                    <th>Désignation</th>
                                    <th>Catégorie</th>
                                    <th class="text-center">Stock Restant</th>
                                    <th class="text-center">Seuil Alerte</th>
                                    <th class="text-center text-primary">Quantité Suggérée</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($infos['produits'] as $p): ?>
                                    <?php 
                                    // Formule de calcul de la quantité intelligente à commander
                                    $quantiteACommander = ($p['seuil_alerte'] * 2) - $p['quantite_stock'];
                                    if ($quantiteACommander <= 0) $quantiteACommander = 10; // Sécurité
                                    ?>
                                    <tr>
                                        <td class="text-muted small"><?= htmlspecialchars($p['reference']) ?></td>
                                        <td class="fw-semibold"><?= htmlspecialchars($p['designation']) ?></td>
                                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($p['categorie_nom'] ?? 'Général') ?></span></td>
                                        <td class="text-center fw-bold text-danger"><?= $p['quantite_stock'] ?></td>
                                        <td class="text-center text-muted"><?= $p['seuil_alerte'] ?></td>
                                        <td class="text-center fw-bold text-primary fs-5">+ <?= $quantiteACommander ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>

</body>
</html>  
<?php // Gestion des commandes par Amy Diallo ?> 
