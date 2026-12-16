<?php
// api/rom_api.php
//   GET  -> liste over alle rom (også deaktiverte)
//   POST { navn, plassering, vaskefrekvens_dager } -> oppretter nytt rom
 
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
        $rom = $db->query(
            'SELECT id, navn, plassering, vaskefrekvens_dager, aktiv FROM rom ORDER BY aktiv DESC, navn'
        )->fetchAll();
        svar(200, ['rom' => $rom]);
    }
 
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        svar(405, ['feil' => 'Bruk GET eller POST.']);
    }
 
    $data = json_decode(file_get_contents('php://input'), true) ?? [];
    $navn       = trim($data['navn'] ?? '');
    $plassering = trim($data['plassering'] ?? '');
    $frekvens   = filter_var($data['vaskefrekvens_dager'] ?? null, FILTER_VALIDATE_INT);
 
    if ($navn === '' || mb_strlen($navn) > 100) {
        svar(400, ['feil' => 'Romnavn må fylles ut (maks 100 tegn).']);
    }
    if ($plassering === '' || mb_strlen($plassering) > 100) {
        svar(400, ['feil' => 'Plassering må fylles ut (maks 100 tegn).']);
    }
    if ($frekvens === false || $frekvens < 1 || $frekvens > 365) {
        svar(400, ['feil' => 'Vaskefrekvens må være et helt tall mellom 1 og 365 dager.']);
    }
 
    $stmt = $db->prepare(
        'INSERT INTO rom (navn, plassering, vaskefrekvens_dager) VALUES (?, ?, ?)'
    );
    $stmt->execute([$navn, $plassering, $frekvens]);
 
    svar(201, ['ok' => true]);
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? 0) == 1062) { // UNIQUE på navn
        svar(409, ['feil' => 'Det finnes allerede et rom med det navnet.']);
    }
    svar(500, ['feil' => 'Noe gikk galt på serveren.']);
}
 