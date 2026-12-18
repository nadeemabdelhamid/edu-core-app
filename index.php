<?php

require_once __DIR__ . '/config/database.php';

try {
    $pdo = getDB();

    echo "PDO database connection successful!";

    echo "<pre>";
    print_r($pdo->query("SHOW TABLES")->fetchAll());
    echo "</pre>";

} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "PDO connection failed.";
}
