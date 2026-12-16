<?php
// api/marker_vasket.php – POST { tildeling_id } -> markerer rommet som vasket.
// Lagrer hvem (vasket_av) og når (vasket_tid).
 
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
krev_rolle_api('renholder');
 
function svar(int $kode, array $data): void {
    http_response_code($kode);
    echo json_encode($data);
    exit;
}
 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    svar(405, ['feil' => 'Bruk POST.']);
}
 
$data = json_decode(file_get_contents('php://input'), true) ?? [];
$tildeling_id = filter_var($data['tildeling_id'] ?? null, FILTER_VALIDATE_INT);
 
if (!$tildeling_id) {
    svar(400, ['feil' => 'Ugyldig tildeling.']);
}
 
try {
    // Én UPDATE som samtidig sjekker alt:
    //  - tildelingen tilhører den innloggede brukeren (ikke noen andres rom)
    //  - den er ikke vasket fra før
    //  - datoen er i dag eller tidligere (man kan ikke vaske i forkant)
    $stmt = hent_db()->prepare(
        'UPDATE tildeling
         SET vasket_tid = NOW(), vasket_av = ?
         WHERE id = ?
           AND renholder_id = ?
           AND vasket_tid IS NULL
           AND dato <= CURDATE()'
    );
    $stmt->execute([$_SESSION['bruker_id'], $tildeling_id, $_SESSION['bruker_id']]);
 
    if ($stmt->rowCount() === 0) {
        svar(404, ['feil' => 'Fant ikke et rom du kan markere som vasket (det kan allerede være vasket).']);
    }
 
    svar(200, ['ok' => true]);
} catch (PDOException $e) {
    svar(500, ['feil' => 'Noe gikk galt på serveren.']);
}
 