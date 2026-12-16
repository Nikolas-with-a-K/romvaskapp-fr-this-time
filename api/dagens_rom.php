<?php
// api/dagens_rom.php – GET: rommene den innloggede renholderen skal vaske.
// Viser dagens tildelinger pluss eldre tildelinger som ikke er vasket (forsinket).
 
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
krev_rolle_api('renholder');
 
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['feil' => 'Bruk GET.']);
    exit;
}
 
try {
    // Brukerens id kommer fra sesjonen (ikke fra forespørselen), så en renholder
    // kan aldri se andres rom. Likevel bruker vi prepared statement.
    $stmt = hent_db()->prepare(
        "SELECT t.id,
                r.navn AS rom,
                r.plassering,
                t.dato,
                t.vasket_tid,
                CASE
                    WHEN t.vasket_tid IS NOT NULL THEN 'vasket'
                    WHEN t.dato < CURDATE()       THEN 'forsinket'
                    ELSE 'gjenstar'
                END AS status
         FROM tildeling t
         JOIN rom r ON r.id = t.rom_id
         WHERE t.renholder_id = ?
           AND r.aktiv = 1
           AND (t.dato = CURDATE() OR (t.dato < CURDATE() AND t.vasket_tid IS NULL))
         ORDER BY t.dato, r.navn"
    );
    $stmt->execute([$_SESSION['bruker_id']]);
 
    echo json_encode(['rom' => $stmt->fetchAll()]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['feil' => 'Noe gikk galt på serveren.']);
}
 