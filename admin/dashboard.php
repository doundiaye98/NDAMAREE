<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'admin') {
    redirect(SITE_URL . '/index.php');
}

$pageTitle = "Administration";
include '../includes/header.php';

$db = Database::getInstance()->getConnection();

// Statistiques globales
$stats = [];

// Total clients
$stmt = $db->query("SELECT COUNT(*) as total FROM clients WHERE statut = 'actif'");
$stats['clients'] = $stmt->fetch()['total'];

// Total prestataires
$stmt = $db->query("SELECT COUNT(*) as total FROM prestataires WHERE statut IN ('actif', 'certifie')");
$stats['prestataires'] = $stmt->fetch()['total'];

// Prestataires en attente de certification
$stmt = $db->query("SELECT COUNT(*) as total FROM prestataires WHERE statut = 'en_attente'");
$stats['prestataires_attente'] = $stmt->fetch()['total'];

// Total demandes
$stmt = $db->query("SELECT COUNT(*) as total FROM demandes");
$stats['demandes'] = $stmt->fetch()['total'];

// Demandes en attente
$stmt = $db->query("SELECT COUNT(*) as total FROM demandes WHERE statut = 'en_attente'");
$stats['demandes_attente'] = $stmt->fetch()['total'];

// Revenus totaux (commissions)
$stmt = $db->query("SELECT SUM(commission) as total FROM paiements WHERE statut = 'paye'");
$stats['revenus'] = $stmt->fetch()['total'] ?: 0;

// Abonnements actifs
$stmt = $db->query("SELECT COUNT(*) as total FROM abonnements WHERE statut = 'actif' AND date_fin >= CURDATE()");
$stats['abonnements'] = $stmt->fetch()['total'];

// Derniers prestataires en attente
$stmt = $db->query("SELECT * FROM prestataires WHERE statut = 'en_attente' ORDER BY date_creation DESC LIMIT 5");
$prestataires_attente = $stmt->fetchAll();
?>

<section class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>Tableau de bord Administration</h1>
            <p>Gérez la plateforme NDAAMARÉ</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-icon-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['clients']; ?></h3>
                    <p>Clients actifs</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-success">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['prestataires']; ?></h3>
                    <p>Prestataires actifs</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['prestataires_attente']; ?></h3>
                    <p>En attente de certification</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-info">
                    <i class="fas fa-list"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['demandes']; ?></h3>
                    <p>Total demandes</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-success">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo formatPrice($stats['revenus']); ?></h3>
                    <p>Revenus totaux</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-primary">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['abonnements']; ?></h3>
                    <p>Abonnements actifs</p>
                </div>
            </div>
        </div>
        
        <div class="dashboard-actions">
            <a href="prestataires.php" class="btn btn-primary">
                <i class="fas fa-tools"></i> Gérer les prestataires
            </a>
            <a href="certifications.php" class="btn btn-warning">
                <i class="fas fa-certificate"></i> Certifications en attente
            </a>
            <a href="demandes.php" class="btn btn-secondary">
                <i class="fas fa-list"></i> Toutes les demandes
            </a>
            <a href="categories.php" class="btn btn-secondary">
                <i class="fas fa-tags"></i> Catégories
            </a>
        </div>
        
        <?php if (!empty($prestataires_attente)): ?>
        <div class="dashboard-section">
            <h2>Prestataires en attente de certification</h2>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Spécialité</th>
                            <th>Date inscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prestataires_attente as $prestataire): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?></td>
                                <td><?php echo htmlspecialchars($prestataire['email']); ?></td>
                                <td><?php echo htmlspecialchars($prestataire['telephone']); ?></td>
                                <td><?php echo htmlspecialchars($prestataire['specialite']); ?></td>
                                <td><?php echo formatDate($prestataire['date_creation']); ?></td>
                                <td>
                                    <a href="certifier-prestataire.php?id=<?php echo $prestataire['id']; ?>" class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Certifier
                                    </a>
                                    <a href="voir-prestataire.php?id=<?php echo $prestataire['id']; ?>" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-eye"></i> Voir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.admin-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
}

.admin-table th,
.admin-table td {
    padding: 1rem;
    text-align: left;
    border-bottom: 1px solid var(--border-color);
}

.admin-table th {
    background: var(--bg-secondary);
    font-weight: 600;
    color: var(--text-primary);
}

.admin-table tr:hover {
    background: var(--bg-secondary);
}

.btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
}

.table-responsive {
    overflow-x: auto;
}
</style>

<?php include '../includes/footer.php'; ?>

