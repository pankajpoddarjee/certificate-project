<?php
$config = json_decode(file_get_contents(__DIR__ . '/config.json'), true);

$host = $config['mssql']['host'];
$port = $config['mssql']['port'];
$db   = $config['mssql']['database'];
$user = $config['mssql']['username'];
$pass = $config['mssql']['password'];

$dsn = "sqlsrv:Server={$host},{$port};Database={$db}";

try {
    
    $dbConn = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8
    ]);
} catch (PDOException $e) {
    die("DB Connection error: " . $e->getMessage());
}
