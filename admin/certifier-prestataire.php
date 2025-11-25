<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'admin') {
    redirect(SITE_URL . '/index.php');
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id == 0) {
    redirect(SITE_URL . '/admin/dashboard.php');
}

$db = Database::getInstance()->getConnection();

// Vérifier que le prestataire existe
$stmt = $db->prepare("SELECT * FROM prestataires WHERE id = ?");
$stmt->execute([$id]);
$prestataire = $stmt->fetch();

if (!$prestataire) {
    redirect(SITE_URL . '/admin/dashboard.php');
}

// Certifier le prestataire
$stmt = $db->prepare("UPDATE prestataires SET certifie = 1, statut = 'certifie', date_certification = NOW() WHERE id = ?");
$stmt->execute([$id]);

redirect(SITE_URL . '/admin/dashboard.php?success=prestataire_certifie');

