<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'client') {
    redirect(SITE_URL . '/index.php');
}

$db = Database::getInstance()->getConnection();
$error = '';
$success = '';

// Récupérer la demande
$demande_id = isset($_GET['demande']) ? intval($_GET['demande']) : 0;

if ($demande_id == 0) {
    redirect(SITE_URL . '/client/dashboard.php');
}

// Vérifier que la demande appartient au client
$stmt = $db->prepare("SELECT d.*, p.nom as prestataire_nom, p.prenom as prestataire_prenom, 
                     c.nom as categorie_nom, pa.id as paiement_id, pa.statut as paiement_statut
                     FROM demandes d
                     JOIN prestataires p ON d.prestataire_id = p.id
                     JOIN categories c ON d.categorie_id = c.id
                     LEFT JOIN paiements pa ON d.id = pa.demande_id
                     WHERE d.id = ? AND d.client_id = ?");
$stmt->execute([$demande_id, $_SESSION['user_id']]);
$demande = $stmt->fetch();

if (!$demande) {
    redirect(SITE_URL . '/client/dashboard.php');
}

// Si le paiement existe déjà et est payé
if ($demande['paiement_statut'] == 'paye') {
    redirect(SITE_URL . '/client/mes-demandes.php?message=paiement_deja_effectue');
}

$pageTitle = "Paiement";
include '../includes/header.php';

// Méthodes de paiement disponibles au Sénégal
$methodes_paiement = [
    'orange_money' => [
        'nom' => 'Orange Money',
        'icone' => 'fas fa-mobile-alt',
        'couleur' => '#ff6600',
        'description' => 'Paiement via Orange Money',
        'instructions' => 'Composez #144#4*1*NUMERO*MONTANT# pour effectuer le paiement'
    ],
    'free_money' => [
        'nom' => 'Free Money',
        'icone' => 'fas fa-mobile-alt',
        'couleur' => '#00a859',
        'description' => 'Paiement via Free Money (Tigo Cash)',
        'instructions' => 'Composez *144# et suivez les instructions pour transférer le montant'
    ],
    'wave' => [
        'nom' => 'Wave',
        'icone' => 'fas fa-wave-square',
        'couleur' => '#00d4aa',
        'description' => 'Paiement via l\'application Wave',
        'instructions' => 'Ouvrez l\'application Wave et scannez le QR code ou entrez le numéro'
    ],
    'carte_bancaire' => [
        'nom' => 'Carte Bancaire',
        'icone' => 'fas fa-credit-card',
        'couleur' => '#1e40af',
        'description' => 'Paiement par carte bancaire',
        'instructions' => 'Entrez les informations de votre carte bancaire'
    ],
    'espece' => [
        'nom' => 'Espèces',
        'icone' => 'fas fa-money-bill-wave',
        'couleur' => '#10b981',
        'description' => 'Paiement en espèces au prestataire',
        'instructions' => 'Vous paierez directement au prestataire lors de la prestation'
    ]
];
?>

<section class="form-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-credit-card"></i> Paiement de la demande</h1>
            <p>Choisissez votre méthode de paiement</p>
        </div>

        <!-- Résumé de la demande -->
        <div class="payment-summary">
            <div class="summary-card">
                <h3><i class="fas fa-info-circle"></i> Résumé</h3>
                <div class="summary-details">
                    <div class="summary-item">
                        <span class="label">Prestataire:</span>
                        <span class="value"><?php echo htmlspecialchars($demande['prestataire_prenom'] . ' ' . $demande['prestataire_nom']); ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="label">Service:</span>
                        <span class="value"><?php echo htmlspecialchars($demande['categorie_nom']); ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="label">Titre:</span>
                        <span class="value"><?php echo htmlspecialchars($demande['titre']); ?></span>
                    </div>
                    <div class="summary-item highlight">
                        <span class="label">Montant total:</span>
                        <span class="value"><?php echo number_format($demande['prix_total'], 0, ',', ' '); ?> FCFA</span>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Sélection de la méthode de paiement -->
        <div class="payment-methods">
            <h2><i class="fas fa-wallet"></i> Choisissez votre méthode de paiement</h2>
            
            <form method="POST" action="confirmer-paiement.php" id="payment-form">
                <input type="hidden" name="demande_id" value="<?php echo $demande_id; ?>">
                
                <div class="payment-methods-grid">
                    <?php foreach ($methodes_paiement as $key => $methode): ?>
                        <label class="payment-method-card">
                            <input type="radio" name="methode_paiement" value="<?php echo $key; ?>" required>
                            <div class="method-content">
                                <div class="method-icon" style="background: <?php echo $methode['couleur']; ?>20; border-color: <?php echo $methode['couleur']; ?>;">
                                    <i class="<?php echo $methode['icone']; ?>" style="color: <?php echo $methode['couleur']; ?>;"></i>
                                </div>
                                <div class="method-info">
                                    <h3><?php echo $methode['nom']; ?></h3>
                                    <p><?php echo $methode['description']; ?></p>
                                </div>
                                <div class="method-check">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>

                <!-- Informations supplémentaires selon la méthode -->
                <div id="payment-details" class="payment-details" style="display: none;">
                    <h3>Informations de paiement</h3>
                    
                    <!-- Pour Orange Money, Free Money, Wave -->
                    <div id="mobile-money-details" class="payment-detail-section" style="display: none;">
                        <div class="form-group">
                            <label>Numéro de téléphone *</label>
                            <input type="tel" name="numero_telephone" class="form-control" 
                                   placeholder="Ex: 77 123 45 67" pattern="[0-9\s]{9,12}">
                            <small>Le numéro associé à votre compte mobile money</small>
                        </div>
                    </div>

                    <!-- Pour Carte Bancaire -->
                    <div id="carte-details" class="payment-detail-section" style="display: none;">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Numéro de carte *</label>
                                <input type="text" name="numero_carte" class="form-control" 
                                       placeholder="1234 5678 9012 3456" maxlength="19" pattern="[0-9\s]{13,19}">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Date d'expiration *</label>
                                    <input type="text" name="date_expiration" class="form-control" 
                                           placeholder="MM/AA" maxlength="5" pattern="[0-9]{2}/[0-9]{2}">
                                </div>
                                <div class="form-group">
                                    <label>CVV *</label>
                                    <input type="text" name="cvv" class="form-control" 
                                           placeholder="123" maxlength="4" pattern="[0-9]{3,4}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Nom sur la carte *</label>
                            <input type="text" name="nom_carte" class="form-control" 
                                   placeholder="Nom complet">
                        </div>
                    </div>

                    <!-- Pour Espèces -->
                    <div id="espece-details" class="payment-detail-section" style="display: none;">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Paiement en espèces</strong><br>
                            Vous paierez directement au prestataire lors de la réalisation du service.
                            Le paiement sera confirmé après la validation du prestataire.
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-large">
                        <i class="fas fa-check"></i> Confirmer le paiement
                    </button>
                    <a href="mes-demandes.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
// Afficher/masquer les détails selon la méthode sélectionnée
document.querySelectorAll('input[name="methode_paiement"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const detailsDiv = document.getElementById('payment-details');
        const mobileMoneyDiv = document.getElementById('mobile-money-details');
        const carteDiv = document.getElementById('carte-details');
        const especeDiv = document.getElementById('espece-details');
        
        // Masquer tous les détails
        mobileMoneyDiv.style.display = 'none';
        carteDiv.style.display = 'none';
        especeDiv.style.display = 'none';
        
        // Afficher les détails appropriés
        if (this.value === 'orange_money' || this.value === 'free_money' || this.value === 'wave') {
            detailsDiv.style.display = 'block';
            mobileMoneyDiv.style.display = 'block';
            mobileMoneyDiv.querySelector('input').required = true;
        } else if (this.value === 'carte_bancaire') {
            detailsDiv.style.display = 'block';
            carteDiv.style.display = 'block';
            carteDiv.querySelectorAll('input').forEach(input => input.required = true);
        } else if (this.value === 'espece') {
            detailsDiv.style.display = 'block';
            especeDiv.style.display = 'block';
        } else {
            detailsDiv.style.display = 'none';
        }
    });
});

// Formatage du numéro de carte
document.querySelector('input[name="numero_carte"]')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '');
    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
    e.target.value = formattedValue;
});

// Formatage de la date d'expiration
document.querySelector('input[name="date_expiration"]')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    e.target.value = value;
});
</script>

<?php include '../includes/footer.php'; ?>

