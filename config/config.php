<?php
/**
 * Configuration générale de NDAAMARÉ
 */

// Configuration de base
define('SITE_NAME', 'NDAAMARÉ');

// URL du site (détection automatique pour production, manuel pour développement)
if (isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] !== 'localhost') {
    // Production : détection automatique
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || 
                 (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')) 
                 ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    
    // Déterminer le chemin de base
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
    $basePath = '';
    
    // Si on est dans un sous-dossier (admin, client, prestataire), remonter d'un niveau
    if (strpos($scriptDir, '/admin') !== false || 
        strpos($scriptDir, '/client') !== false || 
        strpos($scriptDir, '/prestataire') !== false) {
        $basePath = dirname($scriptDir);
    } elseif ($scriptDir !== '/' && $scriptDir !== '\\' && $scriptDir !== '.') {
        $basePath = $scriptDir;
    }
    
    define('SITE_URL', rtrim($protocol . $host . $basePath, '/'));
} else {
    // Développement local : URL fixe
    define('SITE_URL', 'http://localhost/NDAMAREE');
}

define('SITE_EMAIL', 'contact@ndaamaree.sn');

// Configuration des réseaux sociaux
define('FACEBOOK_URL', 'https://www.facebook.com/ndaamaree'); // Remplacez par votre page Facebook
define('INSTAGRAM_URL', 'https://www.instagram.com/ndaamaree'); // Remplacez par votre compte Instagram
define('WHATSAPP_NUMBER', '221771234567'); // Remplacez par votre numéro WhatsApp (format: 221771234567 sans +)
define('WHATSAPP_MESSAGE', 'Bonjour, je souhaite en savoir plus sur NDAAMARÉ'); // Message par défaut

// Configuration des chemins
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('UPLOAD_URL', SITE_URL . '/uploads');

// Configuration des commissions
define('COMMISSION_RATE', 0.10); // 10% de commission
define('ABONNEMENT_MENSUEL', 2000); // 2000 FCFA par mois

// Configuration des fichiers
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/jpg']);

// Configuration de session
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
session_start();

// Timezone
date_default_timezone_set('Africa/Dakar');

// Inclusion de la base de données
require_once ROOT_PATH . '/config/database.php';

// Fonctions utilitaires
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_type']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('/NDAMAREE/index.php');
    }
}

function formatPrice($price) {
    return number_format($price, 0, ',', ' ') . ' FCFA';
}

function formatDate($date) {
    return date('d/m/Y à H:i', strtotime($date));
}

function getPhotoUrl($photo) {
    if (empty($photo)) {
        return null;
    }
    
    // Si c'est un data URI (data:image/...), retourner tel quel
    if (strpos($photo, 'data:image/') === 0) {
        return $photo;
    }
    
    // Si c'est déjà une URL complète (http:// ou https://), retourner tel quel
    if (filter_var($photo, FILTER_VALIDATE_URL)) {
        return $photo;
    }
    
    // Sinon, c'est un fichier local
    return UPLOAD_URL . '/' . $photo;
}

/**
 * Récupère l'URL du logo NDAAMARÉ
 * @return array ['url' => string, 'exists' => bool]
 */
function getLogoUrl() {
    $root_dir = dirname(__DIR__);
    $logo_file = '';
    $logo_url = '';
    
    // Emplacements à vérifier
    $locations = [
        $root_dir . '/assets/images/',
        $root_dir . '/',
        $root_dir . '/uploads/',
        $root_dir . '/images/'
    ];
    
    // Formats à vérifier (avec différentes casse)
    $formats = ['LOGO.jpg', 'LOGO.png', 'LOGO.jpeg', 'logo.png', 'logo.jpg', 'logo.jpeg', 'logo.svg', 'Logo.png', 'Logo.jpg', 'ndaamaree.png', 'ndaamaree.jpg'];
    
    // Chercher le logo
    foreach ($locations as $location) {
        if (is_dir($location)) {
            // D'abord chercher avec les formats exacts
            foreach ($formats as $format) {
                $file_path = $location . $format;
                if (file_exists($file_path)) {
                    // Déterminer l'URL relative
                    if (strpos($file_path, '/assets/images/') !== false || strpos($file_path, '\assets\images\\') !== false) {
                        $logo_url = SITE_URL . '/assets/images/' . $format;
                    } elseif (strpos($file_path, '/uploads/') !== false || strpos($file_path, '\uploads\\') !== false) {
                        $logo_url = SITE_URL . '/uploads/' . $format;
                    } elseif (strpos($file_path, '/images/') !== false || strpos($file_path, '\images\\') !== false) {
                        $logo_url = SITE_URL . '/images/' . $format;
                    } else {
                        $logo_url = SITE_URL . '/' . $format;
                    }
                    return ['url' => $logo_url, 'exists' => true];
                }
            }
            
            // Si pas trouvé, chercher tous les fichiers image dans le dossier
            if ($handle = opendir($location)) {
                while (false !== ($entry = readdir($handle))) {
                    if ($entry != "." && $entry != "..") {
                        $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
                        if (in_array($ext, ['png', 'jpg', 'jpeg', 'svg', 'gif', 'webp'])) {
                            $file_path = $location . $entry;
                            if (file_exists($file_path)) {
                                if (strpos($file_path, '/assets/images/') !== false || strpos($file_path, '\assets\images\\') !== false) {
                                    $logo_url = SITE_URL . '/assets/images/' . $entry;
                                } elseif (strpos($file_path, '/uploads/') !== false || strpos($file_path, '\uploads\\') !== false) {
                                    $logo_url = SITE_URL . '/uploads/' . $entry;
                                } else {
                                    $logo_url = SITE_URL . '/' . $entry;
                                }
                                closedir($handle);
                                return ['url' => $logo_url, 'exists' => true];
                            }
                        }
                    }
                }
                closedir($handle);
            }
        }
    }
    
    return ['url' => '', 'exists' => false];
}

/**
 * Génère l'URL WhatsApp avec message pré-rempli
 * @param string $message Message personnalisé (optionnel)
 * @return string URL WhatsApp
 */
function getWhatsAppUrl($message = null) {
    $number = defined('WHATSAPP_NUMBER') ? WHATSAPP_NUMBER : '221771234567';
    $defaultMessage = defined('WHATSAPP_MESSAGE') ? WHATSAPP_MESSAGE : 'Bonjour, je souhaite en savoir plus sur NDAAMARÉ';
    $msg = $message ? urlencode($message) : urlencode($defaultMessage);
    return "https://wa.me/{$number}?text={$msg}";
}

