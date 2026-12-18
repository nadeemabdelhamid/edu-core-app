<?php

function getDB()
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    try {
        $host = getenv('DB_HOST');
        $port = getenv('DB_PORT') ?: 4000;
        $user = getenv('DB_USER');
        $pass = getenv('DB_PASSWORD');
        $name = getenv('DB_NAME');

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_SSL_CA => '/etc/ssl/certs/ca-certificates.crt',
            PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true,
        ];

        $dsn = "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4";

        $pdo = new PDO($dsn, $user, $pass, $options);

        return $pdo;

    } catch (PDOException $e) {
    error_log('PDO ERROR: ' . $e->getMessage());
    error_log('PDO MYSQL DRIVER: ' .
        (extension_loaded('pdo_mysql') ? 'loaded' : 'missing'));
    error_log('CA FILE EXISTS: ' .
        (file_exists('/etc/ssl/certs/ca-certificates.crt') ? 'yes' : 'no'));

    throw new RuntimeException('Database connection failed');
}
}
