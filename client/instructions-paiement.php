<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'client') {
    redirect(SITE_URL . '/index.php');
}

$db = Database::getInstance()->getConnection();
$paiement_id = isset($_GET['paiement']) ? intval($_GET['paiement']) : 0;

if ($paiement_id == 0) {
    redirect(SITE_URL . '/client/dashboard.php');
}

// Récupérer les informations du paiement
$stmt = $db->prepare("SELECT pa.*, d.titre, d.description, d.prix_total,
                     p.nom as prestataire_nom, p.prenom as prestataire_prenom, p.telephone as prestataire_tel,
                     c.nom as categorie_nom
                     FROM paiements pa
                     JOIN demandes d ON pa.demande_id = d.id
                     JOIN prestataires p ON pa.prestataire_id = p.id
                     JOIN categories c ON d.categorie_id = c.id
                     WHERE pa.id = ? AND pa.client_id = ?");
$stmt->execute([$paiement_id, $_SESSION['user_id']]);
$paiement = $stmt->fetch();

if (!$paiement) {
    redirect(SITE_URL . '/client/dashboard.php');
}

$pageTitle = "Instructions de paiement";
include '../includes/header.php';

// Instructions selon la méthode de paiement
$instructions = [
    'orange_money' => [
        'titre' => 'Paiement via Orange Money',
        'etapes' => [
            'Composez <strong>#144#4*1*' . htmlspecialchars($paiement['numero_telephone']) . '*' . number_format($paiement['montant_total'], 0, '', '') . '#</strong>',
            'Confirmez la transaction avec votre code PIN',
            'Conservez le SMS de confirmation',
            'Cliquez sur "J\'ai effectué le paiement" ci-dessous'
        ],
        'numero' => '144',
        'couleur' => '#ff6600'
    ],
    'free_money' => [
        'titre' => 'Paiement via Free Money',
        'etapes' => [
            'Composez <strong>*144#</strong>',
            'Sélectionnez "Transférer de l\'argent"',
            'Entrez le numéro: <strong>' . htmlspecialchars($paiement['numero_telephone']) . '</strong>',
            'Entrez le montant: <strong>' . number_format($paiement['montant_total'], 0, ',', ' ') . ' FCFA</strong>',
            'Confirmez avec votre code PIN',
            'Cliquez sur "J\'ai effectué le paiement" ci-dessous'
        ],
        'numero' => '*144#',
        'couleur' => '#00a859'
    ],
    'wave' => [
        'titre' => 'Paiement via Wave',
        'etapes' => [
            'Ouvrez l\'application Wave sur votre téléphone',
            'Sélectionnez "Envoyer de l\'argent"',
            'Entrez le numéro: <strong>' . htmlspecialchars($paiement['numero_telephone']) . '</strong>',
            'Entrez le montant: <strong>' . number_format($paiement['montant_total'], 0, ',', ' ') . ' FCFA</strong>',
            'Confirmez la transaction',
            'Cliquez sur "J\'ai effectué le paiement" ci-dessous'
        ],
        'numero' => 'Wave App',
        'couleur' => '#00d4aa'
    ],
    'carte_bancaire' => [
        'titre' => 'Paiement par Carte Bancaire',
        'etapes' => [
            'Votre paiement sera traité de manière sécurisée',
            'Référence de transaction: <strong>' . htmlspecialchars($paiement['reference_paiement']) . '</strong>',
            'Le montant sera débité de votre compte',
            'Vous recevrez un email de confirmation'
        ],
        'numero' => 'CB',
        'couleur' => '#1e40af'
    ],
    'espece' => [
        'titre' => 'Paiement en Espèces',
        'etapes' => [
            'Vous paierez directement au prestataire lors de la réalisation du service',
            'Montant à payer: <strong>' . number_format($paiement['montant_total'], 0, ',', ' ') . ' FCFA</strong>',
            'Le prestataire confirmera le paiement après réception',
            'Assurez-vous d\'avoir la somme exacte'
        ],
        'numero' => 'Espèces',
        'couleur' => '#10b981'
    ]
];

$methode_info = $instructions[$paiement['methode_paiement']] ?? $instructions['espece'];
?>

<section class="form-page">
    <div class="container">
        <div class="payment-instructions">
            <div class="instructions-header" style="border-left: 4px solid <?php echo $methode_info['couleur']; ?>;">
                <h1><i class="fas fa-credit-card"></i> <?php echo $methode_info['titre']; ?></h1>
                <p class="reference">Référence: <strong><?php echo htmlspecialchars($paiement['reference_paiement']); ?></strong></p>
            </div>

            <!-- Résumé -->
            <div class="payment-summary-card">
                <h3><i class="fas fa-info-circle"></i> Détails de la transaction</h3>
                <div class="summary-grid">
                    <div class="summary-item">
                        <span class="label">Service:</span>
                        <span class="value"><?php echo htmlspecialchars($paiement['categorie_nom']); ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="label">Prestataire:</span>
                        <span class="value"><?php echo htmlspecialchars($paiement['prestataire_prenom'] . ' ' . $paiement['prestataire_nom']); ?></span>
                    </div>
                    <div class="summary-item highlight">
                        <span class="label">Montant à payer:</span>
                        <span class="value"><?php echo number_format($paiement['montant_total'], 0, ',', ' '); ?> FCFA</span>
                    </div>
                    <div class="summary-item">
                        <span class="label">Méthode:</span>
                        <span class="value"><?php echo $methode_info['titre']; ?></span>
                    </div>
                </div>
            </div>

            <!-- Instructions -->
            <div class="instructions-card">
                <h3><i class="fas fa-list-ol"></i> Instructions de paiement</h3>
                <ol class="instructions-list">
                    <?php foreach ($methode_info['etapes'] as $index => $etape): ?>
                        <li><?php echo $etape; ?></li>
                    <?php endforeach; ?>
                </ol>
            </div>

            <!-- Actions -->
            <?php if ($paiement['statut'] == 'en_attente'): ?>
                <div class="payment-actions">
                    <form method="POST" action="valider-paiement.php" class="inline-form">
                        <input type="hidden" name="paiement_id" value="<?php echo $paiement_id; ?>">
                        <button type="submit" class="btn btn-primary btn-large">
                            <i class="fas fa-check-circle"></i> J'ai effectué le paiement
                        </button>
                    </form>
                    <a href="mes-demandes.php" class="btn btn-secondary">Retour aux demandes</a>
                </div>
            <?php elseif ($paiement['statut'] == 'paye'): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <strong>Paiement confirmé !</strong><br>
                    Votre paiement a été validé. Le prestataire a été notifié.
                </div>
                <div class="payment-actions">
                    <a href="mes-demandes.php" class="btn btn-primary">Voir mes demandes</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

