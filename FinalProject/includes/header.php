<?php

//declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/functions.php";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CS2623 Final Project: Chamney</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header>
            <h1>Personal Task Tracker</h1>
            <nav>
                <?php if (isset($_SESSION["user_id"])) : ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="task_add.php">Add Task</a>
                <a href="logout.php">Logout</a>
                <?php else : ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
                <?php endif; ?>
            </nav>
        </header>
