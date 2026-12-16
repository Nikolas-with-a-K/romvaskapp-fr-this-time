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
</head>
<body>
    <header class="topp"><span class="logo">Renholdsappen</span></header>
    <main class="side">
        <section class="intro">
            <h1>Hei, <?= htmlspecialchars($_SESSION['navn']) ?></h1>
            <p>Du er logget inn som renholder. Her kommer listen over rommene du skal vaske i dag.</p>
            <p><a href="api/logout.php">Logg ut</a></p>
        </section>
    </main>
</body>
</html>
 