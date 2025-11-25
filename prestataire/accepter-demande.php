<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'prestataire') {
    redirect(SITE_URL . '/index.php');
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id == 0) {
    redirect(SITE_URL . '/prestataire/dashboard.php');
}

$db = Database::getInstance()->getConnection();

// Vérifier que la demande appartient au prestataire
$stmt = $db->prepare("SELECT * FROM demandes WHERE id = ? AND prestataire_id = ? AND statut = 'en_attente'");
$stmt->execute([$id, $_SESSION['user_id']]);
$demande = $stmt->fetch();

if (!$demande) {
    redirect(SITE_URL . '/prestataire/dashboard.php');
}

// Accepter la demande
$stmt = $db->prepare("UPDATE demandes SET statut = 'acceptee', date_acceptation = NOW() WHERE id = ?");
$stmt->execute([$id]);

redirect(SITE_URL . '/prestataire/dashboard.php?success=demande_acceptee');

