CREATE DATABASE IF NOT EXISTS coop_moto
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE coop_moto;

-- 1. Tables de référence
CREATE TABLE depot (
    id_depot INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    adresse VARCHAR(255) NULL
) ;

CREATE TABLE zone_livraison (
    id_zone INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ;

CREATE TABLE distance_zone (
    id_depot INT NOT NULL,
    id_zone INT NOT NULL,
    distance_km DECIMAL(8,2) NOT NULL,
    PRIMARY KEY (id_depot, id_zone),
    CONSTRAINT chk_distance_positive CHECK (distance_km > 0),
    CONSTRAINT fk_distance_depot FOREIGN KEY (id_depot)
        REFERENCES depot(id_depot) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_distance_zone FOREIGN KEY (id_zone)
        REFERENCES zone_livraison(id_zone) ON UPDATE CASCADE ON DELETE RESTRICT
) ;

CREATE TABLE moto (
    id_moto INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(30) NOT NULL UNIQUE,
    modele VARCHAR(100) NOT NULL,
    versement_minimum DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    CONSTRAINT chk_versement_min CHECK (versement_minimum >= 0)
) ;

CREATE TABLE livreur (
    id_livreur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(30) NULL
) ;

-- 2. Tables opérationnelles
CREATE TABLE tournee (
    id_tournee INT AUTO_INCREMENT PRIMARY KEY,
    id_moto INT NOT NULL,
    id_livreur INT NOT NULL,
    id_depot INT NOT NULL,
    id_zone INT NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    recette DECIMAL(12,2) NOT NULL,
    carburant DECIMAL(12,2) NOT NULL,
    CONSTRAINT chk_tournee_dates CHECK (date_fin > date_debut),
    CONSTRAINT chk_tournee_recette CHECK (recette >= 0),
    CONSTRAINT chk_tournee_carburant CHECK (carburant >= 0),
    CONSTRAINT fk_tournee_moto FOREIGN KEY (id_moto)
        REFERENCES moto(id_moto) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_tournee_livreur FOREIGN KEY (id_livreur)
        REFERENCES livreur(id_livreur) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_tournee_depot_zone FOREIGN KEY (id_depot, id_zone)
        REFERENCES distance_zone(id_depot, id_zone) ON UPDATE CASCADE ON DELETE RESTRICT
) ;

CREATE TABLE panne (
    id_panne INT AUTO_INCREMENT PRIMARY KEY,
    id_moto INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    motif VARCHAR(255) NULL,
    CONSTRAINT chk_panne_dates CHECK (date_fin >= date_debut),
    CONSTRAINT fk_panne_moto FOREIGN KEY (id_moto)
        REFERENCES moto(id_moto) ON UPDATE CASCADE ON DELETE RESTRICT
) ;

-- 3. Paramétrage historisé des salaires
CREATE TABLE param_salaire (
    id_param INT AUTO_INCREMENT PRIMARY KEY,
    date_application DATE NOT NULL UNIQUE,
    taux_haut DECIMAL(5,2) NOT NULL DEFAULT 25.00,
    taux_bas DECIMAL(5,2) NOT NULL DEFAULT 8.00,
    CONSTRAINT chk_taux_valides CHECK (taux_haut >= 0 AND taux_bas >= 0 AND taux_haut >= taux_bas)
) ;

