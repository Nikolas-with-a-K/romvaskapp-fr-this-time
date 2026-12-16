-- schema.sql – database for Renholdsappen
-- Kjør med:  mysql -u root -p < schema.sql
-- (eller importer filen i phpMyAdmin)
 
CREATE DATABASE IF NOT EXISTS renholdsappen
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
 
USE renholdsappen;
 
-- ---------------------------------------------------------------
-- Brukere
-- Personvern: vi lagrer bare det systemet trenger.
--   navn          -> vises i oversikten ("vasket av ...")
--   brukernavn    -> innlogging
--   passord_hash  -> resultat av password_hash() i PHP, aldri klartekst
--   rolle         -> styrer hva brukeren får gjøre (sjekkes på serveren)
--   aktiv         -> administrator kan deaktivere brukere uten å slette historikk
-- Vi lagrer ikke e-post, telefon eller fødselsdato.
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS brukere (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    navn          VARCHAR(100) NOT NULL,
    brukernavn    VARCHAR(50)  NOT NULL,
    passord_hash  VARCHAR(255) NOT NULL,
    rolle         ENUM('renholder', 'administrator') NOT NULL DEFAULT 'renholder',
    aktiv         BOOLEAN NOT NULL DEFAULT TRUE,
    opprettet     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_brukernavn (brukernavn)
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------------
-- Rom
--   vaskefrekvens_dager -> hvor ofte rommet skal vaskes (7 = hver uke)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS rom (
    id                   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    navn                 VARCHAR(100) NOT NULL,
    plassering           VARCHAR(100) NOT NULL,
    vaskefrekvens_dager  TINYINT UNSIGNED NOT NULL DEFAULT 7,
    PRIMARY KEY (id),
    UNIQUE KEY uq_romnavn (navn)
) ENGINE=InnoDB;
 
-- Rom 141 til 149
-- OBS: plassering er satt til "1. etasje" som en antagelse. Endre til riktig sted.
INSERT INTO rom (navn, plassering, vaskefrekvens_dager) VALUES
    ('141', '1. etasje', 7),
    ('142', '1. etasje', 7),
    ('143', '1. etasje', 7),
    ('144', '1. etasje', 7),
    ('145', '1. etasje', 7),
    ('146', '1. etasje', 7),
    ('147', '1. etasje', 7),
    ('148', '1. etasje', 7),
    ('149', '1. etasje', 7);
 