<?php

declare(strict_types=1);

require_once dirname(dirname(__DIR__)) . "/PHP/functions.php";

$navBase = '../../';

// ── POST handling ───────────────────────────────────────────────
$start = (int)(filter_input(INPUT_POST, 'start', FILTER_VALIDATE_INT) ?? 1);
$end   = (int)(filter_input(INPUT_POST, 'end', FILTER_VALIDATE_INT) ?? 20);
$score = (int)(filter_input(INPUT_POST, 'score', FILTER_VALIDATE_INT) ?? -1);

if ($start < 1) {
    $start = 1;
}
if ($end > 100) {
    $end   = 100;
}
if ($end < $start) {
    $end = $start;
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
            <main class="center-text">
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
                    <button type="submit">Run</button> 
                </form> 
                <?php if ($_SERVER['REQUEST_METHOD'] === 'POST') : ?> 
                <h2>FizzBuzz (for loop, <?= (int)$start ?>–<?= (int)$end ?>)</h2> 
                <ul> 
                    <?php for ($i = $start; $i <= $end; $i++) : ?> 
                    <li><?= htmlspecialchars(fn_fizzbuzz($i), ENT_QUOTES, 'UTF-8') ?></li> 
                    <?php endfor; ?> 
                </ul> 
                <h2>Day Names (while loop)</h2> 
                <ul> 
                    <?php $d = 0; while ($d <= 6) : ?> 
                    <li><?= htmlspecialchars(fn_weekdayName($d), ENT_QUOTES, 'UTF-8') ?></li> 
                        <?php $d++;
                    endwhile; ?> 
                </ul> 
                <h2>Grade Lookup (switch)</h2> 
                    <?php if ($score >= 0) : ?> 
                <p>Score <?= (int)$score ?>: 
                    Grade <strong><?= htmlspecialchars(fn_gradeLabel($score), ENT_QUOTES, 'UTF-8') ?></strong> 
                </p> 
                    <?php endif; ?> 
                <h2>Multiplication Table (do-while)</h2> 
                <table border="1"> 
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
                <?php endif; ?> 
            </main>
        </div>
        <?php require_once dirname(dirname(__DIR__)) . "/PHP/include_footer.php"; ?>
    </body>
</html> 
