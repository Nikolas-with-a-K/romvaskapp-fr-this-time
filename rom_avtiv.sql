-- rom_aktiv.sql – legger til en aktiv-kolonne på rom, slik at rom kan deaktiveres.
-- Kjør i databasen din (phpMyAdmin: velg databasen -> SQL-fanen -> lim inn). Bare én gang.
 
ALTER TABLE rom
    ADD COLUMN aktiv BOOLEAN NOT NULL DEFAULT TRUE AFTER vaskefrekvens_dager;
 