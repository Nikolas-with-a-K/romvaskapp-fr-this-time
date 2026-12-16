<?php
require __DIR__ . '/auth.php';
krev_rolle('administrator');
?>
<!DOCTYPE html>
<html lang="nb">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Brukere – Renholdsappen</title>
    <link rel="stylesheet" href="style.css">
    <script src="brukere.js" defer></script>
</head>
<body>
    <header class="topp">
        <span class="logo">Renholdsappen</span>
        <nav class="meny">
            <a href="admin.php">Status</a>
            <a href="rom.php">Rom</a>
            <a href="brukere.php" aria-current="page">Brukere</a>
        </nav>
        <span class="bruker">
            <?= htmlspecialchars($_SESSION['navn']) ?> (administrator) ·
            <a href="api/logout.php">Logg ut</a>
        </span>
    </header>
 
    <main class="side enkel">
        <section>
            <h1>Brukere</h1>
            <div class="tabell-ramme">
                <table>
                    <thead>
                        <tr><th>Navn</th><th>Brukernavn</th><th>Rolle</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody id="bruker-rader"></tbody>
                </table>
            </div>
            <p id="liste-feil" class="melding" role="alert" hidden></p>
        </section>
 
        <section class="innlogging">
            <h2>Legg til bruker</h2>
 
            <form id="bruker-skjema" novalidate>
                <div class="felt">
                    <label for="navn">Navn</label>
                    <input type="text" id="navn" name="navn" maxlength="100" required>
                </div>
                <div class="felt">
                    <label for="brukernavn">Brukernavn</label>
                    <input type="text" id="brukernavn" name="brukernavn" maxlength="50" autocomplete="off" required>
                </div>
                <div class="felt">
                    <label for="passord">Passord (minst 8 tegn)</label>
                    <input type="password" id="passord" name="passord" autocomplete="new-password" required>
                </div>
                <div class="felt">
                    <label for="rolle">Rolle</label>
                    <select id="rolle" name="rolle">
                        <option value="renholder">Renholder</option>
                        <option value="administrator">Administrator</option>
                    </select>
                </div>
 
                <p id="bruker-melding" class="melding" role="alert" aria-live="polite" hidden></p>
 
                <button type="submit" class="primaer">Opprett bruker</button>
            </form>
        </section>
    </main>
</body>
</html>
 