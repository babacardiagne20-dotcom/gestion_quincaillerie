<?php
// actions/modifier_details_produit.php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id             = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $reference      = isset($_POST['reference']) ? trim($_POST['reference']) : '';
    $designation    = isset($_POST['designation']) ? trim($_POST['designation']) : '';
    $prix_unitaire  = isset($_POST['prix_unitaire']) ? (float)$_POST['prix_unitaire'] : 0.0;
    $seuil_alerte   = isset($_POST['seuil_alerte']) ? (int)$_POST['seuil_alerte'] : 5;
    $categorie_id   = isset($_POST['categorie_id']) ? (int)$_POST['categorie_id'] : 0;
    $fournisseur_id = isset($_POST['fournisseur_id']) ? (int)$_POST['fournisseur_id'] : 0;

    // Gestion des clés étrangères nulles
    $categorie_val   = ($categorie_id > 0) ? $categorie_id : null;
    $fournisseur_val = ($fournisseur_id > 0) ? $fournisseur_id : null;

    if ($id > 0 && !empty($reference) && !empty($designation)) {
        try {
            // Requête SQL mise à jour avec le fournisseur
            $sql = "UPDATE produits 
                    SET reference = ?, designation = ?, prix_unitaire = ?, seuil_alerte = ?, categorie_id = ?, fournisseur_id = ? 
                    WHERE id = ?";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$reference, $designation, $prix_unitaire, $seuil_alerte, $categorie_val, $fournisseur_val, $id]);
            
            header('Location: ../index.php');
            exit;
        } catch (PDOException $e) {
            die("Erreur SQL lors de la modification : " . $e->getMessage());
        }
    } else {
        die("Erreur : Données du formulaire incomplètes ou invalides.");
    }
} else {
    header('Location: ../index.php');
    exit;
}  
<?php // Traitements SQL par Maimouna Diaw ?> 
