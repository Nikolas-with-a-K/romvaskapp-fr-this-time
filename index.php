<?php
// index.php – forsiden med innlogging.
// Senere: hvis brukeren allerede er logget inn, send dem videre til riktig side etter rolle.
session_start();
 
$tittel = 'Renholdsappen';
 
// Kommer i neste steg:
// if (isset($_SESSION['rolle'])) {
//     header('Location: ' . ($_SESSION['rolle'] === 'administrator' ? 'admin.php' : 'renholder.php'));
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="nb">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($tittel) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body>
    <header class="topp">
        <span class="logo">Renholdsappen</span>
    </header>
 
    <main class="side">
        <section class="intro">
            <h1>Se hvilke rom som er vasket</h1>
            <p>Renholdere ser dagens rom og krysser av når de er ferdige. Administrator ser status for hele skolen.</p>
 
            <div class="eksempel" aria-label="Eksempel på romoversikt">
                <p class="eksempel-tittel">Slik ser oversikten ut</p>
                <ul class="romliste">
                    <li><span>Klasserom 101</span><span class="status status-vasket">Vasket</span></li>
                    <li><span>Kantina</span><span class="status status-gjenstar">Gjenstår</span></li>
                    <li><span>Toalett 2. etasje</span><span class="status status-forsinket">Forsinket</span></li>
                </ul>
            </div>
        </section>
 
        <section class="innlogging" aria-labelledby="logginn-tittel">
            <h2 id="logginn-tittel">Logg inn</h2>
 
            <form id="login-skjema" novalidate>
                <div class="felt">
                    <label for="brukernavn">Brukernavn</label>
                    <input type="text" id="brukernavn" name="brukernavn" autocomplete="username" required>
                </div>
 
                <div class="felt">
                    <label for="passord">Passord</label>
                    <div class="passord-rad">
                        <input type="password" id="passord" name="passord" autocomplete="current-password" required>
                        <button type="button" id="vis-passord" class="sekundaer" aria-pressed="false">Vis</button>
                    </div>
                </div>
 
                <p id="melding" class="melding" role="alert" aria-live="polite" hidden></p>
 
                <button type="submit" class="primaer">Logg inn</button>
            </form>
 
            <p class="hjelp">Rollen din (renholder eller administrator) bestemmes av kontoen din. Du velger den ikke selv.</p>
        </section>
    </main>
</body>
</html>
 