<?php
/**
 * Script pour corriger les images avec des URLs qui fonctionnent vraiment
 * Utilise une approche plus simple et fiable
 */

require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

$success = [];
$errors = [];

// Fonction pour créer une URL DiceBear qui fonctionne vraiment
function createWorkingAvatarUrl($id, $nom, $prenom) {
    // Seed simple et court - utiliser seulement le nom et l'ID
    $seed = strtolower(preg_replace('/[^a-z0-9]/', '', $nom . $prenom)) . $id;
    
    // Si le seed est trop court, l'allonger
    if (strlen($seed) < 3) {
        $seed = 'user' . $id;
    }
    
    // URL très simple - seulement seed et size (sans autres paramètres qui peuvent causer des problèmes)
    $url = 'https://api.dicebear.com/7.x/avataaars/png?seed=' . urlencode($seed) . '&size=200';
    
    return $url;
}

// Alternative: Utiliser UI Avatars qui est plus simple et fiable
function createUIAvatarUrl($nom, $prenom, $id) {
    $name = urlencode($prenom . ' ' . $nom);
    $colors = ['2563eb', '10b981', 'f59e0b', '8b5cf6', 'ec4899', '1e40af', '059669'];
    $color = $colors[$id % count($colors)];
    
    // UI Avatars est très fiable et simple
    return "https://ui-avatars.com/api/?name={$name}&size=300&background={$color}&color=fff&bold=true&format=png";
}

// Alternative: Utiliser Adorable Avatars (très fiable)
function createAdorableAvatarUrl($id, $nom, $prenom) {
    $seed = md5($nom . $prenom . $id);
    return "https://api.adorable.io/avatars/300/{$seed}.png";
}

// Alternative: Utiliser RoboHash (plus fiable)
function createRoboHashUrl($id, $nom, $prenom) {
    $seed = md5($nom . $prenom . $id);
    return "https://robohash.org/{$seed}?set=set4&size=300x300&bgset=bg1";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $method = $_POST['method'] ?? 'dicebear';
    
    try {
        // Corriger les prestataires
        $stmt = $db->query("SELECT id, nom, prenom, specialite FROM prestataires ORDER BY id");
        $prestataires = $stmt->fetchAll();
        
        foreach ($prestataires as $prestataire) {
            switch ($method) {
                case 'ui-avatars':
                    $newUrl = createUIAvatarUrl($prestataire['nom'], $prestataire['prenom'], $prestataire['id']);
                    break;
                case 'robohash':
                    $newUrl = createRoboHashUrl($prestataire['id'], $prestataire['nom'], $prestataire['prenom']);
                    break;
                case 'adorable':
                    $newUrl = createAdorableAvatarUrl($prestataire['id'], $prestataire['nom'], $prestataire['prenom']);
                    break;
                case 'dicebear':
                default:
                    $newUrl = createWorkingAvatarUrl($prestataire['id'], $prestataire['nom'], $prestataire['prenom']);
                    break;
            }
            
            $updateStmt = $db->prepare("UPDATE prestataires SET photo = ? WHERE id = ?");
            $updateStmt->execute([$newUrl, $prestataire['id']]);
            
            $success[] = "Photo mise à jour pour: {$prestataire['prenom']} {$prestataire['nom']} (méthode: {$method})";
        }
        
        // Corriger les clients
        $stmt = $db->query("SELECT id, nom, prenom FROM clients ORDER BY id");
        $clients = $stmt->fetchAll();
        
        foreach ($clients as $index => $client) {
            switch ($method) {
                case 'ui-avatars':
                    $newUrl = createUIAvatarUrl($client['nom'], $client['prenom'], $client['id']);
                    break;
                case 'robohash':
                    $newUrl = createRoboHashUrl($client['id'], $client['nom'], $client['prenom']);
                    break;
                case 'adorable':
                    $newUrl = createAdorableAvatarUrl($client['id'], $client['nom'], $client['prenom']);
                    break;
                case 'dicebear':
                default:
                    $newUrl = createWorkingAvatarUrl($client['id'], $client['nom'], $client['prenom']);
                    break;
            }
            
            $updateStmt = $db->prepare("UPDATE clients SET photo = ? WHERE id = ?");
            $updateStmt->execute([$newUrl, $client['id']]);
            
            $success[] = "Photo mise à jour pour client: {$client['prenom']} {$client['nom']}";
        }
        
    } catch (PDOException $e) {
        $errors[] = "Erreur: " . $e->getMessage();
    }
}

// Tester les différentes méthodes
$testUrls = [
    'dicebear' => createWorkingAvatarUrl(1, 'Thiam', 'Mamadou'),
    'ui-avatars' => createUIAvatarUrl('Thiam', 'Mamadou', 1),
    'robohash' => createRoboHashUrl(1, 'Thiam', 'Mamadou'),
    'adorable' => createAdorableAvatarUrl(1, 'Thiam', 'Mamadou')
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correction Images Fonctionnelles - NDAAMARÉ</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <style>
        .method-test {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        
        .method-card {
            background: white;
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            text-align: center;
        }
        
        .method-card img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 3px solid var(--primary-color);
            margin: 0 auto 1rem;
            display: block;
        }
        
        .method-card h3 {
            margin-bottom: 0.5rem;
        }
        
        .method-card p {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-sm);
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }
        
        .status-ok {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="form-page">
        <div class="container">
            <div class="page-header">
                <h1>🔧 Correction Images Fonctionnelles</h1>
                <p>Test de différentes méthodes pour générer des images qui fonctionnent</p>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <h3>✅ <?php echo count($success); ?> image(s) mise(s) à jour !</h3>
                    <div style="max-height: 300px; overflow-y: auto; margin-top: 1rem;">
                        <?php foreach (array_slice($success, 0, 10) as $msg): ?>
                            <div style="padding: 0.25rem 0; font-size: 0.9rem;"><?php echo htmlspecialchars($msg); ?></div>
                        <?php endforeach; ?>
                        <?php if (count($success) > 10): ?>
                            <div style="font-style: italic;">... et <?php echo count($success) - 10; ?> autres</div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="test_images_direct.php" class="btn btn-primary btn-large">
                        <i class="fas fa-check"></i> Tester les nouvelles images
                    </a>
                    <a href="services.php" class="btn btn-secondary btn-large" style="margin-left: 1rem;">
                        <i class="fas fa-search"></i> Voir les services
                    </a>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <h3>Test des différentes méthodes</h3>
                    <p>Choisissez la méthode qui fonctionne le mieux pour générer les avatars.</p>
                </div>
                
                <div class="method-test">
                    <?php foreach ($testUrls as $method => $url): ?>
                        <div class="method-card">
                            <h3><?php echo ucfirst($method); ?></h3>
                            <img src="<?php echo htmlspecialchars($url); ?>" 
                                 alt="Test <?php echo $method; ?>"
                                 onload="this.parentElement.querySelector('.status').textContent='✅ Fonctionne'; this.parentElement.querySelector('.status').className='status-badge status-ok';"
                                 onerror="this.parentElement.querySelector('.status').textContent='❌ Erreur'; this.parentElement.querySelector('.status').className='status-badge status-error';">
                            <span class="status status-badge">Chargement...</span>
                            <p style="font-size: 0.75rem; word-break: break-all; margin-top: 1rem;">
                                <?php echo htmlspecialchars(substr($url, 0, 80)); ?>...
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="form-container">
                    <form method="POST">
                        <div class="form-group">
                            <label><strong>Choisir la méthode :</strong></label>
                            <div style="display: flex; flex-direction: column; gap: 1rem; margin-top: 1rem;">
                                <label style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: var(--bg-secondary); border-radius: var(--radius-md); cursor: pointer;">
                                    <input type="radio" name="method" value="dicebear" checked style="width: 20px; height: 20px;">
                                    <div>
                                        <strong>DiceBear (Simplifié)</strong>
                                        <p style="font-size: 0.875rem; margin: 0.25rem 0 0 0; color: var(--text-secondary);">
                                            Avatars personnalisés avec paramètres simplifiés
                                        </p>
                                    </div>
                                </label>
                                
                                <label style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: var(--bg-secondary); border-radius: var(--radius-md); cursor: pointer;">
                                    <input type="radio" name="method" value="ui-avatars" style="width: 20px; height: 20px;">
                                    <div>
                                        <strong>UI Avatars</strong>
                                        <p style="font-size: 0.875rem; margin: 0.25rem 0 0 0; color: var(--text-secondary);">
                                            Avatars simples avec initiales, très fiable
                                        </p>
                                    </div>
                                </label>
                                
                                <label style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: var(--bg-secondary); border-radius: var(--radius-md); cursor: pointer;">
                                    <input type="radio" name="method" value="robohash" style="width: 20px; height: 20px;">
                                    <div>
                                        <strong>RoboHash</strong>
                                        <p style="font-size: 0.875rem; margin: 0.25rem 0 0 0; color: var(--text-secondary);">
                                            Avatars robotiques uniques, très fiable
                                        </p>
                                    </div>
                                </label>
                                
                                <label style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: var(--bg-secondary); border-radius: var(--radius-md); cursor: pointer;">
                                    <input type="radio" name="method" value="adorable" style="width: 20px; height: 20px;">
                                    <div>
                                        <strong>Adorable Avatars</strong>
                                        <p style="font-size: 0.875rem; margin: 0.25rem 0 0 0; color: var(--text-secondary);">
                                            Avatars colorés et mignons, très fiable
                                        </p>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-large btn-block" style="margin-top: 1.5rem;">
                            <i class="fas fa-sync"></i> Mettre à jour toutes les images avec cette méthode
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>

