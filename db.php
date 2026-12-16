<?php
// db.php – kobler til MySQL med PDO. Hemmeligheter leses fra .env (ikke fra koden).
// Funksjonene er pakket i function_exists(), slik at filen trygt kan inkluderes flere ganger.
 
if (!function_exists('les_env')) {
    function les_env(string $fil): array {
        $verdier = [];
        if (!is_readable($fil)) {
            return $verdier;
        }
        foreach (file($fil, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linje) {
            $linje = trim($linje);
            if ($linje === '' || $linje[0] === '#' || strpos($linje, '=') === false) {
                continue;
            }
            [$nokkel, $verdi] = explode('=', $linje, 2);
            $verdier[trim($nokkel)] = trim($verdi);
        }
        return $verdier;
    }
}
 
if (!function_exists('hent_db')) {
    function hent_db(): PDO {
        static $pdo = null;
        if ($pdo !== null) {
            return $pdo;
        }
        $env = les_env(__DIR__ . '/.env');
        $dsn = 'mysql:host=' . ($env['DB_HOST'] ?? 'localhost')
             . ';dbname=' . ($env['DB_NAME'] ?? '')
             . ';charset=utf8mb4';
 
        $pdo = new PDO($dsn, $env['DB_USER'] ?? '', $env['DB_PASS'] ?? '', [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // ekte prepared statements
        ]);
        return $pdo;
    }
}
 