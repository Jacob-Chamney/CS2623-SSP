<?php

//declare(strict_types=1);

require_once dirname(dirname(__DIR__)) . "/PHP/functions.php";

$navBase = '../../';

$tz = new DateTimeZone('America/Chicago');  // Apollo UTC fix

// ── POST data ──────────────────────────────────────────────────
$inputText = filter_input(INPUT_POST, 'text', FILTER_SANITIZE_SPECIAL_CHARS);
if ($inputText === null) {
    $inputText = '';
}

$inputNum = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT);
if ($inputNum === null || $inputNum === false) {
    $inputNum = 0.0;
}

$searchFor = filter_input(INPUT_POST, 'search', FILTER_SANITIZE_SPECIAL_CHARS);
if ($searchFor === null) {
    $searchFor = '';
}

// ── String operations ──────────────────────────────────────────
$lower     = strtolower($inputText);
$upper     = strtoupper($inputText);
$trimmed   = trim($inputText);
$wordCount = $trimmed === '' ? 0 : count(explode(' ', $trimmed));
$vowelsReplaced = str_replace(
    ['a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U'],
    '*',
    $inputText
);
$firstTen = substr($inputText, 0, 10);
$length    = strlen($trimmed);
$contains  = $searchFor !== '' ? str_contains(
    strtolower($trimmed),
    strtolower($searchFor)
) : null;
$startsWith = $searchFor !== '' ? str_starts_with(
    strtolower($trimmed),
    strtolower($searchFor)
) : null;
$endsWith = $searchFor !== ''
? str_ends_with(strtolower($trimmed), strtolower($searchFor))
: null;

// ── Number operations ──────────────────────────────────────────
$formatted   = number_format((float)$inputNum, 2);
$currency    = '$' . $formatted;
$paddedAmount = sprintf('%10.2f', (float) $inputNum);
$randNum     = random_int(1, 100);   // secure; never use rand()
$rounded     = round((float)$inputNum, 0);
$ceiling     = (int)ceil((float)$inputNum);

// ── Date operations ────────────────────────────────────────────
$now         = new DateTime('now', $tz);
$yearStart = new DateTime($now->format('Y') . '-01-01', $tz);
$daysSinceNewYear = date_diff($yearStart, $now)->days;
$formatted_date = $now->format('l, F j, Y');       // e.g. Saturday, October 10,2026
$formatted_time = $now->format('g:i:s A T');       // e.g. 11:45:30 PM CDT
$tomorrow    = (new DateTime('tomorrow', $tz))->format('Y-m-d');
$daysUntilXmas = (new DateTime('now', $tz))->diff(new DateTime('December 25', $tz)) -> days;
?> 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CS2623 SSP09 Ex 17-1: Chamney</title>
        <link rel="stylesheet" href="../../CSS/main.css">
        <link rel="stylesheet" href="../../CSS/table.css">
    </head>
    <body>
        <?php require_once dirname(dirname(__DIR__)) . "/PHP/include_header.php"; ?>
        <div id="page-wrapper">
            <nav id="left-nav">
                <ul>
                    <li><a href="../SSP09_17_1/index.php">Strings, Numbers &amp; Dates</a></li>
                    <li><a href="../SSP09.php">Frosty Word Game</a></li>
                </ul>
            </nav>
            <main class="with-left-nav center-text">
                <?php require_once dirname(dirname(__DIR__)) . "/PHP/include_topNav.php"; ?>
                <h1>String, Number &amp; Date Functions</h1> 
                <form method="post"> 
                    <label>Enter text:<br> 
                        <input type="text" name="text" size="40" 
                            value="<?php e($inputText); ?>"> 
                    </label><br> 
                    <label>Search within text: 
                        <input type="text" name="search" size="20" 
                            value="<?php e($searchFor); ?>"> 
                    </label><br> 
                    <label>Dollar amount: 
                        <input type="number" step="0.01" name="amount" 
                            value="<?php e((string) $inputNum); ?>"> 
                    </label><br> 
                    <button type="submit">Analyze</button> 
                </form> 
                <?php if ($_SERVER['REQUEST_METHOD'] === 'POST') : ?> 
                <h2>String Results</h2> 
                <ul> 
                    <li>Original: <?php e($inputText); ?></li> 
                    <li>Lowercase: <?php e($lower); ?></li> 
                    <li>Uppercase: <?php e($upper); ?></li> 
                    <li>Trimmed length: <?= (int)$length ?> characters</li> 
                    <?php if ($contains !== null) :?>
                    <li>Ends with it: <?= $endsWith ? 'Yes' : 'No' ?></li>
                    <li>Contains "<?php e($searchFor); ?>": <?=
                        $contains ? 'Yes' : 'No' ?></li> 
                    <li>Starts with it: <?= $startsWith ? 'Yes' : 'No' ?></li> 
                    <?php endif; ?> 
                    <li>Vowels replaced: <?php e($vowelsReplaced); ?></li>
                    <li>First 10 characters: <?php e($firstTen); ?></li>
                    <li>Word count: <?= (int) $wordCount ?></li>
                </ul> 
                <h2>Number Results</h2> 
                <ul> 
                    <li>Formatted: <?php e($currency); ?></li> 
                    <li>Rounded:   <?= number_format((float)$rounded, 0) ?></li> 
                    <li>Ceiling:   <?= (int)$ceiling ?></li> 
                    <li>Random (1-100): <?= (int)$randNum ?></li> 
                    <li>Padded amount: <pre><?php e($paddedAmount); ?></pre></li>
                </ul> 
                <?php endif; ?> 
                <h2>Date & Time (US Central / Apollo-safe)</h2> 
                <ul> 
                    <li>Today: <?php e($formatted_date); ?></li> 
                    <li>Time:  <?php e($formatted_time); ?></li> 
                    <li>Tomorrow: <?php e($tomorrow); ?></li> 
                    <li>Days until Christmas: <?= (int)$daysUntilXmas ?></li> 
                    <li>Days since January 1: <?= (int) $daysSinceNewYear ?></li>
                </ul> 
            </main>
        </div>
        <?php require_once dirname(dirname(__DIR__)) . "/PHP/include_footer.php"; ?>
    </body>
</html> 
