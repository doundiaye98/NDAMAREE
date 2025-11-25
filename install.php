<?php
/**
 * Script d'installation NDAAMARÉ
 * Exécutez ce fichier une seule fois pour configurer la base de données
 */

// Configuration de la base de données
$db_host = 'localhost';
$db_name = 'ndaamaree';
$db_user = 'root';
$db_pass = 'root';

$errors = [];
$success = [];

// Vérifier si déjà installé
if (file_exists('config/installed.flag')) {
    die('L\'application est déjà installée. Supprimez le fichier config/installed.flag pour réinstaller.');
}

// Connexion à MySQL
try {
    $pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Lire le fichier SQL
    $sql = file_get_contents('database/schema.sql');
    
    // Exécuter le script SQL
    $pdo->exec($sql);
    
    $success[] = "Base de données créée avec succès !";
    $success[] = "Tables créées avec succès !";
    $success[] = "Données initiales insérées !";
    
    // Créer le fichier de flag d'installation
    file_put_contents('config/installed.flag', date('Y-m-d H:i:s'));
    $success[] = "Installation terminée !";
    
} catch (PDOException $e) {
    $errors[] = "Erreur : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation NDAAMARÉ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .install-box {
            background: white;
            padding: 3rem;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }
        
        h1 {
            color: #2563eb;
            margin-bottom: 1rem;
            font-size: 2rem;
        }
        
        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid #10b981;
        }
        
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid #ef4444;
        }
        
        .success-item, .error-item {
            margin-bottom: 0.5rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 0.5rem;
            font-weight: 600;
            margin-top: 1rem;
        }
        
        .btn:hover {
            background: #1e40af;
        }
        
        .info {
            background: #dbeafe;
            color: #1e40af;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-top: 1rem;
            border-left: 4px solid #3b82f6;
        }
    </style>
</head>
<body>
    <div class="install-box">
        <h1><i class="fas fa-handshake"></i> Installation NDAAMARÉ</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="error">
                <h3>Erreurs :</h3>
                <?php foreach ($errors as $error): ?>
                    <div class="error-item"><?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="success">
                <h3>Succès :</h3>
                <?php foreach ($success as $msg): ?>
                    <div class="success-item">✓ <?php echo htmlspecialchars($msg); ?></div>
                <?php endforeach; ?>
            </div>
            
            <div class="info">
                <strong>Compte administrateur par défaut :</strong><br>
                Email: admin@ndaamaree.sn<br>
                Mot de passe: admin123<br><br>
                <strong>⚠️ Important :</strong> Changez ce mot de passe après la première connexion !
            </div>
            
            <a href="index.php" class="btn">Accéder à l'application</a>
        <?php else: ?>
            <p>Cliquez sur le bouton ci-dessous pour installer la base de données.</p>
            <form method="POST">
                <button type="submit" class="btn">Installer</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>

