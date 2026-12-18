<?php
// TEMPORARY diagnostic page. Visit /health.php, then DELETE this file from your repo.
header('Content-Type: text/plain');
error_reporting(E_ALL);
ini_set('display_errors', '1');

echo "PHP version: " . PHP_VERSION . "\n";
echo "mysqli extension: " . (extension_loaded('mysqli') ? "OK" : "MISSING") . "\n";
echo "mbstring extension: " . (extension_loaded('mbstring') ? "OK" : "MISSING") . "\n";
echo "config.php present: " . (file_exists(__DIR__ . '/config.php') ? "yes" : "no") . "\n\n";

foreach (['MYSQLHOST', 'MYSQLPORT', 'MYSQLUSER', 'MYSQLPASSWORD', 'MYSQLDATABASE'] as $v) {
    $val = getenv($v);
    echo str_pad($v, 15) . ": " . (($val !== false && $val !== '') ? "set" : "NOT SET") . "\n";
}
echo "\n";

if (!extension_loaded('mysqli')) {
    exit("Cannot test the database: mysqli is missing (the Dockerfile was probably not used).\n");
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $cfg = file_exists(__DIR__ . '/config.php') ? require __DIR__ . '/config.php' : [];
    $env = function (array $names, $default) {
        foreach ($names as $n) {
            if (getenv($n) !== false && getenv($n) !== '') {
                return getenv($n);
            }
        }
        return $default;
    };
    $conn = new mysqli(
        $cfg['host'] ?? $env(['DB_HOST', 'MYSQLHOST'], 'localhost'),
        $cfg['user'] ?? $env(['DB_USER', 'MYSQLUSER'], 'root'),
        $cfg['pass'] ?? $env(['DB_PASS', 'MYSQLPASSWORD'], ''),
        $cfg['name'] ?? $env(['DB_NAME', 'MYSQLDATABASE'], 'regist_db'),
        (int) ($cfg['port'] ?? $env(['DB_PORT', 'MYSQLPORT'], 3306))
    );
    echo "Database connection: OK\n";
    foreach (['users', 'venues', 'workshops', 'registrations', 'payments'] as $t) {
        try {
            $n = $conn->query("SELECT COUNT(*) AS c FROM `$t`")->fetch_assoc()['c'];
            echo "table $t: OK ($n rows)\n";
        } catch (Throwable $e) {
            echo "table $t: MISSING (import railway_import.sql)\n";
        }
    }
} catch (Throwable $e) {
    echo "Database connection: FAILED - " . $e->getMessage() . "\n";
}
