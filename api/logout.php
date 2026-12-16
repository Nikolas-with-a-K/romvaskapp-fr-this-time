<?php
// api/logout.php – avslutter sesjonen og sender brukeren til forsiden
require __DIR__ . '/../auth.php';
start_sesjon();
$_SESSION = [];
session_destroy();
header('Location: ../index.php');
exit;
 