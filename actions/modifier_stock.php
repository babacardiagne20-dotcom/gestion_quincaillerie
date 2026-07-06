<?php
// actions/modifier_stock.php
header('Content-Type: application/json');
require_once '../config/database.php';

// Récupération des données JSON envoyées par app.js
$data = json_decode(file_get_contents('php://input'), true);

$id = isset($data['id']) ? (int)$data['id'] : 0;
$changement = isset($data['changement']) ? (int)$data['changement'] : 0;

if ($id <= 0 || $changement === 0) {
    echo json_encode(['success' => false, 'error' => 'Données invalides.']);
    exit;
}

try {
    // 1. Commencer une transaction (sécurité : si l'historique plante, le stock ne bouge pas)
    $pdo->beginTransaction();

    // 2. Mettre à jour le stock du produit
    $sqlUpdate = "UPDATE produits SET quantite_stock = quantite_stock + ? WHERE id = ?";
    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute([$changement, $id]);

    // 3. Déterminer le type de mouvement (Entrée si +, Sortie si -)
    $type_mouvement = ($changement > 0) ? 'entree' : 'sortie';
    $quantite_absolue = abs($changement); // On enregistre toujours une quantité positive (ex: 1)
    $commentaire = ($changement > 0) ? "Ajout rapide via l'interface" : "Retrait rapide via l'interface";

    // 4. Insérer la ligne dans l'historique
    $sqlMouvement = "INSERT INTO mouvements_stock (produit_id, type_mouvement, quantite, commentaire) VALUES (?, ?, ?, ?)";
    $stmtMouvement = $pdo->prepare($sqlMouvement);
    $stmtMouvement->execute([$id, $type_mouvement, $quantite_absolue, $commentaire]);

    // 5. Récupérer le nouvel état du produit pour le renvoyer au JavaScript
    $sqlSelect = "SELECT quantite_stock, seuil_alerte FROM produits WHERE id = ?";
    $stmtSelect = $pdo->prepare($sqlSelect);
    $stmtSelect->execute([$id]);
    $produit = $stmtSelect->fetch();

    // Valider définitivement les deux opérations en BDD
    $pdo->commit();

    // Renvoyer la réponse au format JSON pour l'interface
    echo json_encode([
        'success' => true,
        'nouvelle_quantite' => $produit['quantite_stock'],
        'est_en_alerte' => ($produit['quantite_stock'] <= $produit['seuil_alerte'])
    ]);

} catch (PDOException $e) {
    // En cas d'erreur, on annule tout pour ne pas fausser le stock
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}  
<?php // Traitements SQL par Maimouna Diaw ?> 
