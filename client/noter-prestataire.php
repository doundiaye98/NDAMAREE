<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'client') {
    redirect(SITE_URL . '/index.php');
}

$demande_id = isset($_GET['demande']) ? intval($_GET['demande']) : 0;
$error = '';
$success = '';

$db = Database::getInstance()->getConnection();

// Vérifier que la demande appartient au client et est terminée
$stmt = $db->prepare("SELECT d.*, p.id as prestataire_id, p.prenom as prestataire_prenom, p.nom as prestataire_nom 
                     FROM demandes d
                     JOIN prestataires p ON d.prestataire_id = p.id
                     WHERE d.id = ? AND d.client_id = ? AND d.statut = 'terminee'");
$stmt->execute([$demande_id, $_SESSION['user_id']]);
$demande = $stmt->fetch();

if (!$demande) {
    redirect(SITE_URL . '/client/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $note = intval($_POST['note'] ?? 0);
    $avis = sanitize($_POST['avis'] ?? '');
    
    if ($note < 1 || $note > 5) {
        $error = 'La note doit être entre 1 et 5';
    } else {
        // Mettre à jour la demande avec la note et l'avis
        $stmt = $db->prepare("UPDATE demandes SET note_client = ?, avis_client = ?, date_avis = NOW() WHERE id = ?");
        $stmt->execute([$note, $avis, $demande_id]);
        
        // Recalculer la note moyenne du prestataire
        $stmt = $db->prepare("SELECT AVG(note_client) as moyenne, COUNT(*) as total 
                             FROM demandes 
                             WHERE prestataire_id = ? AND note_client IS NOT NULL");
        $stmt->execute([$demande['prestataire_id']]);
        $stats = $stmt->fetch();
        
        // Mettre à jour le prestataire
        $stmt = $db->prepare("UPDATE prestataires SET note_moyenne = ?, nombre_avis = ? WHERE id = ?");
        $stmt->execute([round($stats['moyenne'], 2), $stats['total'], $demande['prestataire_id']]);
        
        $success = 'Merci pour votre avis !';
    }
}

$pageTitle = "Noter le prestataire";
include '../includes/header.php';
?>

<section class="form-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-star"></i> Noter le prestataire</h1>
            <p>Donnez votre avis sur le service de <?php echo htmlspecialchars($demande['prestataire_prenom'] . ' ' . $demande['prestataire_nom']); ?></p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <p><a href="mes-demandes.php">Retour à mes demandes</a></p>
            </div>
        <?php else: ?>
        
        <div class="form-container">
            <form method="POST" class="main-form">
                <div class="form-group">
                    <label>Note (1 à 5 étoiles) *</label>
                    <div class="rating-input">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" name="note" value="<?php echo $i; ?>" id="note<?php echo $i; ?>" required>
                            <label for="note<?php echo $i; ?>" class="star-label">
                                <i class="fas fa-star"></i>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Votre avis</label>
                    <textarea name="avis" class="form-control" rows="5" placeholder="Décrivez votre expérience..."></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-large">
                        <i class="fas fa-check"></i> Envoyer l'avis
                    </button>
                    <a href="mes-demandes.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.rating-input {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 0.5rem;
}

.rating-input input[type="radio"] {
    display: none;
}

.rating-input .star-label {
    font-size: 2rem;
    color: #d1d5db;
    cursor: pointer;
    transition: color 0.2s;
}

.rating-input input[type="radio"]:checked ~ .star-label,
.rating-input .star-label:hover,
.rating-input .star-label:hover ~ .star-label {
    color: #fbbf24;
}
</style>

<?php include '../includes/footer.php'; ?>

