<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'client') {
    redirect(SITE_URL . '/index.php');
}

$db = Database::getInstance()->getConnection();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $demande_id = intval($_POST['demande_id'] ?? 0);
    $methode_paiement = sanitize($_POST['methode_paiement'] ?? '');
    $numero_telephone = sanitize($_POST['numero_telephone'] ?? '');
    
    // Vérifier que la demande appartient au client
    $stmt = $db->prepare("SELECT d.*, pa.id as paiement_id, pa.statut as paiement_statut
                         FROM demandes d
                         LEFT JOIN paiements pa ON d.id = pa.demande_id
                         WHERE d.id = ? AND d.client_id = ?");
    $stmt->execute([$demande_id, $_SESSION['user_id']]);
    $demande = $stmt->fetch();
    
    if (!$demande) {
        $error = 'Demande introuvable';
    } elseif ($demande['paiement_statut'] == 'paye') {
        $error = 'Cette demande a déjà été payée';
    } elseif (empty($methode_paiement)) {
        $error = 'Veuillez sélectionner une méthode de paiement';
    } else {
        // Vérifications selon la méthode
        if (in_array($methode_paiement, ['orange_money', 'free_money', 'wave']) && empty($numero_telephone)) {
            $error = 'Veuillez entrer votre numéro de téléphone';
        } elseif ($methode_paiement == 'carte_bancaire') {
            $numero_carte = sanitize($_POST['numero_carte'] ?? '');
            $date_expiration = sanitize($_POST['date_expiration'] ?? '');
            $cvv = sanitize($_POST['cvv'] ?? '');
            $nom_carte = sanitize($_POST['nom_carte'] ?? '');
            
            if (empty($numero_carte) || empty($date_expiration) || empty($cvv) || empty($nom_carte)) {
                $error = 'Veuillez remplir tous les champs de la carte bancaire';
            }
        }
        
        if (empty($error)) {
            try {
                $db->beginTransaction();
                
                // Générer une référence de paiement unique
                $reference_paiement = 'NDA' . str_pad($demande_id, 6, '0', STR_PAD_LEFT) . time();
                
                // Vérifier si un paiement existe déjà
                if ($demande['paiement_id']) {
                    // Mettre à jour le paiement existant
                    $stmt = $db->prepare("UPDATE paiements 
                                         SET methode_paiement = ?, 
                                             numero_telephone = ?,
                                             reference_paiement = ?,
                                             statut = 'en_attente',
                                             date_creation = NOW()
                                         WHERE id = ?");
                    $stmt->execute([$methode_paiement, $numero_telephone, $reference_paiement, $demande['paiement_id']]);
                    $paiement_id = $demande['paiement_id'];
                } else {
                    // Créer un nouveau paiement
                    $stmt = $db->prepare("INSERT INTO paiements 
                                         (demande_id, client_id, prestataire_id, montant_total, commission, montant_prestataire, 
                                          methode_paiement, numero_telephone, reference_paiement, statut)
                                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'en_attente')");
                    $stmt->execute([
                        $demande_id,
                        $_SESSION['user_id'],
                        $demande['prestataire_id'],
                        $demande['prix_total'],
                        $demande['commission'],
                        $demande['prix_total'] - $demande['commission'],
                        $methode_paiement,
                        $numero_telephone,
                        $reference_paiement
                    ]);
                    $paiement_id = $db->lastInsertId();
                }
                
                $db->commit();
                
                // Rediriger vers la page de confirmation avec instructions
                redirect(SITE_URL . '/client/instructions-paiement.php?paiement=' . $paiement_id);
                
            } catch (PDOException $e) {
                $db->rollBack();
                $error = 'Erreur lors de l\'enregistrement du paiement. Veuillez réessayer.';
            }
        }
    }
}

// Si erreur, rediriger vers la page de paiement
if ($error) {
    $_SESSION['error'] = $error;
    redirect(SITE_URL . '/client/paiement.php?demande=' . ($demande_id ?? 0));
}

redirect(SITE_URL . '/client/dashboard.php');

