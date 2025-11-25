<?php
require_once '../config/config.php';

header('Content-Type: application/json');

$categorie_id = isset($_GET['categorie']) ? intval($_GET['categorie']) : 0;

if ($categorie_id == 0) {
    echo json_encode([]);
    exit;
}

$db = Database::getInstance()->getConnection();

$query = "SELECT DISTINCT p.id, p.prenom, p.nom, p.prix_intervention, pc.prix
          FROM prestataires p
          LEFT JOIN prestataire_categories pc ON p.id = pc.prestataire_id AND pc.categorie_id = ?
          WHERE p.certifie = 1 AND p.statut = 'actif' 
          AND (pc.categorie_id = ? OR p.id IN (SELECT prestataire_id FROM prestataire_categories WHERE categorie_id = ?))
          ORDER BY p.note_moyenne DESC";

$stmt = $db->prepare($query);
$stmt->execute([$categorie_id, $categorie_id, $categorie_id]);
$prestataires = $stmt->fetchAll();

// Formater les prix
foreach ($prestataires as &$prestataire) {
    $prestataire['prix'] = $prestataire['prix'] ?: $prestataire['prix_intervention'];
}

echo json_encode($prestataires);

