-- tildeling.sql – tabell for hvem som skal vaske hvilket rom på hvilken dato.
-- Kjør i databasen din (phpMyAdmin: velg databasen -> SQL-fanen -> lim inn).
-- Ikke bruk "USE" her; velg databasen i phpMyAdmin først.
 
CREATE TABLE IF NOT EXISTS tildeling (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    rom_id        INT UNSIGNED NOT NULL,
    renholder_id  INT UNSIGNED NOT NULL,
    dato          DATE NOT NULL,
    vasket_tid    DATETIME NULL,          -- NULL = ikke vasket ennå
    vasket_av     INT UNSIGNED NULL,      -- hvem som markerte det som vasket
    PRIMARY KEY (id),
    UNIQUE KEY uq_rom_dato (rom_id, dato), -- et rom kan bare tildeles én gang per dato
    FOREIGN KEY (rom_id)       REFERENCES rom(id),
    FOREIGN KEY (renholder_id) REFERENCES brukere(id),
    FOREIGN KEY (vasket_av)    REFERENCES brukere(id)
) ENGINE=InnoDB;
 