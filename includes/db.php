<?php

$dbHost = getenv("DB_HOST") ?: "mysql-193c2dec-jordynchrissy.f.aivencloud.com";
$dbPort = getenv("DB_PORT") ?: "25298";
$dbName = getenv("DB_NAME") ?: "otot_db";
$dbUsername = getenv("DB_USER") ?: "avnadmin";
$dbPassword = getenv("DB_PASSWORD") ?: "AVNS_br7NgQfvyh8Wnoqunou";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

if ($dbHost !== "localhost") {
    $options[PDO::MYSQL_ATTR_SSL_CA] = __DIR__ . "/ca.pem";
    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
}

try {
    $pdo = new PDO(
        "mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4",
        $dbUsername,
        $dbPassword,
        $options
    );
} catch (PDOException $e) {
    error_log("OTOT database error: " . $e->getMessage());
    http_response_code(500);
    exit("Sorry! OTOT couldn't connect to the database.");
}
?>