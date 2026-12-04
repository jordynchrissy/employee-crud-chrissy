<?php

if (file_exists(__DIR__ . "/config.local.php")) {
    require __DIR__ . "/config.local.php";
} else {
    $host = getenv("DB_HOST");
    $username = getenv("DB_USER");
    $password = getenv("DB_PASSWORD");
    $database = getenv("DB_NAME");
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $link = mysqli_connect($host, $username, $password, $database);
    mysqli_set_charset($link, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit("Database connection failed.");
}