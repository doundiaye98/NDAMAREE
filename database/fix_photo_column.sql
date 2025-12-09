-- ============================================
-- Correction de la taille des colonnes photo
-- Les URLs d'images peuvent être très longues
-- ============================================

USE ndaamaree;

-- Modifier la colonne photo dans la table clients
ALTER TABLE clients MODIFY COLUMN photo TEXT;

-- Modifier la colonne photo dans la table prestataires
ALTER TABLE prestataires MODIFY COLUMN photo TEXT;

-- Vérifier les modifications
DESCRIBE clients;
DESCRIBE prestataires;

