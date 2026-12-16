<?php
// api/status.php – GET: statusoversikt for administrator.
// Viser dagens tildelinger pluss alt som ikke er vasket ennå (inkludert forsinkede).
 
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
krev_rolle_api('administrator');
 
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['feil' => 'Bruk GET.']);
    exit;
}
 
try {
    // Ingen brukerdata i denne spørringen, så prepared statement trengs ikke her.
    $rader = hent_db()->query(
        "SELECT t.id,
                r.navn        AS rom,
                r.plassering,
                t.dato,
                b.navn        AS renholder,
                t.vasket_tid,
                v.navn        AS vasket_av,
                CASE
                    WHEN t.vasket_tid IS NOT NULL THEN 'vasket'
                    WHEN t.dato < CURDATE()       THEN 'forsinket'
                    ELSE 'gjenstar'
                END AS status
         FROM tildeling t
         JOIN rom r       ON r.id = t.rom_id
         JOIN brukere b   ON b.id = t.renholder_id
         LEFT JOIN brukere v ON v.id = t.vasket_av
         WHERE (t.dato = CURDATE() OR t.vasket_tid IS NULL) AND r.aktiv = 1
         ORDER BY t.dato, r.navn"
    )->fetchAll();
 
    echo json_encode(['tildelinger' => $rader]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['feil' => 'Noe gikk galt på serveren.']);
}
 