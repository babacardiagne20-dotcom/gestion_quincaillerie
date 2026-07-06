<?php
// actions/ajouter_produit.php

// 1. On inclut la connexion à la base de données (on remonte d'un dossier avec ../)
require_once '../config/database.php';

// 2. On vérifie que les données ont bien été envoyées via le formulaire en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Nettoyage et sécurisation des données reçues
    $reference     = trim($_POST['reference']);
    $designation   = trim($_POST['designation']);
    $prix_unitaire = (float)$_POST['prix_unitaire'];
    $quantite_stock= (int)$_POST['quantite_stock'];
    $seuil_alerte  = (int)$_POST['seuil_alerte'];
    $categorie_id  = (int)$_POST['categorie_id'];

    // Vérification que les champs obligatoires ne sont pas vides
    if (!empty($reference) && !empty($designation) && $categorie_id > 0) {
        try {
            // 3. Préparation de la requête SQL pour éviter les injections
            $sql = "INSERT INTO produits (reference, designation, prix_unitaire, quantite_stock, seuil_alerte, categorie_id) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            
            // Exécution avec les données sécurisées
            $stmt->execute([$reference, $designation, $prix_unitaire, $quantite_stock, $seuil_alerte, $categorie_id]);
            
            // 4. Succès ! On redirige instantanément l'utilisateur vers la page d'accueil
            header('Location: ../index.php');
            exit;

        } catch (PDOException $e) {
            // Gestion d'erreur (ex: si la référence existe déjà en base)
            die("Erreur critique lors de l'ajout en base de données : " . $e->getMessage());
        }
    } else {
        die("Erreur : Veuillez remplir correctement tous les champs du formulaire.");
    }
} else {
    // Si quelqu'un essaie d'accéder à ce fichier directement par l'URL, on le renvoie à l'accueil
    header('Location: ../index.php');
    exit;
}  
<?php // Traitements SQL par Maimouna Diaw ?> 
