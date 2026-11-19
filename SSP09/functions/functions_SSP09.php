<?php

declare(strict_types=1);

function frosty_guessing(
    string $secretWord,
    string $secretWord_hint,
    string $guess_secretWord,
    string $guess_letter,
    string $guess_tracked,
    int $guess_count,
    int $guess_count_wrong,
    string $game_started,
    string $game_lastGuess,
    int $secretWord_len,
    array $secretWord_array,
    int $guess_image
): void {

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
        echo "<p><strong>🎉 You won! The word was: "
            . htmlspecialchars($secretWord, ENT_QUOTES, "UTF-8")
            . "</strong></p>";
    }
}

function frosty_round(
    string $game_started,
    string $game_lastGuess,
    int $secretWord_len,
    string $secretWord_hint,
    int $guess_count,
    int $guess_count_wrong,
    string $guess_tracked,
    int $guess_image,
    string $guess_secretWord
): void {

    // Right answers = non-underscore characters revealed so far
    $right_count = strlen(str_replace("_", "", $guess_secretWord));
    echo "<div class='game-status'>";
    echo "<p>Game started: " . htmlspecialchars($game_started, ENT_QUOTES, "UTF-8")
        . "</p>";
    echo "<p>Last guess: " . htmlspecialchars($game_lastGuess, ENT_QUOTES, "UTF-8") . "</p>";
    echo "<hr>";
    echo "<p><strong>Secret word hint:</strong> " .
        htmlspecialchars($secretWord_hint, ENT_QUOTES, "UTF-8") . "</p>";
    echo "<p><strong>Secret word length:</strong> " . $secretWord_len . "</p>";
    echo "<p><strong>Current word:</strong> " . htmlspecialchars(
        $guess_secretWord,
        ENT_QUOTES,
        "UTF-8"
    ) . "</p>";
    echo "<p><strong>Total guesses:</strong> " . $guess_count . "</p>";
    echo "<p><strong>Wrong guesses:</strong> " . $guess_count_wrong . "</p>";
    echo "<p><strong>Right answers:</strong> " . $right_count . "</p>";
    echo "<p><strong>Guessed letters:</strong> " . htmlspecialchars(
        $guess_tracked,
        ENT_QUOTES,
        "UTF-8"
    ) . "</p>";

    // Dynamic Frosty image — $guess_image selects the current image
    $img = "images/frosty" . $guess_image . ".png";
    echo "<p><strong>Frosty is currently at:</strong></p>";
    echo "<img src='" . htmlspecialchars($img, ENT_QUOTES, "UTF-8") . "'
        alt='Frosty stage " . $guess_image . "'>";
    echo "</div>";
}
