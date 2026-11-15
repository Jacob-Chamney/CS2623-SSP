<?php

//declare(strict_types=1);

include_once dirname(dirname(__DIR__)) . "/PHP/functions.php";

$navBase = '../../';
$dataDir  = __DIR__ . '/data/';
$logFile  = $dataDir . 'log.txt';
$message  = '';
$fileContent = '';

// Create data directory if it doesn't exist
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

// Handle form POST
$action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_SPECIAL_CHARS);
if ($action === null) {
    $action = 'add';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'clear') {
        file_put_contents($logFile, '');
        chmod($logFile, 0644);
        $message = 'Log cleared.';
    } else {
        $entry = filter_input(INPUT_POST, 'entry', FILTER_SANITIZE_SPECIAL_CHARS);
        if ($entry === null) {
            $entry = '';
        }
        $entry = trim($entry);

        if ($entry !== '') {
            $now  = new DateTime('now', new DateTimeZone('America/Chicago'));
            $line = $now->format('Y-m-d H:i:s') . ' — ' . $entry . PHP_EOL;
            file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
            chmod($logFile, 0644);
            $message = 'Entry saved.';
        } else {
            $message = 'Entry cannot be empty.';
        }
    }
}
// Read log file
if (file_exists($logFile)) {
    $fileContent = file_get_contents($logFile);
}

$fileSize = file_exists($logFile) ? filesize($logFile) : 0;

if (isset($_GET['download'])) {
    if (file_exists($logFile)) {
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="log.txt"');
        header('Content-Length: ' . filesize($logFile));
        readfile($logFile);
        exit;
    }

    header('Location: ' . basename(__FILE__));
    exit;
}

// List files in data directory
$files = [];

if (is_dir($dataDir)) {
    $files = array_filter(
        scandir($dataDir),
        function ($f) use ($dataDir) {
            return is_file($dataDir . $f);
        }
    );
}?> 

<!DOCTYPE html> 
<html lang="en"> 
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CS2623 SSP08 Ex 16-1: Chamney</title>
        <link rel="stylesheet" href="../../CSS/main.css">
        <link rel="stylesheet" href="../../CSS/table.css">
    </head>
    <body>
        <?php require_once dirname(dirname(__DIR__)) . "/PHP/include_header.php"; ?>
        <div id="page-wrapper">
            <nav id="left-nav">
                <ul>
                    <li><a href="../SSP08_03_1/index.php">Control Structures</a></li>
                    <li><a href="../SSP08_16_1/index.php">File I/O</a></li>
                </ul>
            </nav>
            <main class="with-left-nav center-text">
                <?php require_once dirname(dirname(__DIR__)) . "/PHP/include_topNav.php"; ?>
                <h1>File Log Demo</h1> 
                <?php if ($message) : ?> 
                <p><?php e($message); ?></p> 
                <?php endif; ?> 
                <form method="post"> 
                    <label>New log entry: 
                        <input type="text" name="entry" maxlength="200"> 
                        <input type="hidden" name="action" value="add">
                    </label> 
                    <button type="submit">Save Entry</button> 
                </form>
                <form method="post">
                    <input type="hidden" name="action" value="clear">
                    <button type="submit">Clear Log</button>
                </form>
                <p><a href="?download=1">Download Log</a></p>
                <h2>Log Contents</h2> 
                <p>Log size: <?= number_format((int) $fileSize) ?> bytes</p>
                <?php if ($fileContent !== '') : ?> 
                <pre><?php e($fileContent); ?></pre> 
                <?php else : ?> 
                <p>No entries yet.</p> 
                <?php endif; ?> 
                <h2>Files in /data/</h2> 
                <ul> 
                    <?php foreach ($files as $f) : ?> 
                    <li><?php e(basename($f)); ?></li> 
                    <?php endforeach; ?> 
                </ul> 
            </main>
        </div>
        <?php require_once dirname(dirname(__DIR__)) . "/PHP/include_footer.php"; ?>
    </body>
</html> 
