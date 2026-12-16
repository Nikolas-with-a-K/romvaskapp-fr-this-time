<?php
// auth.php – hjelpefunksjoner for sesjon og roller.
 
require_once __DIR__ . '/db.php';
 
function start_sesjon(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,   // JavaScript får ikke lese sesjonskapselen
            'samesite' => 'Lax',  // hjelper mot CSRF
        ]);
        session_start();
    }
}
 
function avslutt_sesjon(): void {
    $_SESSION = [];
    session_destroy();
}
 
function side_for_rolle(string $rolle): string {
    return $rolle === 'administrator' ? 'admin.php' : 'renholder.php';
}
 
// Sjekker i databasen at kontoen fortsatt er aktiv. Uten dette ville en deaktivert
// bruker beholdt tilgangen helt til sesjonen utløp. Ved databasefeil sier vi nei (trygt).
function bruker_er_aktiv(): bool {
    try {
        $stmt = hent_db()->prepare('SELECT aktiv FROM brukere WHERE id = ?');
        $stmt->execute([$_SESSION['bruker_id']]);
        $rad = $stmt->fetch();
        return $rad && (int) $rad['aktiv'] === 1;
    } catch (PDOException $e) {
        return false;
    }
}
 
// Kalles øverst på sider som bare én rolle skal se. Sjekken skjer på serveren.
function krev_rolle(string $rolle): void {
    start_sesjon();
    if (!isset($_SESSION['bruker_id'])) {
        header('Location: index.php');
        exit;
    }
    if (!bruker_er_aktiv()) {
        avslutt_sesjon();
        header('Location: index.php');
        exit;
    }
    if ($_SESSION['rolle'] !== $rolle) {
        http_response_code(403);
        echo 'Du har ikke tilgang til denne siden.';
        exit;
    }
}
 
// Samme sjekk for API-endepunkter: svarer med JSON og statuskode i stedet for redirect.
function krev_rolle_api(string $rolle): void {
    start_sesjon();
    header('Content-Type: application/json; charset=utf-8');
    if (!isset($_SESSION['bruker_id'])) {
        http_response_code(401);
        echo json_encode(['feil' => 'Du er ikke logget inn.']);
        exit;
    }
    if (!bruker_er_aktiv()) {
        avslutt_sesjon();
        http_response_code(401);
        echo json_encode(['feil' => 'Kontoen din er deaktivert.']);
        exit;
    }
    if ($_SESSION['rolle'] !== $rolle) {
        http_response_code(403);
        echo json_encode(['feil' => 'Du har ikke tilgang.']);
        exit;
    }
}
 