<?php
require __DIR__ . '/auth.php';
krev_rolle('administrator');
?>
<!DOCTYPE html>
<html lang="nb">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rom – Renholdsappen</title>
    <link rel="stylesheet" href="style.css">
    <script src="rom.js" defer></script>
</head>
<body>
    <header class="topp">
        <span class="logo">Renholdsappen</span>
        <nav class="meny">
            <a href="admin.php">Status</a>
            <a href="rom.php" aria-current="page">Rom</a>
            <a href="brukere.php">Brukere</a>
        </nav>
        <span class="bruker">
            <?= htmlspecialchars($_SESSION['navn']) ?> (administrator) ·
            <a href="api/logout.php">Logg ut</a>
        </span>
    </header>
 
    <main class="side enkel">
        <section>
            <h1>Rom</h1>
            <p class="hjelp">Deaktiverte rom kan ikke fordeles, og de vises ikke for renholderne.</p>
            <div class="tabell-ramme">
                <table>
                    <thead>
                        <tr><th>Rom</th><th>Plassering</th><th>Vaskes</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody id="rom-rader"></tbody>
                </table>
            </div>
            <p id="liste-feil" class="melding" role="alert" hidden></p>
        </section>
 
        <section class="innlogging">
            <h2>Legg til rom</h2>
 
            <form id="rom-skjema" novalidate>
                <div class="felt">
                    <label for="navn">Romnavn</label>
                    <input type="text" id="navn" name="navn" maxlength="100" required>
                </div>
                <div class="felt">
                    <label for="plassering">Plassering</label>
                    <input type="text" id="plassering" name="plassering" maxlength="100" required>
                </div>
                <div class="felt">
                    <label for="vaskefrekvens_dager">Vaskes hver … dag</label>
                    <input type="number" id="vaskefrekvens_dager" name="vaskefrekvens_dager" min="1" max="365" value="7" required>
                </div>
 
                <p id="rom-melding" class="melding" role="alert" aria-live="polite" hidden></p>
 
                <button type="submit" class="primaer">Legg til rom</button>
            </form>
        </section>
    </main>
</body>
</html>
 