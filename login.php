<?php
require_once 'config/config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user_type = sanitize($_POST['user_type'] ?? 'client');
    
    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs';
    } else {
        $db = Database::getInstance()->getConnection();
        
        if ($user_type == 'client') {
            $stmt = $db->prepare("SELECT * FROM clients WHERE email = ? AND statut = 'actif'");
        } elseif ($user_type == 'prestataire') {
            $stmt = $db->prepare("SELECT * FROM prestataires WHERE email = ? AND statut IN ('actif', 'certifie')");
        } else {
            $stmt = $db->prepare("SELECT * FROM administrateurs WHERE email = ? AND statut = 'actif'");
        }
        
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_type'] = $user_type;
            $_SESSION['user_name'] = $user['nom'] . ' ' . $user['prenom'];
            $_SESSION['user_email'] = $user['email'];
            
            // Mettre à jour la dernière connexion pour les prestataires
            if ($user_type == 'prestataire') {
                $updateStmt = $db->prepare("UPDATE prestataires SET date_derniere_connexion = NOW() WHERE id = ?");
                $updateStmt->execute([$user['id']]);
            }
            
            // Redirection selon le type d'utilisateur
            if ($user_type == 'client') {
                redirect(SITE_URL . '/client/dashboard.php');
            } elseif ($user_type == 'prestataire') {
                redirect(SITE_URL . '/prestataire/dashboard.php');
            } else {
                redirect(SITE_URL . '/admin/dashboard.php');
            }
        } else {
            $error = 'Email ou mot de passe incorrect';
        }
    }
}

$pageTitle = "Connexion";
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-box">
        <div class="auth-header">
            <h1><i class="fas fa-handshake"></i> Connexion</h1>
            <p>Connectez-vous à votre compte NDAAMARÉ</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="auth-form">
            <div class="form-group">
                <label>Type de compte</label>
                <select name="user_type" class="form-control" required>
                    <option value="client">Client</option>
                    <option value="prestataire">Prestataire</option>
                    <option value="admin">Administrateur</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="votre@email.com" required>
            </div>
            
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block btn-large">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </button>
        </form>
        
        <div class="auth-footer">
            <p>Pas encore de compte ? <a href="register.php" class="btn btn-register-link">S'inscrire</a></p>
            <p><a href="forgot-password.php" class="btn btn-forgot-password">Mot de passe oublié ?</a></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

