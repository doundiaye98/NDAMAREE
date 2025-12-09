<?php
/**
 * Page de test pour vérifier les données dans la base
 */

require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

// Vérifier les données
$stats = [];

// Compter les clients
$stmt = $db->query("SELECT COUNT(*) as count FROM clients");
$stats['clients'] = $stmt->fetch()['count'];

// Compter les prestataires
$stmt = $db->query("SELECT COUNT(*) as count FROM prestataires");
$stats['prestataires'] = $stmt->fetch()['count'];

// Compter les prestataires certifiés
$stmt = $db->query("SELECT COUNT(*) as count FROM prestataires WHERE certifie = 1");
$stats['prestataires_certifies'] = $stmt->fetch()['count'];

// Compter les demandes
$stmt = $db->query("SELECT COUNT(*) as count FROM demandes");
$stats['demandes'] = $stmt->fetch()['count'];

// Récupérer quelques clients
$stmt = $db->query("SELECT * FROM clients LIMIT 5");
$clients = $stmt->fetchAll();

// Récupérer quelques prestataires
$stmt = $db->query("SELECT * FROM prestataires LIMIT 5");
$prestataires = $stmt->fetchAll();

// Récupérer les catégories
$stmt = $db->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test des données - NDAAMARÉ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f3f4f6;
            padding: 2rem;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        h1 {
            color: #2563eb;
            margin-bottom: 2rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .stat-card h3 {
            font-size: 2rem;
            color: #2563eb;
            margin-bottom: 0.5rem;
        }
        
        .stat-card p {
            color: #6b7280;
        }
        
        .section {
            background: white;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .section h2 {
            color: #1f2937;
            margin-bottom: 1rem;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 0.5rem;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        th {
            background: #f9fafb;
            font-weight: 600;
            color: #374151;
        }
        
        tr:hover {
            background: #f9fafb;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        
        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 0.5rem;
            margin-top: 1rem;
        }
        
        .btn:hover {
            background: #1e40af;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Test des données - NDAAMARÉ</h1>
        
        <?php if ($stats['clients'] == 0 && $stats['prestataires'] == 0): ?>
            <div class="alert alert-warning">
                <strong>⚠️ Aucune donnée trouvée !</strong><br>
                Les données n'ont pas encore été insérées dans la base de données.<br>
                <a href="insert_data.php" class="btn">Insérer les données maintenant</a>
            </div>
        <?php else: ?>
            <div class="alert alert-success">
                <strong>✅ Connexion à la base de données réussie !</strong><br>
                Les données sont présentes dans la base.
            </div>
        <?php endif; ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $stats['clients']; ?></h3>
                <p>Clients</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['prestataires']; ?></h3>
                <p>Prestataires</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['prestataires_certifies']; ?></h3>
                <p>Prestataires certifiés</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['demandes']; ?></h3>
                <p>Demandes</p>
            </div>
        </div>
        
        <?php if (!empty($clients)): ?>
        <div class="section">
            <h2>Clients (5 premiers)</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Ville</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $client): ?>
                        <tr>
                            <td><?php echo $client['id']; ?></td>
                            <td><?php echo htmlspecialchars($client['nom']); ?></td>
                            <td><?php echo htmlspecialchars($client['prenom']); ?></td>
                            <td><?php echo htmlspecialchars($client['email']); ?></td>
                            <td><?php echo htmlspecialchars($client['telephone']); ?></td>
                            <td><?php echo htmlspecialchars($client['ville']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($prestataires)): ?>
        <div class="section">
            <h2>Prestataires (5 premiers)</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Spécialité</th>
                        <th>Note</th>
                        <th>Certifié</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prestataires as $prestataire): ?>
                        <tr>
                            <td><?php echo $prestataire['id']; ?></td>
                            <td><?php echo htmlspecialchars($prestataire['nom']); ?></td>
                            <td><?php echo htmlspecialchars($prestataire['prenom']); ?></td>
                            <td><?php echo htmlspecialchars($prestataire['email']); ?></td>
                            <td><?php echo htmlspecialchars($prestataire['specialite']); ?></td>
                            <td><?php echo number_format($prestataire['note_moyenne'], 1); ?></td>
                            <td><?php echo $prestataire['certifie'] ? '✅ Oui' : '❌ Non'; ?></td>
                            <td><?php echo htmlspecialchars($prestataire['statut']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        
        <div class="section">
            <h2>Catégories de services</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $categorie): ?>
                        <tr>
                            <td><?php echo $categorie['id']; ?></td>
                            <td><?php echo htmlspecialchars($categorie['nom']); ?></td>
                            <td><?php echo htmlspecialchars($categorie['description']); ?></td>
                            <td><?php echo htmlspecialchars($categorie['statut']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="index.php" class="btn">Aller à l'accueil</a>
            <a href="services.php" class="btn" style="background: #10b981;">Voir les services</a>
            <?php if ($stats['clients'] == 0): ?>
                <a href="insert_data.php" class="btn" style="background: #f59e0b;">Insérer les données</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

