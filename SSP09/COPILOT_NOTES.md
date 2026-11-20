# CS2623 Week 6 Copilot Notes

<!--toc:start-->

- [CS2623 Week 6 Copilot Notes](#cs2623-week-6-copilot-notes)
  - [SSP09 — Frosty Game](#ssp09--frosty-game)

<!--toc:end-->

## SSP09 — Frosty Game

| Suggestion | Action | Reason / Improvement |
|---|---|---|
| `str_split($secretWord)` for `$secretWord_array` | Accepted | Correct function to split the word into characters |
| `str_repeat("_", $secretWord_len)` for the hidden word | Accepted | Correct initial hidden-word pattern |
| `str_contains()` for already-guessed and in-word checks | Accepted | Cleaner PHP 8 alternative to `strpos() !== false` |
| `strlen(str_replace("_", "", $guess_secretWord))` for right count | Accepted | Counts revealed letters without an extra loop |
| `substr()` pattern for revealing letters | Accepted | Correct at position 0 and mid-word |
| `session_start()` before output | Accepted | Required for session persistence |
| `isset()` guard for all 12 session variables | Accepted | Prevents reinitializing the game on every request |
| Type-hinted function parameters | Accepted | `string`, `int`, `array`, and `void` match the exercise |
| `date("Y-m-d H:i:s")` | Improved | Replaced with `DateTime` + `America/Chicago` for Apollo |
| Unnormalized guess input | Improved | Added `strtoupper(trim())` before comparison |
| No single-letter validation | Improved | Added `ctype_alpha()` and a length check |
| Unescaped session output | Improved | Wrapped all echoed values in `htmlspecialchars()` |
| Win check before revealing the letter | Improved | Moved it after the reveal so the winning guess registers |
| `$guess_tracked` only stored wrong letters | Improved | Correct letters are now tracked and repeat guesses penalized |
| Uncapped `$guess_image` | Improved | Capped at `5` so it never requests `frosty6.png` |
| Game output echoed before the HTML | Improved | Moved the POST/display block below the form |
| `$_SESSION["guess_letter"] = $_POST[...]` | Rejected | Used `filter_input()` plus validation instead |
| `strpos()` without `!== false` | Rejected | Replaced with `str_contains()` |
| `rand()` | Rejected | Use `random_int()` where applicable |
| `match` expression for the cases | Rejected | Assignment requires `if/elseif/else` |
