<?php
// api/bruker_aktiv.php – POST { bruker_id, aktiv } -> deaktiverer (false) eller aktiverer (true) en bruker.
// Brukeren slettes aldri, så historikken over hvem som vasket hva bevares.
 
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
$bruker_id = filter_var($data['bruker_id'] ?? null, FILTER_VALIDATE_INT);
$aktiv     = $data['aktiv'] ?? null;
 
if (!$bruker_id || !is_bool($aktiv)) {
    svar(400, ['feil' => 'Ugyldig forespørsel.']);
}
 
// Man kan ikke deaktivere seg selv (da kan man låse seg ute, og i verste fall alle administratorer)
if ($bruker_id === (int) $_SESSION['bruker_id']) {
    svar(400, ['feil' => 'Du kan ikke deaktivere din egen konto.']);
}
 
try {
    $db = hent_db();
 
    $stmt = $db->prepare('SELECT id FROM brukere WHERE id = ?');
    $stmt->execute([$bruker_id]);
    if (!$stmt->fetch()) {
        svar(404, ['feil' => 'Brukeren finnes ikke.']);
    }
 
    $stmt = $db->prepare('UPDATE brukere SET aktiv = ? WHERE id = ?');
    $stmt->execute([$aktiv ? 1 : 0, $bruker_id]);
 
    svar(200, ['ok' => true]);
} catch (PDOException $e) {
    svar(500, ['feil' => 'Noe gikk galt på serveren.']);
}
 