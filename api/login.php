<?php
// api/login.php – POST { brukernavn, passord } -> JSON
 
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
 
header('Content-Type: application/json; charset=utf-8');
 
function svar(int $kode, array $data): void {
    http_response_code($kode);
    echo json_encode($data);
    exit;
}
 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    svar(405, ['feil' => 'Bruk POST.']);
}
 
$data = json_decode(file_get_contents('php://input'), true) ?? [];
$brukernavn = trim($data['brukernavn'] ?? '');
$passord    = $data['passord'] ?? '';
 
if ($brukernavn === '' || $passord === '') {
    svar(400, ['feil' => 'Fyll inn både brukernavn og passord.']);
}
 
try {
    // Prepared statement: brukerinput settes aldri rett inn i SQL-teksten
    $stmt = hent_db()->prepare(
        'SELECT id, navn, passord_hash, rolle, aktiv FROM brukere WHERE brukernavn = ?'
    );
    $stmt->execute([$brukernavn]);
    $bruker = $stmt->fetch();
} catch (PDOException $e) {
    svar(500, ['feil' => 'Noe gikk galt på serveren.']);
}
 
// Samme melding uansett om brukernavnet, passordet eller aktiv-status er feil,
// slik at ingen kan finne ut hvilke brukernavn som finnes.
if (!$bruker || !$bruker['aktiv'] || !password_verify($passord, $bruker['passord_hash'])) {
    svar(401, ['feil' => 'Feil brukernavn eller passord.']);
}
 
start_sesjon();
session_regenerate_id(true); // ny sesjons-ID ved innlogging (mot session fixation)
$_SESSION['bruker_id'] = (int) $bruker['id'];
$_SESSION['navn']      = $bruker['navn'];
$_SESSION['rolle']     = $bruker['rolle'];
 
svar(200, ['ok' => true, 'redirect' => side_for_rolle($bruker['rolle'])]);
 