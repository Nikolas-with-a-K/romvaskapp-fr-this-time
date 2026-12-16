<?php
// opprett_bruker_web.php – MIDLERTIDIG verktøy for å lage brukere fra nettleseren.
// SLETT DENNE FILEN når du har laget brukerne dine.
 
// Sikring: bare tilgjengelig fra din egen maskin
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Bare tilgjengelig fra localhost.');
}
 
require __DIR__ . '/db.php';
 
$melding = '';
$suksess = false;
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $navn       = trim($_POST['navn'] ?? '');
    $brukernavn = trim($_POST['brukernavn'] ?? '');
    $passord    = $_POST['passord'] ?? '';
    $rolle      = $_POST['rolle'] ?? '';
 
    if ($navn === '' || $brukernavn === '' || strlen($passord) < 8) {
        $melding = 'Alt må fylles ut, og passordet må ha minst 8 tegn.';
    } elseif (!in_array($rolle, ['renholder', 'administrator'], true)) {
        $melding = 'Ugyldig rolle.';
    } else {
        $hash = password_hash($passord, PASSWORD_DEFAULT); // bcrypt med automatisk salt
        try {
            $stmt = hent_db()->prepare(
                'INSERT INTO brukere (navn, brukernavn, passord_hash, rolle) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$navn, $brukernavn, $hash, $rolle]);
            $melding = "Bruker '$brukernavn' ($rolle) er opprettet.";
            $suksess = true;
        } catch (PDOException $e) {
            $melding = 'Kunne ikke opprette bruker. Finnes brukernavnet fra før, eller er .env feil?';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nb">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Opprett bruker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topp"><span class="logo">Renholdsappen – opprett bruker (midlertidig)</span></header>
    <main class="side">
        <section class="innlogging">
            <h2>Ny bruker</h2>
 
            <?php if ($melding !== ''): ?>
                <p class="melding <?= $suksess ? 'info' : '' ?>"><?= htmlspecialchars($melding) ?></p>
            <?php endif; ?>
 
            <form method="post">
                <div class="felt">
                    <label for="navn">Navn</label>
                    <input type="text" id="navn" name="navn" required>
                </div>
                <div class="felt">
                    <label for="brukernavn">Brukernavn</label>
                    <input type="text" id="brukernavn" name="brukernavn" required>
                </div>
                <div class="felt">
                    <label for="passord">Passord (minst 8 tegn)</label>
                    <input type="password" id="passord" name="passord" required>
                </div>
                <div class="felt">
                    <label for="rolle">Rolle</label>
                    <select id="rolle" name="rolle">
                        <option value="administrator">Administrator</option>
                        <option value="renholder">Renholder</option>
                    </select>
                </div>
                <button type="submit" class="primaer">Opprett bruker</button>
            </form>
        </section>
    </main>
</body>
</html>
 