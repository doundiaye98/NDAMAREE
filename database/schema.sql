-- ============================================
-- NDAAMARÉ - Base de données
-- Plateforme de mise en relation clients/prestataires
-- ============================================

CREATE DATABASE IF NOT EXISTS ndaamaree CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ndaamaree;

-- Table des utilisateurs (clients)
CREATE TABLE IF NOT EXISTS clients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    adresse TEXT,
    ville VARCHAR(100),
    quartier VARCHAR(100),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    photo VARCHAR(255),
    whatsapp VARCHAR(20),
    statut ENUM('actif', 'inactif', 'suspendu') DEFAULT 'actif',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_telephone (telephone),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des catégories de services
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    icone VARCHAR(100),
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des prestataires (artisans)
CREATE TABLE IF NOT EXISTS prestataires (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    adresse TEXT,
    ville VARCHAR(100),
    quartier VARCHAR(100),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    photo VARCHAR(255),
    piece_identite VARCHAR(255),
    whatsapp VARCHAR(20),
    description TEXT,
    specialite VARCHAR(200),
    annee_experience INT DEFAULT 0,
    note_moyenne DECIMAL(3, 2) DEFAULT 0.00,
    nombre_avis INT DEFAULT 0,
    prix_intervention DECIMAL(10, 2) DEFAULT 0.00,
    statut ENUM('en_attente', 'certifie', 'actif', 'inactif', 'suspendu') DEFAULT 'en_attente',
    certifie BOOLEAN DEFAULT FALSE,
    date_certification DATETIME NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_derniere_connexion DATETIME NULL,
    INDEX idx_telephone (telephone),
    INDEX idx_email (email),
    INDEX idx_statut (statut),
    INDEX idx_certifie (certifie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table de liaison prestataires-catégories (un prestataire peut avoir plusieurs spécialités)
CREATE TABLE IF NOT EXISTS prestataire_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    prestataire_id INT NOT NULL,
    categorie_id INT NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    description TEXT,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (prestataire_id) REFERENCES prestataires(id) ON DELETE CASCADE,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE CASCADE,
    UNIQUE KEY unique_prestataire_categorie (prestataire_id, categorie_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des demandes de service (réservations)
CREATE TABLE IF NOT EXISTS demandes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    client_id INT NOT NULL,
    prestataire_id INT NOT NULL,
    categorie_id INT NOT NULL,
    titre VARCHAR(200) NOT NULL,
    description TEXT,
    adresse TEXT NOT NULL,
    ville VARCHAR(100),
    quartier VARCHAR(100),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    prix_estime DECIMAL(10, 2) NOT NULL,
    commission DECIMAL(10, 2) NOT NULL,
    prix_total DECIMAL(10, 2) NOT NULL,
    statut ENUM('en_attente', 'acceptee', 'en_cours', 'terminee', 'annulee', 'refusee') DEFAULT 'en_attente',
    date_demande DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_acceptation DATETIME NULL,
    date_debut DATETIME NULL,
    date_fin DATETIME NULL,
    note_client INT NULL,
    avis_client TEXT NULL,
    date_avis DATETIME NULL,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    FOREIGN KEY (prestataire_id) REFERENCES prestataires(id) ON DELETE CASCADE,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_client (client_id),
    INDEX idx_prestataire (prestataire_id),
    INDEX idx_statut (statut),
    INDEX idx_date_demande (date_demande)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des paiements
CREATE TABLE IF NOT EXISTS paiements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    demande_id INT NOT NULL,
    client_id INT NOT NULL,
    prestataire_id INT NOT NULL,
    montant_total DECIMAL(10, 2) NOT NULL,
    commission DECIMAL(10, 2) NOT NULL,
    montant_prestataire DECIMAL(10, 2) NOT NULL,
    methode_paiement ENUM('espece', 'mobile_money', 'carte', 'virement') DEFAULT 'espece',
    statut ENUM('en_attente', 'paye', 'rembourse', 'annule') DEFAULT 'en_attente',
    date_paiement DATETIME NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (demande_id) REFERENCES demandes(id) ON DELETE CASCADE,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    FOREIGN KEY (prestataire_id) REFERENCES prestataires(id) ON DELETE CASCADE,
    INDEX idx_statut (statut),
    INDEX idx_date_creation (date_creation)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des abonnements prestataires
CREATE TABLE IF NOT EXISTS abonnements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    prestataire_id INT NOT NULL,
    type_abonnement ENUM('mensuel', 'trimestriel', 'annuel') DEFAULT 'mensuel',
    montant DECIMAL(10, 2) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    statut ENUM('actif', 'expire', 'annule') DEFAULT 'actif',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (prestataire_id) REFERENCES prestataires(id) ON DELETE CASCADE,
    INDEX idx_prestataire (prestataire_id),
    INDEX idx_statut (statut),
    INDEX idx_date_fin (date_fin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des mises en avant (prestataires qui paient pour apparaître en premier)
CREATE TABLE IF NOT EXISTS mises_en_avant (
    id INT PRIMARY KEY AUTO_INCREMENT,
    prestataire_id INT NOT NULL,
    categorie_id INT NOT NULL,
    montant DECIMAL(10, 2) NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    statut ENUM('actif', 'expire') DEFAULT 'actif',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (prestataire_id) REFERENCES prestataires(id) ON DELETE CASCADE,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_statut (statut),
    INDEX idx_dates (date_debut, date_fin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des disponibilités prestataires
CREATE TABLE IF NOT EXISTS disponibilites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    prestataire_id INT NOT NULL,
    jour_semaine ENUM('lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche') NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    disponible BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (prestataire_id) REFERENCES prestataires(id) ON DELETE CASCADE,
    UNIQUE KEY unique_prestataire_jour (prestataire_id, jour_semaine)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des messages/notifications
CREATE TABLE IF NOT EXISTS messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    expediteur_type ENUM('client', 'prestataire', 'admin') NOT NULL,
    expediteur_id INT NOT NULL,
    destinataire_type ENUM('client', 'prestataire', 'admin') NOT NULL,
    destinataire_id INT NOT NULL,
    demande_id INT NULL,
    sujet VARCHAR(200),
    contenu TEXT NOT NULL,
    lu BOOLEAN DEFAULT FALSE,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_destinataire (destinataire_type, destinataire_id),
    INDEX idx_lu (lu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des administrateurs
CREATE TABLE IF NOT EXISTS administrateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin', 'moderateur') DEFAULT 'admin',
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertion des catégories de services par défaut
INSERT INTO categories (nom, description, icone) VALUES
('Plomberie', 'Réparation et installation de plomberie', 'fa-faucet'),
('Électricité', 'Services électriques et réparations', 'fa-bolt'),
('Menuiserie', 'Travaux de menuiserie et charpente', 'fa-hammer'),
('Peinture', 'Peinture intérieure et extérieure', 'fa-paint-brush'),
('Maçonnerie', 'Travaux de maçonnerie et construction', 'fa-building'),
('Climatisation', 'Installation et réparation de climatisation', 'fa-snowflake'),
('Jardinage', 'Entretien de jardins et espaces verts', 'fa-leaf'),
('Nettoyage', 'Services de nettoyage et ménage', 'fa-broom'),
('Serrurerie', 'Services de serrurerie et sécurité', 'fa-key'),
('Électronique', 'Réparation d\'appareils électroniques', 'fa-tv');

-- Insertion d'un administrateur par défaut (password: admin123)
INSERT INTO administrateurs (nom, email, password, role) VALUES
('Administrateur', 'admin@ndaamaree.sn', '$2y$10$PTSbvdDAGsyLrHS2boGw7OGM9qAWoijBOYyZRXttoTaQpNs58fDfa', 'super_admin');

