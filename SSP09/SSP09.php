<?php

//declare(strict_types=1);

session_start();

$navBase = '../';

// ── Initialization (only if session not yet started) ─────────────
if (!isset($_SESSION["secretWord"])) {
    $_SESSION["secretWord"] = "BLIZZARD"; // ≥7 chars, your choice
    $_SESSION["secretWord_hint"] = "Winter weather category";
    $_SESSION["secretWord_array"] = str_split(strtoupper($_SESSION["secretWord"]));
    $_SESSION["secretWord_len"] = strlen($_SESSION["secretWord"]);
    $_SESSION["guess_secretWord"] = str_repeat("_", $_SESSION["secretWord_len"]);
    $_SESSION["guess_count"] = 0;
    $_SESSION["guess_count_wrong"] = 0;
    $_SESSION["guess_tracked"] = "";
    $_SESSION["guess_image"] = 0;
    $_SESSION["guess_letter"] = "";
    // Apollo UTC fix — always use DateTimeZone
    $now = new DateTime("now", new DateTimeZone("America/Chicago"));
    $_SESSION["game_lastGuess"] = $now->format("Y-m-d H:i:s");
    $_SESSION["game_started"] = $now->format("Y-m-d H:i:s");
}

// ── Load session values into variables ─────────────────────────
$secretWord = isset($_SESSION["secretWord"]) ? $_SESSION["secretWord"] : "BLIZZARD";
$secretWord_hint = isset($_SESSION["secretWord_hint"]) ? $_SESSION["secretWord_hint"] : "";
$secretWord_array = isset($_SESSION["secretWord_array"]) ? $_SESSION["secretWord_array"] : [];
$secretWord_len = isset($_SESSION["secretWord_len"]) ? $_SESSION["secretWord_len"] : 0;
$guess_secretWord = isset($_SESSION["guess_secretWord"])
    ? $_SESSION["guess_secretWord"]
    : str_repeat("_", $secretWord_len);
$guess_count = isset($_SESSION["guess_count"]) ? $_SESSION["guess_count"] : 0;
$guess_count_wrong = isset($_SESSION["guess_count_wrong"]) ? $_SESSION["guess_count_wrong"] : 0;
$guess_tracked = isset($_SESSION["guess_tracked"]) ? $_SESSION["guess_tracked"] : "";
$guess_image = isset($_SESSION["guess_image"]) ? $_SESSION["guess_image"] : 0;
$guess_letter = isset($_SESSION["guess_letter"]) ? $_SESSION["guess_letter"] : "";
$game_lastGuess = isset($_SESSION["game_lastGuess"]) ? $_SESSION["game_lastGuess"] : "";
$game_started = isset($_SESSION["game_started"]) ? $_SESSION["game_started"] : "";

// ── HTML FORM ────────────────────────────────────────────────────
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CS2623 SSP09 Frosty Game: Chamney</title>
        <link rel="stylesheet" href="../CSS/main.css">
        <link rel="stylesheet" href="../CSS/table.css">
    </head>
    <body>
        <?php require_once dirname(__DIR__) . "/PHP/include_header.php"; ?>
        <div id="page-wrapper">
            <nav id="left-nav">
                <ul>
                    <li><a href="SSP09.php">Frosty Word Game</a></li>
                    <li><a href="SSP09_17_1/index.php">Strings, Numbers &amp; Dates</a></li>
                </ul>
            </nav>

            <main class="with-left-nav center-text">
                <?php require_once dirname(__DIR__) . "/PHP/include_topNav.php"; ?>

                <h1>Frosty Word Game</h1>
                <form method="post" action="SSP09.php">
            <label for="frosty_letter_guess">Guess a letter:</label>
            <input type="text" id="frosty_letter_guess" name="frosty_letter_guess"
                maxlength="1" required autocomplete="off">
            <button type="submit">Guess</button>
        </form>
        <?php
        if (filter_input(INPUT_SERVER, "REQUEST_METHOD") === "POST") {
            $raw = filter_input(
                INPUT_POST,
                "frosty_letter_guess",
                FILTER_SANITIZE_SPECIAL_CHARS
            );
            if ($raw === null) {
                $raw = "";
            }
            $guess_letter = strtoupper(trim($raw));

            if (ctype_alpha($guess_letter) && strlen($guess_letter) === 1) {
                require_once "functions/functions_SSP09.php";
                frosty_guessing(
                    $secretWord,
                    $secretWord_hint,
                    $guess_secretWord,
                    $guess_letter,
                    $guess_tracked,
                    $guess_count,
                    $guess_count_wrong,
                    $game_started,
                    $game_lastGuess,
                    $secretWord_len,
                    $secretWord_array,
                    $guess_image
                );
            } else {
                echo "<p>Enter a single letter.</p>";
            }
        }
        ?>
            </main>
        </div>
        <?php require_once dirname(__DIR__) . "/PHP/include_footer.php"; ?>
    </body>
</html>
