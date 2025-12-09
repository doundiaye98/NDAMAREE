<?php
require_once 'config/config.php';

$error = '';
$success = '';
$recovery_method = $_POST['recovery_method'] ?? 'email';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $recovery_method = sanitize($_POST['recovery_method'] ?? 'email');
    $user_type = sanitize($_POST['user_type'] ?? 'client');
    $email = sanitize($_POST['email'] ?? '');
    $telephone = sanitize($_POST['telephone'] ?? '');
    
    // Validation selon la méthode choisie
    if ($recovery_method == 'email') {
        if (empty($email)) {
            $error = 'Veuillez entrer votre adresse email';
        }
    } else {
        if (empty($telephone)) {
            $error = 'Veuillez entrer votre numéro de téléphone';
        } else {
            // Nettoyer le numéro de téléphone (enlever espaces, tirets, etc.)
            $telephone = preg_replace('/[^0-9+]/', '', $telephone);
        }
    }
    
    if (!$error) {
        $db = Database::getInstance()->getConnection();
        
        // Vérifier si l'utilisateur existe selon la méthode choisie
        if ($recovery_method == 'email') {
            if ($user_type == 'client') {
                $stmt = $db->prepare("SELECT * FROM clients WHERE email = ? AND statut = 'actif'");
            } elseif ($user_type == 'prestataire') {
                $stmt = $db->prepare("SELECT * FROM prestataires WHERE email = ? AND statut IN ('actif', 'certifie')");
            } else {
                $stmt = $db->prepare("SELECT * FROM administrateurs WHERE email = ? AND statut = 'actif'");
            }
            $stmt->execute([$email]);
        } else {
            if ($user_type == 'client') {
                $stmt = $db->prepare("SELECT * FROM clients WHERE telephone = ? AND statut = 'actif'");
            } elseif ($user_type == 'prestataire') {
                $stmt = $db->prepare("SELECT * FROM prestataires WHERE telephone = ? AND statut IN ('actif', 'certifie')");
            } else {
                $stmt = $db->prepare("SELECT * FROM administrateurs WHERE telephone = ? AND statut = 'actif'");
            }
            $stmt->execute([$telephone]);
        }
        
        $user = $stmt->fetch();
        
        // Si méthode SMS, récupérer l'email pour le token
        if ($user && $recovery_method == 'sms') {
            $email = $user['email'];
        }
        
        if ($user) {
            // Générer un token/code de réinitialisation
            if ($recovery_method == 'email') {
                $token = bin2hex(random_bytes(32));
            } else {
                // Code SMS à 6 chiffres
                $token = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
            }
            
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Stocker le token dans la base de données
            try {
                $tokenStmt = $db->prepare("INSERT INTO reset_tokens (email, user_type, token, expires_at, recovery_method, telephone) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE token = ?, expires_at = ?, recovery_method = ?, telephone = ?");
                $tokenStmt->execute([$email, $user_type, $token, $expires, $recovery_method, $telephone, $token, $expires, $recovery_method, $telephone]);
                
                if ($recovery_method == 'email') {
                    // En production, vous enverriez un email ici avec le lien de réinitialisation
                    $reset_link = SITE_URL . '/reset-password.php?token=' . $token . '&email=' . urlencode($email) . '&type=' . $user_type . '&method=email';
                    $success = 'Un lien de réinitialisation a été envoyé à votre adresse email. <a href="' . $reset_link . '" style="color: #2563eb; text-decoration: underline;">Cliquez ici pour réinitialiser votre mot de passe</a>';
                } else {
                    // En production, vous enverriez un SMS ici avec le code
                    // Pour le développement, on affiche le code
                    $success = 'Un code de réinitialisation a été envoyé à votre numéro de téléphone. <br><strong>Code (pour test) : ' . $token . '</strong><br><a href="reset-password.php?token=' . $token . '&email=' . urlencode($email) . '&type=' . $user_type . '&method=sms&phone=' . urlencode($telephone) . '" style="color: #2563eb; text-decoration: underline;">Cliquez ici pour réinitialiser votre mot de passe</a>';
                }
            } catch (PDOException $e) {
                $error = 'Erreur lors de la génération du token. Veuillez contacter l\'administrateur.';
            }
        } else {
            if ($recovery_method == 'email') {
                $error = 'Aucun compte trouvé avec cet email';
            } else {
                $error = 'Aucun compte trouvé avec ce numéro de téléphone';
            }
        }
    }
}

$pageTitle = "Mot de passe oublié";
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-box">
        <div class="auth-header">
            <h1><i class="fas fa-key"></i> Mot de passe oublié</h1>
            <p>Choisissez comment vous souhaitez récupérer votre mot de passe</p>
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
        
        <form method="POST" class="auth-form" id="recoveryForm">
            <div class="form-group">
                <label>Type de compte</label>
                <select name="user_type" class="form-control" required>
                    <option value="client">Client</option>
                    <option value="prestataire">Prestataire</option>
                    <option value="admin">Administrateur</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Méthode de récupération</label>
                <div class="recovery-method-selector">
                    <label class="recovery-option">
                        <input type="radio" name="recovery_method" value="email" <?php echo $recovery_method == 'email' ? 'checked' : ''; ?>>
                        <div class="recovery-option-content">
                            <i class="fas fa-envelope"></i>
                            <span>Email</span>
                        </div>
                    </label>
                    <label class="recovery-option">
                        <input type="radio" name="recovery_method" value="sms" <?php echo $recovery_method == 'sms' ? 'checked' : ''; ?>>
                        <div class="recovery-option-content">
                            <i class="fas fa-sms"></i>
                            <span>SMS</span>
                        </div>
                    </label>
                </div>
            </div>
            
            <div class="form-group" id="email-group" style="<?php echo $recovery_method == 'sms' ? 'display: none;' : ''; ?>">
                <label>Email</label>
                <input type="email" name="email" id="email-input" class="form-control" placeholder="votre@email.com" <?php echo $recovery_method == 'email' ? 'required' : ''; ?>>
                <small class="form-text">
                    <i class="fas fa-info-circle"></i> Nous vous enverrons un lien pour réinitialiser votre mot de passe
                </small>
            </div>
            
            <div class="form-group" id="phone-group" style="<?php echo $recovery_method == 'email' ? 'display: none;' : ''; ?>">
                <label>Numéro de téléphone</label>
                <input type="tel" name="telephone" id="phone-input" class="form-control" placeholder="+221 77 123 45 67" <?php echo $recovery_method == 'sms' ? 'required' : ''; ?>>
                <small class="form-text">
                    <i class="fas fa-info-circle"></i> Nous vous enverrons un code par SMS pour réinitialiser votre mot de passe
                </small>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block btn-large">
                <i class="fas fa-paper-plane"></i> 
                <span id="submit-text"><?php echo $recovery_method == 'email' ? 'Envoyer le lien' : 'Envoyer le code SMS'; ?></span>
            </button>
        </form>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const emailRadio = document.querySelector('input[value="email"]');
            const smsRadio = document.querySelector('input[value="sms"]');
            const emailGroup = document.getElementById('email-group');
            const phoneGroup = document.getElementById('phone-group');
            const emailInput = document.getElementById('email-input');
            const phoneInput = document.getElementById('phone-input');
            const submitText = document.getElementById('submit-text');
            
            function toggleFields() {
                if (emailRadio.checked) {
                    emailGroup.style.display = 'block';
                    phoneGroup.style.display = 'none';
                    emailInput.required = true;
                    phoneInput.required = false;
                    submitText.textContent = 'Envoyer le lien';
                } else {
                    emailGroup.style.display = 'none';
                    phoneGroup.style.display = 'block';
                    emailInput.required = false;
                    phoneInput.required = true;
                    submitText.textContent = 'Envoyer le code SMS';
                }
            }
            
            emailRadio.addEventListener('change', toggleFields);
            smsRadio.addEventListener('change', toggleFields);
        });
        </script>
        
        <div class="auth-footer">
            <p><a href="login.php" class="btn btn-forgot-password">
                <i class="fas fa-arrow-left"></i> Retour à la connexion
            </a></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
