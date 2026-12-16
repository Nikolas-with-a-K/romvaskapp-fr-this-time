<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/db.php';
krev_rolle('administrator');
 
// Valgene i skjemaet hentes fra databasen
$db = hent_db();
$rom = $db->query('SELECT id, navn, plassering FROM rom WHERE aktiv = 1 ORDER BY navn')->fetchAll();
$renholdere = $db->query(
    "SELECT id, navn FROM brukere WHERE rolle = 'renholder' AND aktiv = 1 ORDER BY navn"
)->fetchAll();
$idag = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="nb">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrator – Renholdsappen</title>
    <link rel="stylesheet" href="style.css">
    <script src="admin.js" defer></script>
</head>
<body>
    <header class="topp">
        <span class="logo">Renholdsappen</span>
        <nav class="meny">
            <a href="admin.php" aria-current="page">Status</a>
            <a href="rom.php">Rom</a>
            <a href="brukere.php">Brukere</a>
        </nav>
        <span class="bruker">
            <?= htmlspecialchars($_SESSION['navn']) ?> (administrator) ·
            <a href="api/logout.php">Logg ut</a>
        </span>
    </header>
 
    <main class="side enkel">
        <section>
            <h1>Statusoversikt</h1>
            <div class="oppsummering" aria-live="polite">
                <div class="tall"><strong id="antall-vasket">0</strong><span class="status status-vasket">Vasket</span></div>
                <div class="tall"><strong id="antall-gjenstar">0</strong><span class="status status-gjenstar">Gjenstår</span></div>
                <div class="tall"><strong id="antall-forsinket">0</strong><span class="status status-forsinket">Forsinket</span></div>
            </div>
            <p class="hjelp">Viser dagens tildelinger og alt som ikke er vasket ennå.</p>
 
            <div class="tabell-ramme">
                <table>
                    <thead>
                        <tr>
                            <th>Rom</th><th>Plassering</th><th>Dato</th>
                            <th>Renholder</th><th>Status</th><th>Vasket</th>
                        </tr>
                    </thead>
                    <tbody id="status-rader"></tbody>
                </table>
            </div>
            <p id="status-feil" class="melding" role="alert" hidden></p>
        </section>
 
        <section class="innlogging">
            <h2>Fordel rom til renholder</h2>
 
            <form id="tildel-skjema" novalidate>
                <div class="felt">
                    <label for="rom_id">Rom</label>
                    <select id="rom_id" name="rom_id" required>
                        <option value="">Velg rom</option>
                        <?php foreach ($rom as $r): ?>
                            <option value="<?= (int) $r['id'] ?>">
                                <?= htmlspecialchars($r['navn']) ?> – <?= htmlspecialchars($r['plassering']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
 
                <div class="felt">
                    <label for="renholder_id">Renholder</label>
                    <select id="renholder_id" name="renholder_id" required>
                        <option value="">Velg renholder</option>
                        <?php foreach ($renholdere as $b): ?>
                            <option value="<?= (int) $b['id'] ?>"><?= htmlspecialchars($b['navn']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
 
                <div class="felt">
                    <label for="dato">Dato</label>
                    <input type="date" id="dato" name="dato" value="<?= $idag ?>" min="<?= $idag ?>" required>
                </div>
 
                <p id="tildel-melding" class="melding" role="alert" aria-live="polite" hidden></p>
 
                <button type="submit" class="primaer">Fordel rom</button>
            </form>
        </section>
    </main>
</body>
</html>
 