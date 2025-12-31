<?php
###################################################################
#
#	Statistik Script für AzuraCast und IceCast
#
#	Autor: Johann Danner
#	Version: 
#
#	INCLUDE: Config.inc.php in Datei einbinden
#	require_once("inc/config.inc.php");   
#	include ("inc/config.inc.php");
###################################################################


##################  USER EINSTELLUNGEN  ###########################

// Lade .env Datei
$envFile = __DIR__ . '/../../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Überspringe Kommentare
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        // Parse KEY=VALUE
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        // Entferne Anführungszeichen falls vorhanden
        $value = trim($value, '"\'');

        putenv("$key=$value");
        $_ENV[$key] = $value;
    }
}

// Definiere Datenbank-Konstanten aus Umgebungsvariablen
define('DB_HOST', getenv('DB_HOST') ?: 'mysql80b.ssl-net.net');
define('DB_USER', getenv('DB_USER') ?: 'h13u228');
define('DB_PASS', getenv('DB_PASS') ?: 'Da05nnerj12');
define('DB_NAME', getenv('DB_NAME') ?: 'h13u228_stats');

###################################################################
##############  AB HIER NICHTS MEHR ÄNDERN  #######################
###################################################################

##### Datenbankverbindungen #####

$pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8", DB_USER, DB_PASS);
$con = mysqli_connect(DB_HOST,DB_USER,DB_PASS,DB_NAME);
