-- Touche Pas Au Klaxon - Schéma de base de données
-- Application MVC PHP de covoiturage interne

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS touche_pas_au_klaxon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE touche_pas_au_klaxon;

-- SUPPRESSION DES TABLES (si elles existent déjà)
DROP TABLE IF EXISTS trajets;
DROP TABLE IF EXISTS employes;
DROP TABLE IF EXISTS agences;

-- CRÉATION DES TABLES

-- Table AGENCES
CREATE TABLE agences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nom (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table EMPLOYES
CREATE TABLE employes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('employe', 'admin') DEFAULT 'employe',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table TRAJETS
CREATE TABLE trajets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agence_depart_id INT NOT NULL,
    agence_arrivee_id INT NOT NULL,
    date_heure_depart DATETIME NOT NULL,
    date_heure_arrivee DATETIME NOT NULL,
    places_total INT NOT NULL,
    places_disponibles INT NOT NULL,
    employe_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (agence_depart_id) REFERENCES agences(id) ON DELETE CASCADE,
    FOREIGN KEY (agence_arrivee_id) REFERENCES agences(id) ON DELETE CASCADE,
    FOREIGN KEY (employe_id) REFERENCES employes(id) ON DELETE CASCADE,
    
    CHECK (agence_depart_id != agence_arrivee_id),
    CHECK (date_heure_arrivee > date_heure_depart),
    CHECK (places_disponibles <= places_total),
    CHECK (places_total > 0),
    CHECK (places_disponibles >= 0),
    
    INDEX idx_depart (agence_depart_id),
    INDEX idx_arrivee (agence_arrivee_id),
    INDEX idx_employe (employe_id),
    INDEX idx_date_depart (date_heure_depart)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- INSERTION DES DONNÉES INITIALES

-- Insertion des 12 agences
INSERT INTO agences (nom) VALUES 
('Paris'),
('Lyon'),
('Marseille'),
('Toulouse'),
('Nice'),
('Nantes'),
('Strasbourg'),
('Montpellier'),
('Bordeaux'),
('Lille'),
('Rennes'),
('Reims');

-- Insertion des employés (mot de passe: password123)
INSERT INTO employes (nom, prenom, email, telephone, mot_de_passe, role) VALUES 
('Martin', 'Alexandre', 'alexandre.martin@email.fr', '0612345678', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Dubois', 'Sophie', 'sophie.dubois@email.fr', '0698765432', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Bernard', 'Julien', 'julien.bernard@email.fr', '0622446688', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Moreau', 'Camille', 'camille.moreau@email.fr', '0611223344', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Lefèvre', 'Lucie', 'lucie.lefevre@email.fr', '0777889900', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Leroy', 'Thomas', 'thomas.leroy@email.fr', '0655443322', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Roux', 'Chloé', 'chloe.roux@email.fr', '0633221199', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Petit', 'Maxime', 'maxime.petit@email.fr', '0766778899', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Garnier', 'Laura', 'laura.garnier@email.fr', '0688776655', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Dupuis', 'Antoine', 'antoine.dupuis@email.fr', '0744556677', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Lefebvre', 'Emma', 'emma.lefebvre@email.fr', '0699887766', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Fontaine', 'Louis', 'louis.fontaine@email.fr', '0655667788', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Chevalier', 'Clara', 'clara.chevalier@email.fr', '0788990011', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Robin', 'Nicolas', 'nicolas.robin@email.fr', '0644332211', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Gauthier', 'Marine', 'marine.gauthier@email.fr', '0677889922', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Fournier', 'Pierre', 'pierre.fournier@email.fr', '0722334455', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Girard', 'Sarah', 'sarah.girard@email.fr', '0688665544', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Lambert', 'Hugo', 'hugo.lambert@email.fr', '0611223366', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Masson', 'Julie', 'julie.masson@email.fr', '0733445566', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Henry', 'Arthur', 'arthur.henry@email.fr', '0666554433', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'employe'),
('Admin', 'Système', 'admin@touche-pas-au-klaxon.fr', '0600000000', '$2y$12$aYk/emoF6UAGvyUrwd8gFOu6evRC7WbblDU5UCtAkwvwXfJ/b4T76', 'admin');

-- Insertion de trajets de démonstration
INSERT INTO trajets (agence_depart_id, agence_arrivee_id, date_heure_depart, date_heure_arrivee, places_total, places_disponibles, employe_id) VALUES 
(1, 2, '2026-03-10 08:00:00', '2026-03-10 12:00:00', 4, 2, 1),
(2, 3, '2026-03-12 09:00:00', '2026-03-12 13:30:00', 4, 4, 2),
(1, 5, '2026-03-15 07:30:00', '2026-03-15 15:00:00', 3, 1, 3),
(4, 9, '2026-03-18 10:00:00', '2026-03-18 16:00:00', 4, 3, 4),
(6, 10, '2026-03-20 08:00:00', '2026-03-20 13:00:00', 5, 5, 5);

-- VÉRIFICATION DES DONNÉES
SELECT 'Agences' as Table_Name, COUNT(*) as Nombre FROM agences
UNION ALL
SELECT 'Employés' as Table_Name, COUNT(*) as Nombre FROM employes
UNION ALL
SELECT 'Trajets' as Table_Name, COUNT(*) as Nombre FROM trajets;