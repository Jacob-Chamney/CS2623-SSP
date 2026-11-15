# CS2623 Week 5 Copilot Notes

<!--toc:start-->

- [CS2623 Week 5 Copilot Notes](#cs2623-week-5-copilot-notes)
  - [SSP09 — Ex 17-1 (Strings, Numbers & Dates)](#ssp09--ex-17-1-strings-numbers--dates)

<!--toc:end-->

## SSP09 — Ex 17-1 (Strings, Numbers & Dates)

| Suggestion                                | Action   | Reason / Improvement                                                             |
| ----------------------------------------- | -------- | -------------------------------------------------------------------------------- |
| `rand($min, $max)`                        | Improved | Replaced with `random_int($min, $max)` — cryptographically secure                |
| `str_contains()` suggestion               | Accepted | PHP 8.0+ function; correct for the PHP 8 environment                             |
| `date('Y-m-d')` without timezone          | Improved | Changed to `DateTime` + `DateTimeZone('America/Chicago')` for the Apollo UTC fix |
| `strpos() !== false` for the search check | Improved | Simplified to `str_contains()` — cleaner PHP 8 idiom                             |
| `number_format()` on currency output      | Accepted | Copilot correctly added `number_format()` with 2 decimal places                  |
| `str_ends_with()`                         | Accepted | PHP 8.0+ function; added alongside `str_contains()` and `str_starts_with()`      |
| `sprintf()` for the padded amount         | Accepted | `sprintf('%10.2f', $amount)` produces the required 10-character field            |
| `date_diff()` for days since January 1    | Accepted | Used `date_diff($yearStart, $now)->days` with the shared timezone                |
| Word count with `explode()`               | Improved | Added an empty-string guard before `count(explode(' ', $trimmed))`               |
