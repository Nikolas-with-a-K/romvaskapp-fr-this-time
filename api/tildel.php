<?php
// api/tildel.php – POST { rom_id, renholder_id, dato } -> lager en tildeling.
 
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
krev_rolle_api('administrator');
 
function svar(int $kode, array $data): void {
    http_response_code($kode);
    echo json_encode($data);
    exit;
}
 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    svar(405, ['feil' => 'Bruk POST.']);
}
 
$data = json_decode(file_get_contents('php://input'), true) ?? [];
 
$rom_id       = filter_var($data['rom_id'] ?? null, FILTER_VALIDATE_INT);
$renholder_id = filter_var($data['renholder_id'] ?? null, FILTER_VALIDATE_INT);
$dato         = $data['dato'] ?? '';
 
// Datoen må være en ekte dato på formen ÅÅÅÅ-MM-DD
$d = DateTime::createFromFormat('Y-m-d', $dato);
if (!$rom_id || !$renholder_id || !$d || $d->format('Y-m-d') !== $dato) {
    svar(400, ['feil' => 'Velg rom, renholder og en gyldig dato.']);
}
if ($dato < date('Y-m-d')) {
    svar(400, ['feil' => 'Datoen kan ikke være i fortiden.']);
}
 
try {
    $db = hent_db();
 
    // Finnes rommet?
    $stmt = $db->prepare('SELECT id FROM rom WHERE id = ? AND aktiv = 1');
    $stmt->execute([$rom_id]);
    if (!$stmt->fetch()) {
        svar(400, ['feil' => 'Rommet finnes ikke eller er deaktivert.']);
    }
 
    // Er dette en aktiv renholder? (Man kan ikke tildele til en administrator eller deaktivert bruker.)
    $stmt = $db->prepare("SELECT id FROM brukere WHERE id = ? AND rolle = 'renholder' AND aktiv = 1");
    $stmt->execute([$renholder_id]);
    if (!$stmt->fetch()) {
        svar(400, ['feil' => 'Ugyldig renholder.']);
    }
 
    $stmt = $db->prepare('INSERT INTO tildeling (rom_id, renholder_id, dato) VALUES (?, ?, ?)');
    $stmt->execute([$rom_id, $renholder_id, $dato]);
 
    svar(201, ['ok' => true]);
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? 0) == 1062) { // duplikat: UNIQUE (rom_id, dato)
        svar(409, ['feil' => 'Rommet er allerede tildelt den datoen.']);
    }
    svar(500, ['feil' => 'Noe gikk galt på serveren.']);
}
 