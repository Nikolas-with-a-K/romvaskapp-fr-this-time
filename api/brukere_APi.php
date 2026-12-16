<?php
// api/brukere_api.php
//   GET  -> liste over alle brukere (aldri passord eller hash)
//   POST { navn, brukernavn, passord, rolle } -> oppretter ny bruker
 
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
krev_rolle_api('administrator');
 
function svar(int $kode, array $data): void {
    http_response_code($kode);
    echo json_encode($data);
    exit;
}
 
try {
    $db = hent_db();
 
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $brukere = $db->query(
            'SELECT id, navn, brukernavn, rolle, aktiv FROM brukere ORDER BY rolle, navn'
        )->fetchAll();
        svar(200, ['brukere' => $brukere, 'meg' => (int) $_SESSION['bruker_id']]);
    }
 
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        svar(405, ['feil' => 'Bruk GET eller POST.']);
    }
 
    $data = json_decode(file_get_contents('php://input'), true) ?? [];
    $navn       = trim($data['navn'] ?? '');
    $brukernavn = trim($data['brukernavn'] ?? '');
    $passord    = $data['passord'] ?? '';
    $rolle      = $data['rolle'] ?? '';
 
    if ($navn === '' || mb_strlen($navn) > 100) {
        svar(400, ['feil' => 'Navn må fylles ut (maks 100 tegn).']);
    }
    if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/', $brukernavn)) {
        svar(400, ['feil' => 'Brukernavn må være 3–50 tegn: bokstaver (a–z), tall, punktum, understrek eller bindestrek.']);
    }
    if (strlen($passord) < 8) {
        svar(400, ['feil' => 'Passordet må ha minst 8 tegn.']);
    }
    if (strlen($passord) > 72) { // bcrypt bruker bare de første 72 bytene
        svar(400, ['feil' => 'Passordet kan ha maks 72 tegn.']);
    }
    if (!in_array($rolle, ['renholder', 'administrator'], true)) {
        svar(400, ['feil' => 'Ugyldig rolle.']);
    }
 
    $hash = password_hash($passord, PASSWORD_DEFAULT);
 
    $stmt = $db->prepare(
        'INSERT INTO brukere (navn, brukernavn, passord_hash, rolle) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$navn, $brukernavn, $hash, $rolle]);
 
    svar(201, ['ok' => true]);
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? 0) == 1062) { // UNIQUE på brukernavn
        svar(409, ['feil' => 'Brukernavnet er allerede i bruk.']);
    }
    svar(500, ['feil' => 'Noe gikk galt på serveren.']);
}
 