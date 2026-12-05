-- =============================================
-- UpcycleConnect - Schéma de base de données
-- Base Mission 1
-- =============================================

CREATE DATABASE IF NOT EXISTS upcycleconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE upcycleconnect;

-- Rôles
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE, -- particulier, professionnel, salarie, admin
    description VARCHAR(255)
);

INSERT INTO roles (name, description) VALUES
('particulier', 'Utilisateur particulier'),
('professionnel', 'Artisan / Professionnel'),
('salarie', 'Salarié (formateur, animateur)'),
('admin', 'Administrateur');

-- Utilisateurs
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    role_id INT NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    postal_code VARCHAR(10),
    is_active BOOLEAN DEFAULT TRUE,
    email_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- Annonces (dons / ventes d'objets)
CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    type ENUM('don', 'vente') DEFAULT 'don',
    price DECIMAL(10,2) DEFAULT 0,
    status ENUM('en_attente', 'validee', 'refusee', 'recuperee') DEFAULT 'en_attente',
    location VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Conteneurs / Box
CREATE TABLE containers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(255) NOT NULL,
    site VARCHAR(100), -- Paris, Montreuil, etc.
    capacity INT DEFAULT 10,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Demandes de dépôt dans un conteneur
CREATE TABLE deposit_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    announcement_id INT,
    container_id INT,
    status ENUM('en_attente', 'validee', 'refusee', 'deposee') DEFAULT 'en_attente',
    barcode VARCHAR(100) UNIQUE,
    access_code VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (announcement_id) REFERENCES announcements(id),
    FOREIGN KEY (container_id) REFERENCES containers(id)
);

-- Projets d'upcycling
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL, -- professionnel
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('en_cours', 'termine', 'abandonne') DEFAULT 'en_cours',
    upcycling_score INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Score Upcycling (historique)
CREATE TABLE upcycling_scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    project_id INT,
    points INT NOT NULL,
    reason VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (project_id) REFERENCES projects(id)
);

-- Index utiles
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_announcements_user ON announcements(user_id);
CREATE INDEX idx_announcements_status ON announcements(status);
CREATE INDEX idx_deposit_barcode ON deposit_requests(barcode);
