<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'prestataire') {
    redirect(SITE_URL . '/index.php');
}

$pageTitle = "Tableau de bord Prestataire";
include '../includes/header.php';

$db = Database::getInstance()->getConnection();

// Récupérer les informations du prestataire
$stmt = $db->prepare("SELECT * FROM prestataires WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$prestataire = $stmt->fetch();

// Statistiques
$statsStmt = $db->prepare("SELECT 
    COUNT(*) as total_demandes,
    SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as demandes_en_attente,
    SUM(CASE WHEN statut = 'acceptee' THEN 1 ELSE 0 END) as demandes_acceptees,
    SUM(CASE WHEN statut = 'en_cours' THEN 1 ELSE 0 END) as demandes_en_cours,
    SUM(CASE WHEN statut = 'terminee' THEN 1 ELSE 0 END) as demandes_terminees,
    SUM(CASE WHEN statut = 'terminee' THEN prix_estime - commission ELSE 0 END) as revenus_totaux
    FROM demandes WHERE prestataire_id = ?");
$statsStmt->execute([$_SESSION['user_id']]);
$stats = $statsStmt->fetch();

// Vérifier l'abonnement
$abonnementStmt = $db->prepare("SELECT * FROM abonnements WHERE prestataire_id = ? AND statut = 'actif' AND date_fin >= CURDATE() ORDER BY date_fin DESC LIMIT 1");
$abonnementStmt->execute([$_SESSION['user_id']]);
$abonnement = $abonnementStmt->fetch();

// Dernières demandes
$demandesStmt = $db->prepare("SELECT d.*, c.prenom as client_prenom, c.nom as client_nom, 
                              cat.nom as categorie_nom, cat.icone as categorie_icone
                              FROM demandes d
                              JOIN clients c ON d.client_id = c.id
                              JOIN categories cat ON d.categorie_id = cat.id
                              WHERE d.prestataire_id = ?
                              ORDER BY d.date_demande DESC
                              LIMIT 5");
$demandesStmt->execute([$_SESSION['user_id']]);
$demandes = $demandesStmt->fetchAll();
?>

<section class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>Bienvenue, <?php echo htmlspecialchars($prestataire['prenom']); ?> !</h1>
            <p>Gérez vos demandes et développez votre activité</p>
            
            <?php if (!$prestataire['certifie']): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Votre compte est en attente de certification. Une fois certifié, vous pourrez recevoir des demandes.
                </div>
            <?php elseif (!$abonnement): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Votre abonnement a expiré. <a href="abonnement.php">Renouveler maintenant</a>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-icon-primary">
                    <i class="fas fa-list"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['total_demandes']; ?></h3>
                    <p>Total demandes</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['demandes_en_attente']; ?></h3>
                    <p>En attente</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-info">
                    <i class="fas fa-spinner"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['demandes_en_cours']; ?></h3>
                    <p>En cours</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['demandes_terminees']; ?></h3>
                    <p>Terminées</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-success">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo number_format($prestataire['note_moyenne'], 1); ?></h3>
                    <p>Note moyenne</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-success">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo formatPrice($stats['revenus_totaux']); ?></h3>
                    <p>Revenus totaux</p>
                </div>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h2>Dernières demandes</h2>
            
            <?php if (empty($demandes)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>Aucune demande</h3>
                    <p>Vous n'avez pas encore reçu de demandes</p>
                </div>
            <?php else: ?>
                <div class="demandes-list">
                    <?php foreach ($demandes as $demande): ?>
                        <div class="demande-card">
                            <div class="demande-header">
                                <div class="demande-categorie">
                                    <i class="fas <?php echo $demande['categorie_icone']; ?>"></i>
                                    <span><?php echo htmlspecialchars($demande['categorie_nom']); ?></span>
                                </div>
                                <span class="demande-statut statut-<?php echo $demande['statut']; ?>">
                                    <?php
                                    $statuts = [
                                        'en_attente' => 'En attente',
                                        'acceptee' => 'Acceptée',
                                        'en_cours' => 'En cours',
                                        'terminee' => 'Terminée',
                                        'annulee' => 'Annulée',
                                        'refusee' => 'Refusée'
                                    ];
                                    echo $statuts[$demande['statut']] ?? $demande['statut'];
                                    ?>
                                </span>
                            </div>
                            
                            <div class="demande-body">
                                <h3><?php echo htmlspecialchars($demande['titre']); ?></h3>
                                <p><?php echo htmlspecialchars($demande['description']); ?></p>
                                
                                <div class="demande-info">
                                    <div class="info-item">
                                        <i class="fas fa-user"></i>
                                        <span><?php echo htmlspecialchars($demande['client_prenom'] . ' ' . $demande['client_nom']); ?></span>
                                    </div>
                                    <div class="info-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span><?php echo htmlspecialchars($demande['adresse']); ?></span>
                                    </div>
                                    <div class="info-item">
                                        <i class="fas fa-money-bill-wave"></i>
                                        <span><?php echo formatPrice($demande['prix_estime'] - $demande['commission']); ?> (après commission)</span>
                                    </div>
                                    <div class="info-item">
                                        <i class="fas fa-calendar"></i>
                                        <span><?php echo formatDate($demande['date_demande']); ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="demande-footer">
                                <a href="demande-details.php?id=<?php echo $demande['id']; ?>" class="btn btn-secondary">
                                    <i class="fas fa-eye"></i> Voir détails
                                </a>
                                
                                <?php if ($demande['statut'] == 'en_attente'): ?>
                                    <a href="accepter-demande.php?id=<?php echo $demande['id']; ?>" class="btn btn-success">
                                        <i class="fas fa-check"></i> Accepter
                                    </a>
                                    <a href="refuser-demande.php?id=<?php echo $demande['id']; ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir refuser cette demande ?');">
                                        <i class="fas fa-times"></i> Refuser
                                    </a>
                                <?php elseif ($demande['statut'] == 'acceptee'): ?>
                                    <a href="demarrer-service.php?id=<?php echo $demande['id']; ?>" class="btn btn-primary">
                                        <i class="fas fa-play"></i> Démarrer
                                    </a>
                                <?php elseif ($demande['statut'] == 'en_cours'): ?>
                                    <a href="terminer-service.php?id=<?php echo $demande['id']; ?>" class="btn btn-success">
                                        <i class="fas fa-check"></i> Terminer
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

