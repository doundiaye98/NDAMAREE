<?php
/**
 * API pour récupérer les prestataires avec leurs coordonnées GPS pour la carte
 */
header('Content-Type: application/json');
require_once '../config/config.php';

$db = Database::getInstance()->getConnection();

// Récupérer les paramètres de recherche
$search = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$location = isset($_GET['location']) ? sanitize($_GET['location']) : '';
$categorie_id = isset($_GET['categorie']) ? intval($_GET['categorie']) : 0;
$user_lat = isset($_GET['user_lat']) ? floatval($_GET['user_lat']) : null;
$user_lng = isset($_GET['user_lng']) ? floatval($_GET['user_lng']) : null;

// Construire la requête
$query = "SELECT DISTINCT p.*, 
          COUNT(DISTINCT d.id) as nombre_services,
          COUNT(DISTINCT CASE WHEN d.note_client IS NOT NULL THEN d.id END) as nombre_avis,
          GROUP_CONCAT(DISTINCT c.nom SEPARATOR ', ') as categories_noms
          FROM prestataires p
          LEFT JOIN prestataire_categories pc ON p.id = pc.prestataire_id
          LEFT JOIN categories c ON pc.categorie_id = c.id
          LEFT JOIN demandes d ON p.id = d.prestataire_id
          WHERE p.certifie = 1 AND p.statut IN ('actif', 'certifie')
          AND p.latitude IS NOT NULL AND p.longitude IS NOT NULL";

$params = [];

if ($categorie_id > 0) {
    $query .= " AND pc.categorie_id = ?";
    $params[] = $categorie_id;
}

if (!empty($search)) {
    $query .= " AND (p.specialite LIKE ? OR p.description LIKE ? OR p.nom LIKE ? OR p.prenom LIKE ?)";
    $searchParam = "%$search%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
}

if (!empty($location)) {
    $query .= " AND (p.ville LIKE ? OR p.quartier LIKE ?)";
    $locationParam = "%$location%";
    $params = array_merge($params, [$locationParam, $locationParam]);
}

$query .= " GROUP BY p.id ORDER BY p.note_moyenne DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$prestataires = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Formater les données pour la carte
$result = [];
foreach ($prestataires as $prestataire) {
    $lat = floatval($prestataire['latitude']);
    $lng = floatval($prestataire['longitude']);
    
    // Calculer la distance si on a les coordonnées de l'utilisateur
    $distance = null;
    if ($user_lat !== null && $user_lng !== null) {
        $distance = calculateDistance($user_lat, $user_lng, $lat, $lng);
    }
    
    $result[] = [
        'id' => intval($prestataire['id']),
        'nom' => $prestataire['prenom'] . ' ' . $prestataire['nom'],
        'specialite' => $prestataire['specialite'],
        'description' => $prestataire['description'],
        'photo' => getPhotoUrl($prestataire['photo']),
        'ville' => $prestataire['ville'],
        'quartier' => $prestataire['quartier'],
        'adresse' => $prestataire['adresse'],
        'latitude' => $lat,
        'longitude' => $lng,
        'telephone' => $prestataire['telephone'],
        'whatsapp' => $prestataire['whatsapp'],
        'note_moyenne' => floatval($prestataire['note_moyenne']),
        'nombre_avis' => intval($prestataire['nombre_avis']),
        'prix_intervention' => floatval($prestataire['prix_intervention']),
        'annee_experience' => intval($prestataire['annee_experience']),
        'nombre_services' => intval($prestataire['nombre_services']),
        'categories' => $prestataire['categories_noms'],
        'distance' => $distance
    ];
}

echo json_encode([
    'success' => true,
    'prestataires' => $result,
    'count' => count($result)
]);

/**
 * Calculer la distance entre deux points GPS (formule de Haversine)
 * Retourne la distance en kilomètres
 */
function calculateDistance($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371; // Rayon de la Terre en km
    
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    
    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);
    
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    
    return round($earthRadius * $c, 2);
}

