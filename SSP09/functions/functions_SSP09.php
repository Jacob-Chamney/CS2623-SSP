<?php

//declare(strict_types=1);

require_once dirname(dirname(__DIR__)) . "/PHP/functions.php";

function frosty_guessing(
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
) {
    $guess_found = "N";
    $won = false;
    $now = new DateTime("now", new DateTimeZone("America/Chicago"));
    $game_lastGuess = $now->format("Y-m-d H:i:s");

    if (str_contains($guess_tracked, $guess_letter)) {
        $guess_count_wrong++;
        $guess_image++;
    } elseif (!str_contains($secretWord, $guess_letter)) {
        $guess_tracked .= $guess_letter;
        $guess_count_wrong++;
        $guess_image++;
    } else {
        $guess_tracked .= $guess_letter;

        for ($i = 0; $i < $secretWord_len; $i++) {
            if ($secretWord_array[$i] === $guess_letter) {
                $guess_found = "Y";

                if ($i === 0) {
                    $guess_secretWord = $guess_letter . substr($guess_secretWord, 1);
                } else {
                    $guess_secretWord = substr($guess_secretWord, 0, $i)
                        . $guess_letter
                        . substr($guess_secretWord, $i + 1);
                }
            }
        }

        $won = str_replace("_", "", $guess_secretWord) === $secretWord;
    }

    $guess_count++;

    if ($guess_image > 5) {
        $guess_image = 5;
    }

    $_SESSION["guess_secretWord"] = $guess_secretWord;
    $_SESSION["guess_count"] = $guess_count;
    $_SESSION["guess_count_wrong"] = $guess_count_wrong;
    $_SESSION["guess_tracked"] = $guess_tracked;
    $_SESSION["guess_image"] = $guess_image;
    $_SESSION["guess_letter"] = $guess_letter;
    $_SESSION["game_lastGuess"] = $game_lastGuess;

    frosty_round(
        $game_started,
        $game_lastGuess,
        $secretWord_len,
        $secretWord_hint,
        $guess_count,
        $guess_count_wrong,
        $guess_tracked,
        $guess_image,
        $guess_secretWord
    );

    if ($won) {
        echo "<p><strong>🎉 You won! The word was: ";
        e($secretWord);
        echo "</strong></p>";
    }
}

function frosty_round(
    $game_started,
    $game_lastGuess,
    $secretWord_len,
    $secretWord_hint,
    $guess_count,
    $guess_count_wrong,
    $guess_tracked,
    $guess_image,
    $guess_secretWord
) {
    $right_count = strlen(str_replace("_", "", $guess_secretWord));

    echo "<div class='game-status'>";
    echo "<p>Game started: ";
    e($game_started);
    echo "</p>";

    echo "<p>Last guess: ";
    e($game_lastGuess);
    echo "</p>";

    echo "<hr>";

    echo "<p><strong>Secret word hint:</strong> ";
    e($secretWord_hint);
    echo "</p>";

    echo "<p><strong>Secret word length:</strong> " . (int) $secretWord_len . "</p>";

    echo "<p><strong>Current word:</strong> ";
    e($guess_secretWord);
    echo "</p>";

    echo "<p><strong>Total guesses:</strong> " . (int) $guess_count . "</p>";
    echo "<p><strong>Wrong guesses:</strong> " . (int) $guess_count_wrong . "</p>";
    echo "<p><strong>Right answers:</strong> " . (int) $right_count . "</p>";

    echo "<p><strong>Guessed letters:</strong> ";
    e($guess_tracked);
    echo "</p>";

    $img = "images/frosty" . (int) $guess_image . ".png";
    echo "<p><strong>Frosty is currently at:</strong></p>";
    echo "<img src='";
    e($img);
    echo "' alt='Frosty stage " . (int) $guess_image . "'>";
    echo "</div>";
}
