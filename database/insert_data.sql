-- ============================================
-- NDAAMARÉ - Insertion de données de test
-- ============================================

USE ndaamaree;

-- Insertion de clients
INSERT INTO clients (nom, prenom, email, telephone, password, adresse, ville, quartier) VALUES
('Diop', 'Fatou', 'fatou.diop@example.com', '+221771234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Avenue Cheikh Anta Diop', 'Dakar', 'Almadies'),
('Ndiaye', 'Moussa', 'moussa.ndiaye@example.com', '+221771234568', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rue 10', 'Pikine', 'Thiaroye'),
('Ba', 'Aissatou', 'aissatou.ba@example.com', '+221771234569', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Boulevard Général de Gaulle', 'Dakar', 'Plateau'),
('Sall', 'Ibrahima', 'ibrahima.sall@example.com', '+221771234570', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Avenue Blaise Diagne', 'Rufisque', 'Centre'),
('Diallo', 'Mariama', 'mariama.diallo@example.com', '+221771234571', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rue 15', 'Dakar', 'Mermoz');

-- Insertion de prestataires (certains certifiés, d'autres en attente)
INSERT INTO prestataires (nom, prenom, email, telephone, password, adresse, ville, quartier, specialite, description, prix_intervention, annee_experience, certifie, statut, date_certification) VALUES
('Thiam', 'Mamadou', 'mamadou.thiam@example.com', '+221771234572', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Avenue Cheikh Anta Diop', 'Dakar', 'Almadies', 'Plombier', 'Plombier expérimenté avec 8 ans d\'expérience. Spécialisé dans la réparation de robinets, fuites d\'eau, installation de sanitaires.', 5000.00, 8, 1, 'certifie', NOW()),
('Cissé', 'Ibrahima', 'ibrahima.cisse@example.com', '+221771234573', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rue 10', 'Pikine', 'Thiaroye', 'Électricien', 'Électricien certifié, intervention rapide pour tous problèmes électriques. Installation, réparation, dépannage.', 6000.00, 10, 1, 'certifie', NOW()),
('Ndiaye', 'Serigne', 'serigne.ndiaye@example.com', '+221771234574', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Boulevard Général de Gaulle', 'Dakar', 'Plateau', 'Menuisier', 'Menuisier professionnel, fabrication sur mesure, réparation de meubles, portes et fenêtres.', 8000.00, 12, 1, 'certifie', NOW()),
('Fall', 'Amadou', 'amadou.fall@example.com', '+221771234575', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Avenue Blaise Diagne', 'Rufisque', 'Centre', 'Peintre', 'Peintre en bâtiment, intérieur et extérieur. Travaux soignés, finitions impeccables.', 7000.00, 6, 1, 'certifie', NOW()),
('Sarr', 'Ousmane', 'ousmane.sarr@example.com', '+221771234576', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rue 15', 'Dakar', 'Mermoz', 'Maçon', 'Maçon expérimenté, construction, rénovation, enduit, carrelage. Travaux de qualité garantis.', 9000.00, 15, 1, 'certifie', NOW()),
('Diouf', 'Modou', 'modou.diouf@example.com', '+221771234577', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Avenue Cheikh Anta Diop', 'Dakar', 'Almadies', 'Climatisation', 'Technicien en climatisation, installation, réparation, entretien. Marques principales supportées.', 10000.00, 7, 1, 'certifie', NOW()),
('Gueye', 'Pape', 'pape.gueye@example.com', '+221771234578', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rue 20', 'Dakar', 'Ouakam', 'Jardinier', 'Jardinier paysagiste, entretien de jardins, tonte, taille, plantation. Service régulier disponible.', 4000.00, 5, 1, 'certifie', NOW()),
('Kane', 'Cheikh', 'cheikh.kane@example.com', '+221771234579', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Boulevard Général de Gaulle', 'Dakar', 'Plateau', 'Nettoyage', 'Service de nettoyage professionnel, ménage, bureaux, après travaux. Équipe qualifiée.', 5000.00, 4, 1, 'certifie', NOW()),
('Sy', 'Abdoulaye', 'abdoulaye.sy@example.com', '+221771234580', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Avenue Blaise Diagne', 'Rufisque', 'Centre', 'Serrurier', 'Serrurier professionnel, ouverture de portes, installation de serrures, sécurité. Intervention 24/7.', 8000.00, 9, 1, 'certifie', NOW()),
('Faye', 'Moussa', 'moussa.faye@example.com', '+221771234581', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rue 25', 'Pikine', 'Thiaroye', 'Électricien', 'Électricien spécialisé en installation électrique complète, tableau électrique, éclairage LED.', 6500.00, 8, 1, 'certifie', NOW()),
('Toure', 'Aliou', 'aliou.toure@example.com', '+221771234582', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Avenue Cheikh Anta Diop', 'Dakar', 'Almadies', 'Plombier', 'Plombier expert, installation complète, rénovation de salles de bain, chauffage.', 5500.00, 11, 1, 'certifie', NOW()),
('Ba', 'Samba', 'samba.ba@example.com', '+221771234583', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rue 30', 'Dakar', 'Mermoz', 'Menuisier', 'Menuisier ébéniste, création de meubles sur mesure, restauration, agencement intérieur.', 8500.00, 14, 1, 'certifie', NOW()),
('Niang', 'Demba', 'demba.niang@example.com', '+221771234584', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Boulevard Général de Gaulle', 'Dakar', 'Plateau', 'Peintre', 'Peintre décorateur, faux plafonds, décoration intérieure, finitions artistiques.', 7500.00, 9, 1, 'certifie', NOW()),
('Seck', 'Mamadou', 'mamadou.seck@example.com', '+221771234585', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Avenue Blaise Diagne', 'Rufisque', 'Centre', 'Maçon', 'Maçon spécialisé en carrelage, faïence, revêtement de sols et murs. Travaux soignés.', 9500.00, 13, 1, 'certifie', NOW()),
('Diop', 'Khadim', 'khadim.diop@example.com', '+221771234586', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rue 35', 'Pikine', 'Thiaroye', 'Climatisation', 'Technicien frigoriste, climatisation centrale, pompe à chaleur, maintenance préventive.', 11000.00, 10, 1, 'certifie', NOW()),
('Sow', 'Babacar', 'babacar.sow@example.com', '+221771234587', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Avenue Cheikh Anta Diop', 'Dakar', 'Almadies', 'Jardinier', 'Jardinier paysagiste, création de jardins, irrigation automatique, éclairage extérieur.', 4500.00, 6, 1, 'certifie', NOW()),
('Camara', 'Lamine', 'lamine.camara@example.com', '+221771234588', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rue 40', 'Dakar', 'Ouakam', 'Nettoyage', 'Service de nettoyage industriel, vitres, moquettes, désinfection. Équipe professionnelle.', 5500.00, 5, 1, 'certifie', NOW()),
('Diallo', 'Moussa', 'moussa.diallo@example.com', '+221771234589', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Boulevard Général de Gaulle', 'Dakar', 'Plateau', 'Serrurier', 'Serrurier métallier, portes blindées, grilles, portails automatiques, sécurité renforcée.', 9000.00, 12, 1, 'certifie', NOW()),
('Mbaye', 'Omar', 'omar.mbaye@example.com', '+221771234590', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Avenue Blaise Diagne', 'Rufisque', 'Centre', 'Électronique', 'Réparateur d\'appareils électroniques, TV, ordinateurs, smartphones, électroménager.', 7000.00, 8, 0, 'en_attente', NULL),
('Thiam', 'Youssou', 'youssou.thiam@example.com', '+221771234591', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rue 45', 'Dakar', 'Mermoz', 'Plombier', 'Plombier débutant, recherche d\'expérience. Disponible pour petits travaux.', 4000.00, 1, 0, 'en_attente', NULL);

-- Liaison prestataires-catégories
INSERT INTO prestataire_categories (prestataire_id, categorie_id, prix, description) VALUES
-- Plomberie (catégorie 1)
(1, 1, 5000.00, 'Réparation et installation de plomberie'),
(11, 1, 5500.00, 'Installation complète et rénovation'),
(20, 1, 4000.00, 'Petits travaux de plomberie'),
-- Électricité (catégorie 2)
(2, 2, 6000.00, 'Dépannage et installation électrique'),
(10, 2, 6500.00, 'Installation électrique complète'),
-- Menuiserie (catégorie 3)
(3, 3, 8000.00, 'Menuiserie sur mesure'),
(12, 3, 8500.00, 'Ébénisterie et restauration'),
-- Peinture (catégorie 4)
(4, 4, 7000.00, 'Peinture intérieure et extérieure'),
(13, 4, 7500.00, 'Décoration et finitions'),
-- Maçonnerie (catégorie 5)
(5, 5, 9000.00, 'Construction et rénovation'),
(14, 5, 9500.00, 'Carrelage et revêtements'),
-- Climatisation (catégorie 6)
(6, 6, 10000.00, 'Installation et réparation'),
(15, 6, 11000.00, 'Climatisation centrale'),
-- Jardinage (catégorie 7)
(7, 7, 4000.00, 'Entretien de jardins'),
(16, 7, 4500.00, 'Paysagisme et création'),
-- Nettoyage (catégorie 8)
(8, 8, 5000.00, 'Nettoyage professionnel'),
(17, 8, 5500.00, 'Nettoyage industriel'),
-- Serrurerie (catégorie 9)
(9, 9, 8000.00, 'Serrurerie générale'),
(18, 9, 9000.00, 'Serrurerie métallier'),
-- Électronique (catégorie 10)
(19, 10, 7000.00, 'Réparation électronique');

-- Mise à jour des notes moyennes et nombre d'avis pour les prestataires certifiés
UPDATE prestataires SET note_moyenne = 4.5, nombre_avis = 12 WHERE id = 1;
UPDATE prestataires SET note_moyenne = 4.8, nombre_avis = 25 WHERE id = 2;
UPDATE prestataires SET note_moyenne = 4.7, nombre_avis = 18 WHERE id = 3;
UPDATE prestataires SET note_moyenne = 4.3, nombre_avis = 15 WHERE id = 4;
UPDATE prestataires SET note_moyenne = 4.9, nombre_avis = 30 WHERE id = 5;
UPDATE prestataires SET note_moyenne = 4.6, nombre_avis = 20 WHERE id = 6;
UPDATE prestataires SET note_moyenne = 4.4, nombre_avis = 10 WHERE id = 7;
UPDATE prestataires SET note_moyenne = 4.2, nombre_avis = 8 WHERE id = 8;
UPDATE prestataires SET note_moyenne = 4.7, nombre_avis = 22 WHERE id = 9;
UPDATE prestataires SET note_moyenne = 4.5, nombre_avis = 14 WHERE id = 10;
UPDATE prestataires SET note_moyenne = 4.8, nombre_avis = 19 WHERE id = 11;
UPDATE prestataires SET note_moyenne = 4.6, nombre_avis = 16 WHERE id = 12;
UPDATE prestataires SET note_moyenne = 4.4, nombre_avis = 11 WHERE id = 13;
UPDATE prestataires SET note_moyenne = 4.9, nombre_avis = 28 WHERE id = 14;
UPDATE prestataires SET note_moyenne = 4.7, nombre_avis = 21 WHERE id = 15;
UPDATE prestataires SET note_moyenne = 4.3, nombre_avis = 9 WHERE id = 16;
UPDATE prestataires SET note_moyenne = 4.1, nombre_avis = 7 WHERE id = 17;
UPDATE prestataires SET note_moyenne = 4.8, nombre_avis = 24 WHERE id = 18;

-- Insertion d'abonnements actifs pour certains prestataires
INSERT INTO abonnements (prestataire_id, type_abonnement, montant, date_debut, date_fin, statut) VALUES
(1, 'mensuel', 2000.00, DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_ADD(CURDATE(), INTERVAL 20 DAY), 'actif'),
(2, 'mensuel', 2000.00, DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 25 DAY), 'actif'),
(3, 'trimestriel', 5500.00, DATE_SUB(CURDATE(), INTERVAL 30 DAY), DATE_ADD(CURDATE(), INTERVAL 60 DAY), 'actif'),
(4, 'mensuel', 2000.00, DATE_SUB(CURDATE(), INTERVAL 15 DAY), DATE_ADD(CURDATE(), INTERVAL 15 DAY), 'actif'),
(5, 'mensuel', 2000.00, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'actif'),
(6, 'trimestriel', 5500.00, DATE_SUB(CURDATE(), INTERVAL 45 DAY), DATE_ADD(CURDATE(), INTERVAL 45 DAY), 'actif'),
(7, 'mensuel', 2000.00, DATE_SUB(CURDATE(), INTERVAL 8 DAY), DATE_ADD(CURDATE(), INTERVAL 22 DAY), 'actif'),
(8, 'mensuel', 2000.00, DATE_SUB(CURDATE(), INTERVAL 12 DAY), DATE_ADD(CURDATE(), INTERVAL 18 DAY), 'actif'),
(9, 'mensuel', 2000.00, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 27 DAY), 'actif'),
(10, 'mensuel', 2000.00, DATE_SUB(CURDATE(), INTERVAL 18 DAY), DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'actif');

-- Insertion de demandes de service
INSERT INTO demandes (client_id, prestataire_id, categorie_id, titre, description, adresse, ville, quartier, prix_estime, commission, prix_total, statut, date_demande, date_acceptation, date_debut, date_fin, note_client, avis_client, date_avis) VALUES
(1, 1, 1, 'Réparation robinet qui fuit', 'Le robinet de la cuisine fuit constamment, besoin d\'une réparation urgente.', 'Avenue Cheikh Anta Diop', 'Dakar', 'Almadies', 5000.00, 500.00, 5000.00, 'terminee', DATE_SUB(NOW(), INTERVAL 30 DAY), DATE_SUB(NOW(), INTERVAL 29 DAY), DATE_SUB(NOW(), INTERVAL 29 DAY), DATE_SUB(NOW(), INTERVAL 28 DAY), 5, 'Excellent service, intervention rapide et professionnelle. Je recommande !', DATE_SUB(NOW(), INTERVAL 27 DAY)),
(2, 2, 2, 'Problème de courant dans la chambre', 'Plus d\'électricité dans la chambre principale, besoin d\'un dépannage.', 'Rue 10', 'Pikine', 'Thiaroye', 6000.00, 600.00, 6000.00, 'terminee', DATE_SUB(NOW(), INTERVAL 25 DAY), DATE_SUB(NOW(), INTERVAL 24 DAY), DATE_SUB(NOW(), INTERVAL 24 DAY), DATE_SUB(NOW(), INTERVAL 23 DAY), 5, 'Très satisfait, problème résolu rapidement. Prestataire ponctuel et compétent.', DATE_SUB(NOW(), INTERVAL 22 DAY)),
(3, 3, 3, 'Fabrication d\'une table sur mesure', 'Besoin d\'une table à manger sur mesure pour le salon, dimensions spécifiques.', 'Boulevard Général de Gaulle', 'Dakar', 'Plateau', 8000.00, 800.00, 8000.00, 'terminee', DATE_SUB(NOW(), INTERVAL 20 DAY), DATE_SUB(NOW(), INTERVAL 19 DAY), DATE_SUB(NOW(), INTERVAL 18 DAY), DATE_SUB(NOW(), INTERVAL 15 DAY), 5, 'Travail de qualité exceptionnelle, table magnifique. Artisan très professionnel.', DATE_SUB(NOW(), INTERVAL 14 DAY)),
(4, 4, 4, 'Peinture de la chambre', 'Peinture complète de la chambre principale, couleur blanche.', 'Avenue Blaise Diagne', 'Rufisque', 'Centre', 7000.00, 700.00, 7000.00, 'terminee', DATE_SUB(NOW(), INTERVAL 18 DAY), DATE_SUB(NOW(), INTERVAL 17 DAY), DATE_SUB(NOW(), INTERVAL 16 DAY), DATE_SUB(NOW(), INTERVAL 14 DAY), 4, 'Bon travail, finition soignée. Légèrement en retard mais résultat satisfaisant.', DATE_SUB(NOW(), INTERVAL 13 DAY)),
(5, 5, 5, 'Réparation du mur de clôture', 'Mur de clôture endommagé, besoin de réparation et enduit.', 'Rue 15', 'Dakar', 'Mermoz', 9000.00, 900.00, 9000.00, 'terminee', DATE_SUB(NOW(), INTERVAL 15 DAY), DATE_SUB(NOW(), INTERVAL 14 DAY), DATE_SUB(NOW(), INTERVAL 13 DAY), DATE_SUB(NOW(), INTERVAL 10 DAY), 5, 'Excellent maçon, travail solide et durable. Je recommande vivement.', DATE_SUB(NOW(), INTERVAL 9 DAY)),
(1, 6, 6, 'Installation climatisation', 'Installation d\'une climatisation dans le salon, besoin d\'un professionnel.', 'Avenue Cheikh Anta Diop', 'Dakar', 'Almadies', 10000.00, 1000.00, 10000.00, 'terminee', DATE_SUB(NOW(), INTERVAL 12 DAY), DATE_SUB(NOW(), INTERVAL 11 DAY), DATE_SUB(NOW(), INTERVAL 10 DAY), DATE_SUB(NOW(), INTERVAL 8 DAY), 5, 'Installation parfaite, technicien très compétent. Climatisation fonctionne parfaitement.', DATE_SUB(NOW(), INTERVAL 7 DAY)),
(2, 7, 7, 'Tonte de la pelouse', 'Tonte et entretien du jardin, taille des haies.', 'Rue 10', 'Pikine', 'Thiaroye', 4000.00, 400.00, 4000.00, 'terminee', DATE_SUB(NOW(), INTERVAL 10 DAY), DATE_SUB(NOW(), INTERVAL 9 DAY), DATE_SUB(NOW(), INTERVAL 9 DAY), DATE_SUB(NOW(), INTERVAL 9 DAY), 4, 'Bon service, jardin bien entretenu. Prix raisonnable.', DATE_SUB(NOW(), INTERVAL 8 DAY)),
(3, 8, 8, 'Nettoyage après travaux', 'Nettoyage complet de l\'appartement après des travaux de rénovation.', 'Boulevard Général de Gaulle', 'Dakar', 'Plateau', 5000.00, 500.00, 5000.00, 'terminee', DATE_SUB(NOW(), INTERVAL 8 DAY), DATE_SUB(NOW(), INTERVAL 7 DAY), DATE_SUB(NOW(), INTERVAL 7 DAY), DATE_SUB(NOW(), INTERVAL 6 DAY), 5, 'Nettoyage impeccable, équipe professionnelle et efficace.', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(4, 9, 9, 'Changement de serrure', 'Changement de la serrure de la porte d\'entrée principale.', 'Avenue Blaise Diagne', 'Rufisque', 'Centre', 8000.00, 800.00, 8000.00, 'terminee', DATE_SUB(NOW(), INTERVAL 6 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY), 5, 'Service rapide et professionnel, serrure installée correctement.', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(5, 10, 2, 'Installation éclairage LED', 'Installation d\'éclairage LED dans toute la maison.', 'Rue 15', 'Dakar', 'Mermoz', 6500.00, 650.00, 6500.00, 'en_cours', DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY), NULL, NULL, NULL, NULL),
(1, 11, 1, 'Réparation fuite sous l\'évier', 'Fuite d\'eau importante sous l\'évier de la cuisine, besoin urgent.', 'Avenue Cheikh Anta Diop', 'Dakar', 'Almadies', 5500.00, 550.00, 5500.00, 'en_cours', DATE_SUB(NOW(), INTERVAL 3 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), NULL, NULL, NULL, NULL),
(2, 12, 3, 'Réparation porte de placard', 'Porte de placard cassée, besoin de réparation ou remplacement.', 'Rue 10', 'Pikine', 'Thiaroye', 8500.00, 850.00, 8500.00, 'acceptee', DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), NULL, NULL, NULL, NULL, NULL),
(3, 13, 4, 'Peinture façade extérieure', 'Peinture complète de la façade de la maison.', 'Boulevard Général de Gaulle', 'Dakar', 'Plateau', 7500.00, 750.00, 7500.00, 'en_attente', DATE_SUB(NOW(), INTERVAL 1 DAY), NULL, NULL, NULL, NULL, NULL, NULL),
(4, 14, 5, 'Carrelage salle de bain', 'Pose de carrelage dans la nouvelle salle de bain.', 'Avenue Blaise Diagne', 'Rufisque', 'Centre', 9500.00, 950.00, 9500.00, 'en_attente', NOW(), NULL, NULL, NULL, NULL, NULL, NULL);

-- Insertion des paiements correspondants
INSERT INTO paiements (demande_id, client_id, prestataire_id, montant_total, commission, montant_prestataire, methode_paiement, statut, date_paiement) VALUES
(1, 1, 1, 5000.00, 500.00, 4500.00, 'espece', 'paye', DATE_SUB(NOW(), INTERVAL 28 DAY)),
(2, 2, 2, 6000.00, 600.00, 5400.00, 'mobile_money', 'paye', DATE_SUB(NOW(), INTERVAL 23 DAY)),
(3, 3, 3, 8000.00, 800.00, 7200.00, 'espece', 'paye', DATE_SUB(NOW(), INTERVAL 15 DAY)),
(4, 4, 4, 7000.00, 700.00, 6300.00, 'espece', 'paye', DATE_SUB(NOW(), INTERVAL 14 DAY)),
(5, 5, 5, 9000.00, 900.00, 8100.00, 'mobile_money', 'paye', DATE_SUB(NOW(), INTERVAL 10 DAY)),
(6, 1, 6, 10000.00, 1000.00, 9000.00, 'espece', 'paye', DATE_SUB(NOW(), INTERVAL 8 DAY)),
(7, 2, 7, 4000.00, 400.00, 3600.00, 'espece', 'paye', DATE_SUB(NOW(), INTERVAL 9 DAY)),
(8, 3, 8, 5000.00, 500.00, 4500.00, 'mobile_money', 'paye', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(9, 4, 9, 8000.00, 800.00, 7200.00, 'espece', 'paye', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(10, 5, 10, 6500.00, 650.00, 5850.00, 'espece', 'en_attente', NULL),
(11, 1, 11, 5500.00, 550.00, 4950.00, 'mobile_money', 'en_attente', NULL),
(12, 2, 12, 8500.00, 850.00, 7650.00, 'espece', 'en_attente', NULL),
(13, 3, 13, 7500.00, 750.00, 6750.00, 'espece', 'en_attente', NULL),
(14, 4, 14, 9500.00, 950.00, 8550.00, 'mobile_money', 'en_attente', NULL);

-- Insertion de mises en avant
INSERT INTO mises_en_avant (prestataire_id, categorie_id, montant, date_debut, date_fin, statut) VALUES
(1, 1, 5000.00, DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 25 DAY), 'actif'),
(2, 2, 5000.00, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 27 DAY), 'actif'),
(5, 5, 8000.00, DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_ADD(CURDATE(), INTERVAL 20 DAY), 'actif'),
(9, 9, 6000.00, DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 28 DAY), 'actif');

-- Insertion de disponibilités pour quelques prestataires
INSERT INTO disponibilites (prestataire_id, jour_semaine, heure_debut, heure_fin, disponible) VALUES
(1, 'lundi', '08:00:00', '18:00:00', 1),
(1, 'mardi', '08:00:00', '18:00:00', 1),
(1, 'mercredi', '08:00:00', '18:00:00', 1),
(1, 'jeudi', '08:00:00', '18:00:00', 1),
(1, 'vendredi', '08:00:00', '18:00:00', 1),
(1, 'samedi', '09:00:00', '15:00:00', 1),
(2, 'lundi', '07:00:00', '19:00:00', 1),
(2, 'mardi', '07:00:00', '19:00:00', 1),
(2, 'mercredi', '07:00:00', '19:00:00', 1),
(2, 'jeudi', '07:00:00', '19:00:00', 1),
(2, 'vendredi', '07:00:00', '19:00:00', 1),
(2, 'samedi', '08:00:00', '16:00:00', 1),
(3, 'lundi', '09:00:00', '17:00:00', 1),
(3, 'mardi', '09:00:00', '17:00:00', 1),
(3, 'mercredi', '09:00:00', '17:00:00', 1),
(3, 'jeudi', '09:00:00', '17:00:00', 1),
(3, 'vendredi', '09:00:00', '17:00:00', 1);

