<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'client') {
    redirect(SITE_URL . '/index.php');
}

$error = '';
$success = '';
$db = Database::getInstance()->getConnection();

// Récupérer les catégories
$stmt = $db->query("SELECT * FROM categories WHERE statut = 'actif' ORDER BY nom");
$categories = $stmt->fetchAll();

// Récupérer les informations du client
$stmt = $db->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$client = $stmt->fetch();

// Si un prestataire est sélectionné
$prestataire_id = isset($_GET['prestataire']) ? intval($_GET['prestataire']) : 0;
$prestataire = null;
if ($prestataire_id > 0) {
    $stmt = $db->prepare("SELECT * FROM prestataires WHERE id = ? AND certifie = 1 AND statut = 'actif'");
    $stmt->execute([$prestataire_id]);
    $prestataire = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $categorie_id = intval($_POST['categorie_id'] ?? 0);
    $prestataire_id = intval($_POST['prestataire_id'] ?? 0);
    $titre = sanitize($_POST['titre'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $adresse = sanitize($_POST['adresse'] ?? '');
    $ville = sanitize($_POST['ville'] ?? '');
    $quartier = sanitize($_POST['quartier'] ?? '');
    
    if (empty($titre) || empty($description) || empty($adresse) || $categorie_id == 0 || $prestataire_id == 0) {
        $error = 'Veuillez remplir tous les champs obligatoires';
    } else {
        // Récupérer le prix du prestataire pour cette catégorie
        $stmt = $db->prepare("SELECT prix FROM prestataire_categories WHERE prestataire_id = ? AND categorie_id = ?");
        $stmt->execute([$prestataire_id, $categorie_id]);
        $prixData = $stmt->fetch();
        
        if (!$prixData) {
            // Utiliser le prix d'intervention par défaut
            $stmt = $db->prepare("SELECT prix_intervention FROM prestataires WHERE id = ?");
            $stmt->execute([$prestataire_id]);
            $prestataireData = $stmt->fetch();
            $prix_estime = $prestataireData['prix_intervention'];
        } else {
            $prix_estime = $prixData['prix'];
        }
        
        $commission = $prix_estime * COMMISSION_RATE;
        $prix_total = $prix_estime;
        
        // Créer la demande
        $stmt = $db->prepare("INSERT INTO demandes (client_id, prestataire_id, categorie_id, titre, description, adresse, ville, quartier, prix_estime, commission, prix_total) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        try {
            $stmt->execute([$_SESSION['user_id'], $prestataire_id, $categorie_id, $titre, $description, $adresse, $ville, $quartier, $prix_estime, $commission, $prix_total]);
            
            $demande_id = $db->lastInsertId();
            
            // Rediriger vers la page de paiement
            redirect(SITE_URL . '/client/paiement.php?demande=' . $demande_id);
        } catch (PDOException $e) {
            $error = 'Erreur lors de la création de la demande. Veuillez réessayer.';
        }
    }
}

$pageTitle = "Nouvelle demande";
include '../includes/header.php';
?>

<section class="form-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-plus-circle"></i> Nouvelle demande de service</h1>
            <p>Créez une demande pour un service</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <p><a href="mes-demandes.php">Voir mes demandes</a></p>
            </div>
        <?php else: ?>
        
        <div class="form-container">
            <form method="POST" class="main-form">
                <input type="hidden" name="prestataire_id" id="prestataire_id" value="<?php echo $prestataire_id; ?>">
                
                <div class="form-group">
                    <label>Catégorie de service *</label>
                    <select name="categorie_id" id="categorie_id" class="form-control" required>
                        <option value="">Sélectionner une catégorie</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>">
                                <?php echo htmlspecialchars($cat['nom']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <?php if ($prestataire): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        Vous créez une demande pour <strong><?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?></strong>
                    </div>
                <?php else: ?>
                    <div class="form-group">
                        <label>Prestataire *</label>
                        <select name="prestataire_id_select" id="prestataire_id_select" class="form-control" required disabled>
                            <option value="">Sélectionner d'abord une catégorie</option>
                        </select>
                        <small class="form-text" style="display: block; margin-top: 0.5rem; color: #6b7280;">
                            <i class="fas fa-info-circle"></i> 
                            Les prestataires seront chargés automatiquement selon la catégorie sélectionnée
                        </small>
                    </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Titre de la demande *</label>
                    <input type="text" name="titre" class="form-control" placeholder="Ex: Réparation robinet cassé" required>
                </div>
                
                <div class="form-group">
                    <label>Description détaillée *</label>
                    <textarea name="description" class="form-control" rows="5" placeholder="Décrivez votre problème ou besoin..." required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Adresse complète *</label>
                    <input type="text" name="adresse" class="form-control" value="<?php echo htmlspecialchars($client['adresse']); ?>" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="ville" class="form-control" value="<?php echo htmlspecialchars($client['ville']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Quartier</label>
                        <input type="text" name="quartier" class="form-control" value="<?php echo htmlspecialchars($client['quartier']); ?>">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-large">
                        <i class="fas fa-check"></i> Créer la demande
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
// Charger les prestataires selon la catégorie
document.addEventListener('DOMContentLoaded', function() {
    const categorieSelect = document.getElementById('categorie_id');
    const prestataireSelect = document.getElementById('prestataire_id_select');
    const prestataireHidden = document.getElementById('prestataire_id');
    
    if (categorieSelect && prestataireSelect) {
        categorieSelect.addEventListener('change', function() {
            const categorieId = this.value;
            
            // Réinitialiser le select
            prestataireSelect.innerHTML = '<option value="">Chargement...</option>';
            prestataireSelect.disabled = true;
            
            if (categorieId) {
                // Afficher un indicateur de chargement
                prestataireSelect.innerHTML = '<option value="">Chargement des prestataires...</option>';
                
                fetch(`../api/get-prestataires.php?categorie=${categorieId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Erreur réseau');
                        }
                        return response.json();
                    })
                    .then(data => {
                        prestataireSelect.innerHTML = '<option value="">Sélectionner un prestataire</option>';
                        
                        if (data.error) {
                            console.error('Erreur API:', data.error);
                            prestataireSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                            return;
                        }
                        
                        const prestataires = data.prestataires || data;
                        
                        if (prestataires.length === 0) {
                            prestataireSelect.innerHTML = '<option value="">Aucun prestataire disponible</option>';
                        } else {
                            prestataires.forEach(prestataire => {
                                const option = document.createElement('option');
                                option.value = prestataire.id;
                                const prix = prestataire.prix || prestataire.prix_intervention || '0';
                                const note = prestataire.note_moyenne ? ` ⭐${prestataire.note_moyenne}` : '';
                                option.textContent = `${prestataire.prenom} ${prestataire.nom} - ${prix} FCFA${note}`;
                                prestataireSelect.appendChild(option);
                            });
                        }
                        
                        prestataireSelect.disabled = false;
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        prestataireSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                        prestataireSelect.disabled = false;
                    });
            } else {
                prestataireSelect.innerHTML = '<option value="">Sélectionner d\'abord une catégorie</option>';
                prestataireSelect.disabled = true;
            }
            
            // Réinitialiser le champ hidden
            if (prestataireHidden) {
                prestataireHidden.value = '';
            }
        });
    }
    
    // Mettre à jour le champ hidden quand un prestataire est sélectionné
    if (prestataireSelect && prestataireHidden) {
        prestataireSelect.addEventListener('change', function() {
            prestataireHidden.value = this.value;
        });
    }
});
</script>

<?php include '../includes/footer.php'; ?>

