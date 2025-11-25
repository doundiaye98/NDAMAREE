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
$stmt = $db->prepare("SELECT * FROM demandes WHERE id = ? AND prestataire_id = ? AND statut = 'en_cours'");
$stmt->execute([$id, $_SESSION['user_id']]);
$demande = $stmt->fetch();

if (!$demande) {
    redirect(SITE_URL . '/prestataire/dashboard.php');
}

// Terminer le service
$stmt = $db->prepare("UPDATE demandes SET statut = 'terminee', date_fin = NOW() WHERE id = ?");
$stmt->execute([$id]);

// Mettre à jour le paiement
$stmt = $db->prepare("UPDATE paiements SET statut = 'paye', date_paiement = NOW() WHERE demande_id = ?");
$stmt->execute([$id]);

redirect(SITE_URL . '/prestataire/dashboard.php?success=service_termine');

