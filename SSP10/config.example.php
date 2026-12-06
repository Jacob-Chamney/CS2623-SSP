<?php

//declare(strict_types=1);

if (getenv("DB_HOST")) {
    $dbHost = getenv("DB_HOST");
    $dbName = getenv("DB_NAME");
    $dbUser = getenv("DB_USER");
    $dbPass = getenv("DB_PASS");
} else {
    $dbHost = "localhost";
    $dbName = "your_database";
    $dbUser = "your_username";
    $dbPass = "your_password";
}
