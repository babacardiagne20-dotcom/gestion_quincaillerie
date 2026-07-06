<?php
// actions/supprimer_produit.php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'error' => 'ID manquant.']);
    exit;
}

$id = (int)$data['id'];

try {
    $stmt = $pdo->prepare("DELETE FROM produits WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Impossible de supprimer ce produit (il est peut-être lié à un historique).']);
}  
<?php // Traitements SQL par Maimouna Diaw ?> 
