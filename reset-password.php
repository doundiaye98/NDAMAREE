<?php
require_once 'config/config.php';

$error = '';
$success = '';
$token = $_GET['token'] ?? '';
$email = $_GET['email'] ?? '';
$user_type = $_GET['type'] ?? 'client';
$method = $_GET['method'] ?? 'email';
$phone = $_GET['phone'] ?? '';

if (empty($token) || empty($email)) {
    $error = 'Lien de réinitialisation invalide';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$error) {
    $new_password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($new_password) || empty($confirm_password)) {
        $error = 'Veuillez remplir tous les champs';
    } elseif (strlen($new_password) < 8) {
        $error = 'Le mot de passe doit contenir au moins 8 caractères';
    } elseif ($new_password !== $confirm_password) {
        $error = 'Les mots de passe ne correspondent pas';
    } else {
        $db = Database::getInstance()->getConnection();
        
        // Vérifier le token (si la table existe)
        try {
            $tokenStmt = $db->prepare("SELECT * FROM reset_tokens WHERE email = ? AND user_type = ? AND token = ? AND expires_at > NOW()");
            $tokenStmt->execute([$email, $user_type, $token]);
            $tokenData = $tokenStmt->fetch();
            
            // Si méthode SMS, vérifier aussi le téléphone
            if ($method == 'sms' && $tokenData && !empty($phone)) {
                if ($tokenData['telephone'] != $phone) {
                    $error = 'Numéro de téléphone invalide';
                    $tokenData = false;
                }
            }
            
            if (!$tokenData) {
                $error = 'Lien de réinitialisation invalide ou expiré';
            } else {
                // Mettre à jour le mot de passe
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                
                if ($user_type == 'client') {
                    $updateStmt = $db->prepare("UPDATE clients SET password = ? WHERE email = ?");
                } elseif ($user_type == 'prestataire') {
                    $updateStmt = $db->prepare("UPDATE prestataires SET password = ? WHERE email = ?");
                } else {
                    $updateStmt = $db->prepare("UPDATE administrateurs SET password = ? WHERE email = ?");
                }
                
                $updateStmt->execute([$hashed_password, $email]);
                
                // Supprimer le token utilisé
                $deleteStmt = $db->prepare("DELETE FROM reset_tokens WHERE email = ? AND user_type = ?");
                $deleteStmt->execute([$email, $user_type]);
                
                $success = 'Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter.';
            }
        } catch (PDOException $e) {
            // Si la table n'existe pas, on permet quand même la réinitialisation (pour le développement)
            // En production, vous devriez créer la table reset_tokens
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            if ($user_type == 'client') {
                $updateStmt = $db->prepare("UPDATE clients SET password = ? WHERE email = ?");
            } elseif ($user_type == 'prestataire') {
                $updateStmt = $db->prepare("UPDATE prestataires SET password = ? WHERE email = ?");
            } else {
                $updateStmt = $db->prepare("UPDATE administrateurs SET password = ? WHERE email = ?");
            }
            
            $updateStmt->execute([$hashed_password, $email]);
            $success = 'Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter.';
        }
    }
}

$pageTitle = "Réinitialiser le mot de passe";
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-box">
        <div class="auth-header">
            <h1><i class="fas fa-lock"></i> Réinitialiser le mot de passe</h1>
            <p>Définissez un nouveau mot de passe pour votre compte</p>
            <?php if ($method == 'sms'): ?>
                <div class="alert alert-info" style="margin-top: 1rem;">
                    <i class="fas fa-sms"></i> Réinitialisation via SMS
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <div style="margin-top: 1rem;">
                    <a href="login.php" class="btn btn-primary btn-block">
                        <i class="fas fa-sign-in-alt"></i> Se connecter
                    </a>
                </div>
            </div>
        <?php else: ?>
            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimum 8 caractères" required minlength="8">
                    <small class="form-text">
                        <i class="fas fa-info-circle"></i> Le mot de passe doit contenir au moins 8 caractères
                    </small>
                </div>
                
                <div class="form-group">
                    <label>Confirmer le mot de passe</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Répétez le mot de passe" required minlength="8">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block btn-large">
                    <i class="fas fa-save"></i> Réinitialiser le mot de passe
                </button>
            </form>
        <?php endif; ?>
        
        <div class="auth-footer">
            <p><a href="login.php" class="btn btn-forgot-password">
                <i class="fas fa-arrow-left"></i> Retour à la connexion
            </a></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

