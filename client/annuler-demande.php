<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'client') {
    redirect(SITE_URL . '/index.php');
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id == 0) {
    redirect(SITE_URL . '/client/dashboard.php');
}

$db = Database::getInstance()->getConnection();

// Vérifier que la demande appartient au client
$stmt = $db->prepare("SELECT * FROM demandes WHERE id = ? AND client_id = ? AND statut IN ('en_attente', 'acceptee')");
$stmt->execute([$id, $_SESSION['user_id']]);
$demande = $stmt->fetch();

if (!$demande) {
    redirect(SITE_URL . '/client/dashboard.php');
}

// Annuler la demande
$stmt = $db->prepare("UPDATE demandes SET statut = 'annulee' WHERE id = ?");
$stmt->execute([$id]);

// Annuler le paiement
$stmt = $db->prepare("UPDATE paiements SET statut = 'annule' WHERE demande_id = ?");
$stmt->execute([$id]);

redirect(SITE_URL . '/client/dashboard.php?success=demande_annulee');

