<?php
require_once '../config/config.php';

header('Content-Type: application/json');

$categorie_id = isset($_GET['categorie']) ? intval($_GET['categorie']) : 0;

if ($categorie_id == 0) {
    echo json_encode(['error' => 'Catégorie non spécifiée', 'prestataires' => []]);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();

    // Requête : récupérer tous les prestataires certifiés et actifs
    // Prioriser ceux qui ont cette catégorie dans prestataire_categories
    // Si aucun prestataire n'a cette catégorie, retourner tous les prestataires certifiés
    $query = "SELECT DISTINCT 
                p.id, 
                p.prenom, 
                p.nom, 
                p.prix_intervention,
                COALESCE(pc.prix, p.prix_intervention, 0) as prix,
                p.note_moyenne,
                CASE WHEN pc.categorie_id IS NOT NULL THEN 1 ELSE 0 END as has_category
              FROM prestataires p
              LEFT JOIN prestataire_categories pc ON p.id = pc.prestataire_id AND pc.categorie_id = ?
              WHERE (p.certifie = 1 OR p.statut = 'certifie') 
              AND p.statut IN ('actif', 'certifie')
              ORDER BY has_category DESC, p.note_moyenne DESC, p.prenom ASC
              LIMIT 50";

    $stmt = $db->prepare($query);
    $stmt->execute([$categorie_id]);
    $prestataires = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Formater les données
    $result = [];
    foreach ($prestataires as $prestataire) {
        $result[] = [
            'id' => intval($prestataire['id']),
            'prenom' => $prestataire['prenom'],
            'nom' => $prestataire['nom'],
            'prix' => number_format(floatval($prestataire['prix']), 0, ',', ' '),
            'prix_intervention' => floatval($prestataire['prix_intervention']),
            'note_moyenne' => floatval($prestataire['note_moyenne'])
        ];
    }

    echo json_encode(['success' => true, 'prestataires' => $result], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    echo json_encode([
        'error' => 'Erreur de base de données: ' . $e->getMessage(),
        'prestataires' => []
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    echo json_encode([
        'error' => 'Erreur: ' . $e->getMessage(),
        'prestataires' => []
    ], JSON_UNESCAPED_UNICODE);
}

