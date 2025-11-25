<?php
/**
 * Configuration générale de NDAAMARÉ
 */

// Configuration de base
define('SITE_NAME', 'NDAAMARÉ');
define('SITE_URL', 'http://localhost/NDAMAREE');
define('SITE_EMAIL', 'contact@ndaamaree.sn');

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

