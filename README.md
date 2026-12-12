# CS2623 — Server-Side Programming

This repository contains coursework for CS2623 Server-Side Programming
at Oklahoma City Community College.

Student: Jacob Chamney

Semester: Fall 2026

This is a school project created for educational purposes.

## Final Project — Personal Task / Project Tracker

A PHP/MySQL task tracker with session-based authentication, task CRUD,
filtering, and keyword search.

### Requirements

- PHP 8 recommended
- MySQL

### Setup

1. Create a **new** MySQL database for the application.
2. Import `FinalProject/schema.sql` into that database.
3. Create `FinalProject/config.php` with your database connection settings.
   It is not included in the repository for security. Use this structure:

   ```php
   <?php

   $host = "localhost";
   $dbname = "your_database";
   $user = "your_username";
   $pass = "your_password";

   try {
       $pdo = new PDO(
           "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
           $user,
           $pass
       );
       $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
       $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
       $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
   } catch (PDOException $e) {
       error_log("DB connection failed: " . $e->getMessage());
       die("Database unavailable. Please try again later.");
   }
   ```

4. Serve the `FinalProject/` folder through your web server, or run:

   ```bash
   cd FinalProject
   php -S localhost:8000
   ```

5. Open the application in your browser.

### Test Login

- Username: `test01`
- Password: `test1234`

The test account must exist; the schema does not seed it.
Register it through the regisration page if it is not already there.

### Features

- Register, log in, and log out with session-based authentication
- Create, edit, and delete tasks
- Filter by status and priority
- Search task titles
- Due dates with overdue highlighting
- PDO prepared statements and escaped output

## Disclaimer

Oklahoma City Community College does not necessarily endorse the
content or the respective links of this web page.
