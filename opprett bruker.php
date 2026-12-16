<?php
// opprett_bruker.php – lager en bruker fra terminalen.
// Bruk:  php opprett_bruker.php administrator
//        php opprett_bruker.php renholder
 
if (php_sapi_name() !== 'cli') {
    exit('Kan bare kjøres fra terminalen.');
}
 
require __DIR__ . '/db.php';
 
$rolle = $argv[1] ?? '';
if (!in_array($rolle, ['renholder', 'administrator'], true)) {
    exit("Bruk: php opprett_bruker.php renholder|administrator\n");
}
 
function spør(string $tekst): string {
    echo $tekst;
    return trim((string) fgets(STDIN));
}
 
$navn       = spør('Navn: ');
$brukernavn = spør('Brukernavn: ');
$passord    = spør('Passord: ');
 
if ($navn === '' || $brukernavn === '' || strlen($passord) < 8) {
    exit("Alt må fylles ut, og passordet må ha minst 8 tegn.\n");
}
 
$hash = password_hash($passord, PASSWORD_DEFAULT); // bcrypt, med automatisk salt
 
try {
    $stmt = hent_db()->prepare(
        'INSERT INTO brukere (navn, brukernavn, passord_hash, rolle) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$navn, $brukernavn, $hash, $rolle]);
    echo "Bruker '$brukernavn' ($rolle) er opprettet.\n";
} catch (PDOException $e) {
    echo "Kunne ikke opprette bruker (finnes brukernavnet fra før?).\n";
}
 