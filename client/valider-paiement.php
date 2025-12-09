<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'client') {
    redirect(SITE_URL . '/index.php');
}

$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $paiement_id = intval($_POST['paiement_id'] ?? 0);
    
    if ($paiement_id > 0) {
        // Vérifier que le paiement appartient au client
        $stmt = $db->prepare("SELECT * FROM paiements WHERE id = ? AND client_id = ? AND statut = 'en_attente'");
        $stmt->execute([$paiement_id, $_SESSION['user_id']]);
        $paiement = $stmt->fetch();
        
        if ($paiement) {
            // Pour les paiements en espèces, on attend la confirmation du prestataire
            // Pour les autres méthodes, on marque comme payé (en production, il faudrait vérifier avec l'API)
            if ($paiement['methode_paiement'] == 'espece') {
                // Le statut reste en_attente jusqu'à confirmation du prestataire
                $_SESSION['success'] = 'Votre paiement en espèces sera confirmé par le prestataire lors de la prestation.';
            } else {
                // En production, ici on vérifierait avec l'API du service de paiement
                // Pour l'instant, on marque comme payé
                $stmt = $db->prepare("UPDATE paiements 
                                     SET statut = 'paye', 
                                         date_paiement = NOW()
                                     WHERE id = ?");
                $stmt->execute([$paiement_id]);
                
                // Mettre à jour le statut de la demande
                $stmt = $db->prepare("UPDATE demandes SET statut = 'acceptee' WHERE id = ?");
                $stmt->execute([$paiement['demande_id']]);
                
                $_SESSION['success'] = 'Paiement confirmé avec succès ! Le prestataire a été notifié.';
            }
        }
    }
}

redirect(SITE_URL . '/client/mes-demandes.php');

