<?php

//declare(strict_types=1); not introduced until PHP 7.0, so we will not use it here.

//date_default_timezone_set('America/Chicago');

use CS2623\Week4\FormatException;
use CS2623\Week4\ValidationException;

function fn_tableOpen($caption)
{
    echo '<table border="1" cellpadding="6" cellspacing="0">';
    echo '<tr style="background-color:#1B2A6B;color:#FFFFFF;">';
    echo ' <th colspan="3">';
    echo htmlspecialchars($caption, ENT_QUOTES, 'UTF-8');
    echo ' </th>';
    echo '</tr>';
    echo '<tr style="background-color:#006B7D;color:#FFFFFF;">';
    echo '<th>Day</th>
    <th>Details</th>
    <th>Time</th>';
    echo '
    </tr>';
}

function fn_tableClose()
{
    echo '</table>';
}

function fn_tableRowCurrent($day, $details, $time)
{
    echo '<tr style="background-color:#FFFF66;">';
    echo '<td>' . htmlspecialchars($day, ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td>' . htmlspecialchars($details, ENT_QUOTES, 'UTF-8') .
        '</td>';
    echo '<td>' . htmlspecialchars($time, ENT_QUOTES, 'UTF-8') . '</td>';
    echo '</tr>';
}

function fn_tableRow($day, $details, $time)
{
    echo '<td>' . htmlspecialchars($day, ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td>' . htmlspecialchars($details, ENT_QUOTES, 'UTF-8') .
        '</td>';
    echo '<td>' . htmlspecialchars($time, ENT_QUOTES, 'UTF-8') . '</td>';
    echo '</tr>';
}

function fn_dayOfWeek($day_num)
{
    if ($day_num === 1) {
        return 'Monday';
    } elseif ($day_num === 2) {
        return 'Tuesday';
    } elseif ($day_num === 3) {
        return 'Wednesday';
    } elseif ($day_num === 4) {
        return 'Thursday';
    } elseif ($day_num === 5) {
        return 'Friday';
    } elseif ($day_num === 6) {
        return 'Saturday';
    } elseif ($day_num === 7) {
        return 'Sunday';
    } else {
        return '';
    }
}

function fn_dayDetails($day_num)
{
    switch ($day_num) {
        case 1:
            return 'Slack off + poweroint presentations';
        case 2:
            return 'SSP03 homework + poweroint presentations';
        case 3:
            return 'SSP03 homework';
        case 4:
            return 'SSP04 homework';
        case 5:
            return 'SSP04 homework';
        case 6:
            return 'Week 2 quizes';
        case 7:
            return 'Rest day';
        default:
            return 'No schedule';
    }
}

function fn_dayTime($day_num)
{
    if ($day_num === 1 || $day_num === 3) {
        return '9:00 AM - 10:20 AM';
    } elseif ($day_num === 2 || $day_num === 4) {
        return '1:00 PM - 2:50 PM';
    } elseif ($day_num === 5) {
        return '10:00 AM - 11:00 AM';
    } elseif ($day_num === 6 || $day_num === 7) {
        return 'Flexible';
    } else {
        return 'TBD';
    }
}


// helper for echoing and escaping strings
function e($string)
{
    echo htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}


// Helper to format intervals nicely for display
function formatInterval($interval)
{
    $days = $interval->days;
    $hours = $interval->h;
    $minutes = $interval->i;
    return "{$days} days, {$hours} hours, {$minutes} minutes";
}

// validation function for contact form
function validateContact(array $data)
{
    $errors = [];
    // ZIP code
    $zip = isset($data['zip']) ? $data['zip'] : '';
    if (!preg_match('/^\d{5}(-\d{4})?$/', $zip)) {
        $errors[] = 'ZIP must be 5 digits or ZIP+4 (e.g. 74103 or 74103-1234).';
    }

    // Website
    if (!filter_var(isset($data['website']) ? $data['website'] : '', FILTER_VALIDATE_URL)) {
        $errors[] = 'Invalid website URL.';
    }

    // Age
    $age = filter_var(
        isset($data['age']) ? $data['age'] : '',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 120]]
    );

    if ($age === false) {
        $errors[] = 'Age must be a whole number between 1 and 120.';
    } else {
        $data['age'] = $age;
    }

    // Email
    if (!filter_var(isset($data['email']) ? $data['email'] : '', FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    }

    // Phone
    $phone = isset($data['phone']) ? $data['phone'] : '';
    if (!preg_match('/^\d{3}-\d{3}-\d{4}$/', $phone)) {
        $errors[] = 'Phone must be in format 555-555-5555.';
    }

    if ($errors) {
        throw new ValidationException(implode(' | ', $errors));
    }

    $code = isset($data['product_code']) ? $data['product_code'] : '';
    if (!preg_match('/^[A-Z]{2}\d{4}$/', $code)) {
        throw new FormatException(
            'Product code must be two uppercase letters followed by four digits (e.g. AB1234).'
        );
    }
    return $data;
}

function fn_fizzbuzz($n)
{
    if ($n % 15 === 0) {
        return 'FizzBuzz';
    } elseif ($n % 3 === 0) {
        return 'Fizz';
    } elseif ($n % 5 === 0) {
        return 'Buzz';
    } else {
        return (string)$n;
    }
}

function fn_gradeLabel($score)
{
    switch (true) {
        case $score >= 90:
            return 'A';
        case $score >= 80:
            return 'B';
        case $score >= 70:
            return 'C';
        case $score >= 60:
            return 'D';
        default:
            return 'F';
    }
}

function fn_weekdayName($dow)
{
    if ($dow === 0) {
        return 'Sunday';
    } elseif ($dow === 1) {
        return 'Monday';
    } elseif ($dow === 2) {
        return 'Tuesday';
    } elseif ($dow === 3) {
        return 'Wednesday';
    } elseif ($dow === 4) {
        return 'Thursday';
    } elseif ($dow === 5) {
        return 'Friday';
    } else {
        return 'Saturday';
    }
}

// PHP 8 compatibility shims for the Apollo PHP 5.5 server.

if (!function_exists('str_contains')) {
    function str_contains($haystack, $needle)
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

if (!function_exists('str_starts_with')) {
    function str_starts_with($haystack, $needle)
    {
        return $needle === '' || strpos($haystack, $needle) === 0;
    }
}

if (!function_exists('str_ends_with')) {
    function str_ends_with($haystack, $needle)
    {
        if ($needle === '') {
            return true;
        }

        return substr($haystack, -strlen($needle)) === $needle;
    }
}

if (!function_exists('random_int')) {
    function random_int($min, $max)
    {
        return mt_rand($min, $max);
    }
}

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
    $now = new DateTime("now", new DateTimeZone("America/Chicago"));
    $game_lastGuess = $now->format("Y-m-d H:i:s");

    // Case 1: Letter already guessed (penalize repeat guesses)
    if (str_contains($guess_tracked, $guess_letter)) {
        $guess_count_wrong++;
        $guess_image++;

        // Case 2: Winning guess — $guess_secretWord has no underscores left
    } elseif (str_replace("_", "", $guess_secretWord) === $secretWord) {
        // Display congratulations — no further guess processing
        echo "<p><strong>🎉 You won! The word was: "
            . htmlspecialchars($secretWord, ENT_QUOTES, "UTF-8") .
            "</strong></p>";

        // Case 3: Letter NOT in the secret word
    } elseif (!str_contains($secretWord, $guess_letter)) {
        $guess_tracked .= $guess_letter;
        $guess_count_wrong++;
        $guess_image++;

        // Case 4 (else): Letter IS in the secret word — reveal occurrences
    } else {
        for ($i = 0; $i < $secretWord_len; $i++) {
            if ($secretWord_array[$i] === $guess_letter) {
                $guess_found = "Y";
                if ($i === 0) {
                    // Position 0: replace first char, keep the rest
                    $guess_secretWord = $guess_letter . substr(
                        $guess_secretWord,
                        1
                    );
                } else {
                    // Mid-word: stitch left + letter + right
                    $guess_secretWord = substr($guess_secretWord, 0, $i)
                        . $guess_letter
                        . substr($guess_secretWord, $i + 1);
                }
            }
        }
    }
    $guess_count++;

    // Update ALL session variables
    $_SESSION["guess_secretWord"] = $guess_secretWord;
    $_SESSION["guess_count"] = $guess_count;
    $_SESSION["guess_count_wrong"] = $guess_count_wrong;
    $_SESSION["guess_tracked"] = $guess_tracked;
    $_SESSION["guess_image"] = $guess_image;
    $_SESSION["guess_letter"] = $guess_letter;
    $_SESSION["game_lastGuess"] = $game_lastGuess;

    // Call display function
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
    echo "<p>Last guess: " . htmlspecialchars($game_lastGuess, ENT_QUOTES, "UTF8") . "</p>";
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
