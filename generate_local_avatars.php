<?php
/**
 * Génération d'avatars locaux avec initiales
 * Solution 100% fiable qui ne dépend d'aucune API externe
 */

require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

$success = [];
$errors = [];

// Fonction pour générer un avatar SVG local avec initiales
function generateLocalAvatar($nom, $prenom, $id, $metier = '') {
    // Initiales
    $initials = strtoupper(substr($prenom, 0, 1) . substr($nom, 0, 1));
    
    // Couleurs basées sur l'ID pour la variété
    $colors = [
        ['bg' => '2563eb', 'text' => 'ffffff'], // Bleu
        ['bg' => '10b981', 'text' => 'ffffff'], // Vert
        ['bg' => '1e40af', 'text' => 'ffffff'], // Bleu foncé
        ['bg' => '059669', 'text' => 'ffffff'], // Vert foncé
        ['bg' => 'f59e0b', 'text' => 'ffffff'], // Orange
        ['bg' => '8b5cf6', 'text' => 'ffffff'], // Violet
        ['bg' => 'dc2626', 'text' => 'ffffff'], // Rouge
        ['bg' => '0c4a6e', 'text' => 'ffffff'], // Bleu marine
        ['bg' => '7c3aed', 'text' => 'ffffff'], // Violet foncé
        ['bg' => 'ec4899', 'text' => 'ffffff'], // Rose
    ];
    
    $color = $colors[$id % count($colors)];
    
    // Générer le SVG
    $svg = sprintf(
        '<svg width="300" height="300" xmlns="http://www.w3.org/2000/svg">
            <rect width="300" height="300" fill="#%s" rx="150"/>
            <text x="150" y="150" font-family="Arial, sans-serif" font-size="100" font-weight="bold" fill="#%s" text-anchor="middle" dominant-baseline="central">%s</text>
        </svg>',
        $color['bg'],
        $color['text'],
        htmlspecialchars($initials)
    );
    
    // Encoder en base64 pour l'utiliser comme data URI
    $base64 = base64_encode($svg);
    return 'data:image/svg+xml;base64,' . $base64;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Mettre à jour les prestataires
        $stmt = $db->query("SELECT id, nom, prenom, specialite FROM prestataires ORDER BY id");
        $prestataires = $stmt->fetchAll();
        
        foreach ($prestataires as $prestataire) {
            $avatar = generateLocalAvatar(
                $prestataire['nom'], 
                $prestataire['prenom'], 
                $prestataire['id'],
                $prestataire['specialite']
            );
            
            $updateStmt = $db->prepare("UPDATE prestataires SET photo = ? WHERE id = ?");
            $updateStmt->execute([$avatar, $prestataire['id']]);
            
            $success[] = "Avatar local créé pour: {$prestataire['prenom']} {$prestataire['nom']}";
        }
        
        // Mettre à jour les clients
        $stmt = $db->query("SELECT id, nom, prenom FROM clients ORDER BY id");
        $clients = $stmt->fetchAll();
        
        foreach ($clients as $client) {
            $avatar = generateLocalAvatar($client['nom'], $client['prenom'], $client['id']);
            
            $updateStmt = $db->prepare("UPDATE clients SET photo = ? WHERE id = ?");
            $updateStmt->execute([$avatar, $client['id']]);
            
            $success[] = "Avatar local créé pour client: {$client['prenom']} {$client['nom']}";
        }
        
    } catch (PDOException $e) {
        $errors[] = "Erreur: " . $e->getMessage();
    }
}

// Exemples d'avatars
$exemples = [
    generateLocalAvatar('Thiam', 'Mamadou', 1, 'Plombier'),
    generateLocalAvatar('Cissé', 'Ibrahima', 2, 'Électricien'),
    generateLocalAvatar('Ndiaye', 'Serigne', 3, 'Menuisier'),
    generateLocalAvatar('Fall', 'Amadou', 4, 'Peintre'),
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avatars Locaux - NDAAMARÉ</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <style>
        .avatar-preview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        
        .avatar-item {
            background: white;
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            text-align: center;
        }
        
        .avatar-item img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 3px solid var(--primary-color);
            margin: 0 auto 1rem;
            display: block;
        }
        
        .avatar-item p {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin: 0.25rem 0;
        }
        
        .info-box {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            margin-bottom: 2rem;
        }
        
        .info-box ul {
            list-style: none;
            padding-left: 0;
            margin-top: 1rem;
        }
        
        .info-box li {
            padding: 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .info-box li:before {
            content: "✓";
            font-weight: bold;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="form-page">
        <div class="container">
            <div class="page-header">
                <h1>🎨 Génération d'Avatars Locaux</h1>
                <p>Solution 100% fiable - Avatars avec initiales générés localement</p>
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
                    <h3>✅ <?php echo count($success); ?> avatar(s) créé(s) !</h3>
                    <div style="max-height: 300px; overflow-y: auto; margin-top: 1rem;">
                        <?php foreach (array_slice($success, 0, 15) as $msg): ?>
                            <div style="padding: 0.25rem 0; font-size: 0.9rem;"><?php echo htmlspecialchars($msg); ?></div>
                        <?php endforeach; ?>
                        <?php if (count($success) > 15): ?>
                            <div style="font-style: italic;">... et <?php echo count($success) - 15; ?> autres</div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="services.php" class="btn btn-primary btn-large">
                        <i class="fas fa-search"></i> Voir les prestataires avec avatars
                    </a>
                    <a href="test_images_direct.php" class="btn btn-secondary btn-large" style="margin-left: 1rem;">
                        <i class="fas fa-check"></i> Tester les avatars
                    </a>
                </div>
            <?php else: ?>
                <div class="info-box">
                    <h3>Avantages des avatars locaux</h3>
                    <ul>
                        <li>100% fiable - Pas de dépendance aux APIs externes</li>
                        <li>Affichage instantané - Générés localement</li>
                        <li>Initiales claires - Facilement identifiables</li>
                        <li>Couleurs variées - Chaque personne a une couleur unique</li>
                        <li>Pas de problème de chargement - Fonctionne toujours</li>
                        <li>Professionnel - Design moderne et épuré</li>
                    </ul>
                </div>
                
                <div class="avatar-preview">
                    <div class="avatar-item">
                        <img src="<?php echo $exemples[0]; ?>" alt="Exemple 1">
                        <p><strong>Mamadou Thiam</strong></p>
                        <p>Plombier</p>
                    </div>
                    <div class="avatar-item">
                        <img src="<?php echo $exemples[1]; ?>" alt="Exemple 2">
                        <p><strong>Ibrahima Cissé</strong></p>
                        <p>Électricien</p>
                    </div>
                    <div class="avatar-item">
                        <img src="<?php echo $exemples[2]; ?>" alt="Exemple 3">
                        <p><strong>Serigne Ndiaye</strong></p>
                        <p>Menuisier</p>
                    </div>
                    <div class="avatar-item">
                        <img src="<?php echo $exemples[3]; ?>" alt="Exemple 4">
                        <p><strong>Amadou Fall</strong></p>
                        <p>Peintre</p>
                    </div>
                </div>
                
                <div class="form-container">
                    <form method="POST">
                        <p style="text-align: center; margin-bottom: 1.5rem;">
                            <strong>Cette méthode génère des avatars avec les initiales de chaque personne sur un fond coloré.</strong><br>
                            C'est la solution la plus fiable car elle ne dépend d'aucune API externe.
                        </p>
                        <button type="submit" class="btn btn-primary btn-large btn-block">
                            <i class="fas fa-magic"></i> Générer tous les avatars locaux
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>

