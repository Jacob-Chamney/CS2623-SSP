<?php

//declare(strict_types=1);

require_once dirname(dirname(__DIR__)) . "/PHP/functions.php";

$navBase = '../../';

// ── POST handling ───────────────────────────────────────────────
$start = filter_input(INPUT_POST, 'start', FILTER_VALIDATE_INT);
if ($start === null || $start === false) {
    $start = 1;
}
$start = (int) $start;

$end = filter_input(INPUT_POST, 'end', FILTER_VALIDATE_INT);
if ($end === null || $end === false) {
    $end = 20;
}
$end = (int) $end;

$score = filter_input(INPUT_POST, 'score', FILTER_VALIDATE_INT);
if ($score === null || $score === false) {
    $score = -1;
}
$score = (int) $score;

$word = filter_input(INPUT_POST, 'word', FILTER_SANITIZE_SPECIAL_CHARS);
if ($word === null) {
    $word = '';
}

$repeat = filter_input(INPUT_POST, 'repeat', FILTER_VALIDATE_INT);
if ($repeat === null || $repeat === false) {
    $repeat = 3;
}
$repeat = (int) $repeat;

$rangeError = '';

if ($repeat < 0) {
    $repeat = 0;
}
if ($repeat > 20) {
    $repeat = 20;
}
if ($start < 1) {
    $start = 1;
}
if ($end > 100) {
    $end   = 100;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $start > $end) {
    $rangeError = 'Start must be less than or equal to End.';
}
?> 
<!DOCTYPE html> 
<html lang="en"> 
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CS2623 SSP08 Ex 03-1: Chamney</title>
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
                <h1>Control Structures Demo</h1> 
                <!-- Form --> 
                <form method="post"> 
                    <label>Start: <input type="number" name="start" min="1" max="100" 
                        value="<?= (int)$start ?>"></label> 
                    <label>End:   <input type="number" name="end"   min="1" max="100" 
                        value="<?= (int)$end ?>"></label> 
                    <label>Score (0-100): <input type="number" name="score" min="0" max="100" 
                        value="<?= ($score >= 0 ? (int)$score : '') ?>"></label> 
                    <label>Repeat word:
                        <input type="text" name="word"
                            value="<?php e($word); ?>">
                    </label>
                    <label>Times (1-20):
                        <input type="number" name="repeat" min="1" max="20"
                            value="<?= (int) $repeat ?>">
                    </label>
                    <button type="submit">Run</button> 
                </form>
                <?php if ($rangeError !== '') : ?>
                <div class="error"><?php e($rangeError); ?></div>
                <?php endif; ?>
                <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && $rangeError === '') : ?> 
                <h2>FizzBuzz (for loop, <?= (int)$start ?>–<?= (int)$end ?>)</h2> 
                <ul> 
                    <?php for ($i = $start; $i <= $end; $i++) : ?> 
                    <li><?php e(fn_fizzbuzz($i)); ?></li> 
                    <?php endfor; ?> 
                </ul> 
                <h2>Day Names (while loop)</h2> 
                <ul> 
                    <?php $d = 0; while ($d <= 6) : ?> 
                    <li><?php e(fn_weekdayName($d)); ?></li> 
                        <?php $d++;
                    endwhile; ?> 
                </ul> 
                <h2>Grade Lookup (switch)</h2> 
                    <?php if ($score >= 0) : ?> 
                <p>Score <?= (int)$score ?>: 
                    Grade <strong><?php e(fn_gradeLabel($score)); ?></strong> 
                </p> 
                    <?php endif; ?> 
                <h2>Multiplication Table (do-while)</h2> 
                <table class="data-table"> 
                    <?php $row = 1; do { ?> 
                    <tr>
                        <?php $col = 1; do { ?> 
                        <td><?= (int)$row * (int)$col ?></td> 
                            <?php $col++;
                        } while ($col <= 5); ?> 
                    </tr> 
                        <?php $row++;
                    } while ($row <= 5); ?> 
                </table> 
                <h2>Count Down (do-while, <?= (int) $end ?>–<?= (int) $start ?>)</h2>
                <ul>
                    <?php $n = $end; do { ?>
                    <li><?= (int) $n ?></li>
                        <?php $n--;
                    } while ($n >= $start); ?>
                </ul>
                <h2>Repeat Word (while loop)</h2>
                    <?php if ($word !== '' && $repeat > 0) : ?>
                <ul>
                        <?php $r = 0; while ($r < $repeat) : ?>
                    <li><?php e($word); ?></li>
                            <?php $r++;
                        endwhile; ?>
                </ul>
                    <?php else : ?>
                <p>Enter a word and a repeat count.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </main>
        </div>
        <?php require_once dirname(dirname(__DIR__)) . "/PHP/include_footer.php"; ?>
    </body>
</html> 
