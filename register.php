<?php
require_once 'config/config.php';

$error = '';
$success = '';
$user_type = isset($_GET['type']) ? sanitize($_GET['type']) : 'client';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_type = sanitize($_POST['user_type'] ?? 'client');
    $nom = sanitize($_POST['nom'] ?? '');
    $prenom = sanitize($_POST['prenom'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $telephone = sanitize($_POST['telephone'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $adresse = sanitize($_POST['adresse'] ?? '');
    $ville = sanitize($_POST['ville'] ?? '');
    $quartier = sanitize($_POST['quartier'] ?? '');
    
    // Validation
    if (empty($nom) || empty($prenom) || empty($email) || empty($telephone) || empty($password)) {
        $error = 'Veuillez remplir tous les champs obligatoires';
    } elseif ($password !== $password_confirm) {
        $error = 'Les mots de passe ne correspondent pas';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères';
    } else {
        $db = Database::getInstance()->getConnection();
        
        // Vérifier si l'email existe déjà
        if ($user_type == 'client') {
            $checkStmt = $db->prepare("SELECT id FROM clients WHERE email = ? OR telephone = ?");
        } else {
            $checkStmt = $db->prepare("SELECT id FROM prestataires WHERE email = ? OR telephone = ?");
        }
        $checkStmt->execute([$email, $telephone]);
        
        if ($checkStmt->fetch()) {
            $error = 'Cet email ou ce numéro de téléphone est déjà utilisé';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            if ($user_type == 'client') {
                $stmt = $db->prepare("INSERT INTO clients (nom, prenom, email, telephone, password, adresse, ville, quartier) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            } else {
                $specialite = sanitize($_POST['specialite'] ?? '');
                $description = sanitize($_POST['description'] ?? '');
                $stmt = $db->prepare("INSERT INTO prestataires (nom, prenom, email, telephone, password, adresse, ville, quartier, specialite, description) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            }
            
            try {
                if ($user_type == 'client') {
                    $stmt->execute([$nom, $prenom, $email, $telephone, $hashed_password, $adresse, $ville, $quartier]);
                } else {
                    $stmt->execute([$nom, $prenom, $email, $telephone, $hashed_password, $adresse, $ville, $quartier, $specialite, $description]);
                }
                
                $success = 'Inscription réussie ! Vous pouvez maintenant vous connecter.';
                $user_type = 'client'; // Reset pour afficher le formulaire client
            } catch (PDOException $e) {
                $error = 'Erreur lors de l\'inscription. Veuillez réessayer.';
            }
        }
    }
}

$pageTitle = "Inscription";
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-box auth-box-large">
        <div class="auth-header">
            <h1><i class="fas fa-user-plus"></i> Inscription</h1>
            <p>Créez votre compte <?php echo $user_type == 'prestataire' ? 'prestataire' : 'client'; ?> sur NDAAMARÉ</p>
        </div>
        
        <div class="user-type-selector">
            <a href="register.php?type=client" class="user-type-btn <?php echo $user_type == 'client' ? 'active' : ''; ?>">
                <i class="fas fa-user"></i> Client
            </a>
            <a href="register.php?type=prestataire" class="user-type-btn <?php echo $user_type == 'prestataire' ? 'active' : ''; ?>">
                <i class="fas fa-tools"></i> Prestataire
            </a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <p><a href="login.php">Se connecter maintenant</a></p>
            </div>
        <?php else: ?>
        
        <form method="POST" class="auth-form" enctype="multipart/form-data">
            <input type="hidden" name="user_type" value="<?php echo $user_type; ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" class="form-control" value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" class="form-control" value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" class="form-control" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Téléphone *</label>
                    <input type="tel" name="telephone" class="form-control" value="<?php echo isset($_POST['telephone']) ? htmlspecialchars($_POST['telephone']) : ''; ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Mot de passe *</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Confirmer le mot de passe *</label>
                    <input type="password" name="password_confirm" class="form-control" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Adresse</label>
                <input type="text" name="adresse" class="form-control" value="<?php echo isset($_POST['adresse']) ? htmlspecialchars($_POST['adresse']) : ''; ?>">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Ville</label>
                    <input type="text" name="ville" class="form-control" value="<?php echo isset($_POST['ville']) ? htmlspecialchars($_POST['ville']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Quartier</label>
                    <input type="text" name="quartier" class="form-control" value="<?php echo isset($_POST['quartier']) ? htmlspecialchars($_POST['quartier']) : ''; ?>">
                </div>
            </div>
            
            <?php if ($user_type == 'prestataire'): ?>
                <div class="form-group">
                    <label>Spécialité *</label>
                    <input type="text" name="specialite" class="form-control" placeholder="Ex: Plombier, Électricien..." value="<?php echo isset($_POST['specialite']) ? htmlspecialchars($_POST['specialite']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Description de vos services</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Décrivez vos compétences et expériences..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>
            <?php endif; ?>
            
            <button type="submit" class="btn btn-primary btn-block btn-large">
                <i class="fas fa-user-plus"></i> S'inscrire
            </button>
        </form>
        <?php endif; ?>
        
        <div class="auth-footer">
            <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

