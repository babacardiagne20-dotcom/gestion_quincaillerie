<?php
// actions/traiter_inventaire.php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantites_reelles'])) {
    
    try {
        $pdo->beginTransaction();

        foreach ($_POST['quantites_reelles'] as $id_produit => $quantite_reelle_brute) {
            $id_produit = (int)$id_produit;
            $quantite_reelle = (int)$quantite_reelle_brute;

            // 1. Récupérer le stock actuel (théorique) du produit
            $stmt = $pdo->prepare("SELECT quantite_stock, designation FROM produits WHERE id = ?");
            $stmt->execute([$id_produit]);
            $produit = $stmt->fetch();

            if ($produit) {
                $stock_theorique = (int)$produit['quantite_stock'];
                
                // 2. Calculer l'écart
                $ecart = $quantite_reelle - $stock_theorique;

                // Si écart === 0, rien ne change pour ce produit, on passe au suivant
                if ($ecart === 0) {
                    continue;
                }

                // 3. Mettre à jour le stock du produit avec la valeur réelle
                $updateStmt = $pdo->prepare("UPDATE produits SET quantite_stock = ? WHERE id = ?");
                $updateStmt->execute([$quantite_reelle, $id_produit]);

                // 4. Déterminer le type de mouvement pour l'historique
                $type_mouvement = ($ecart > 0) ? 'entree' : 'sortie';
                $quantite_absolue = abs($ecart);
                $commentaire = "Ajustement suite inventaire (Stock initial : $stock_theorique)";

                // 5. Enregistrer dans l'historique
                $mouvStmt = $pdo->prepare("INSERT INTO mouvements_stock (produit_id, type_mouvement, quantite, commentaire) VALUES (?, ?, ?, ?)");
                $mouvStmt->execute([$id_produit, $type_mouvement, $quantite_absolue, $commentaire]);
            }
        }

        // Tout s'est bien passé, on valide la transaction
        $pdo->commit();
        
        // Redirection vers l'index avec un petit message de succès (optionnel)
        header('Location: ../index.php?inventaire=ok');
        exit;

    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        die("Erreur lors du traitement de l'inventaire : " . $e->getMessage());
    }

} else {
    header('Location: ../index.php');
    exit;
}  
<?php // Traitements SQL par Maimouna Diaw ?> 
