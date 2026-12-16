<?php
require __DIR__ . '/auth.php';
krev_rolle('renholder');
?>
<!DOCTYPE html>
<html lang="nb">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dagens rom – Renholdsappen</title>
    <link rel="stylesheet" href="style.css">
    <script src="renholder.js" defer></script>
</head>
<body>
    <header class="topp">
        <span class="logo">Renholdsappen</span>
        <span class="bruker">
            <?= htmlspecialchars($_SESSION['navn']) ?> ·
            <a href="api/logout.php">Logg ut</a>
        </span>
    </header>
 
    <main class="side enkel">
        <section>
            <h1>Dagens rom</h1>
            <p id="oppsummering" class="hjelp" aria-live="polite">Laster …</p>
            <p id="feil" class="melding" role="alert" hidden></p>
            <ul id="rom-liste" class="rom-liste"></ul>
        </section>
    </main>
</body>
</html>
 