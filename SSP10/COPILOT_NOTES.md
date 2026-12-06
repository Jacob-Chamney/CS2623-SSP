# CS2623 Week 7 Copilot Notes

<!--toc:start-->

- [CS2623 Week 7 Copilot Notes](#cs2623-week-7-copilot-notes)
  - [SSP10 — Ex 19-01 (Regular Expressions)](#ssp10--ex-19-01-regular-expressions)
  - [SSP10 — Ex 20-01 (Error Handling)](#ssp10--ex-20-01-error-handling)

<!--toc:end-->

## SSP10 — Ex 19-01 (Regular Expressions)

| Suggestion                                                 | Action   | Reason / Improvement                                                  |
| ---------------------------------------------------------- | -------- | --------------------------------------------------------------------- |
| `filter_var()` for email and URL                           | Accepted | Built-in RFC-compliant checks; preferred over custom regex            |
| `filter_input(INPUT_POST, ...)` for every field            | Accepted | No direct `$_POST` access                                             |
| `preg_match()` for username, phone, and ZIP                | Accepted | Custom formats that `filter_var()` does not cover                     |
| `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` on all output | Accepted | XSS prevention for the success table and errors                       |
| `strlen()` guards before every `preg_match()`              | Improved | ReDoS protection; the length check runs before the regex              |
| Corrected phone and ZIP patterns from the PDF              | Improved | PDF lost its backslashes; restored the verified slide/rubric patterns |
| Server-side-only form                                      | Improved | Removed browser-side validation so the PHP checks are exercised       |
| Custom email or URL regex                                  | Rejected | `filter_var()` handles the edge cases correctly                       |
| `ereg()` / `eregi()`                                       | Rejected | Removed in PHP 7; use `preg_match()`                                  |
| User input as the regex pattern                            | Rejected | Code-injection risk; patterns stay string literals                    |

## SSP10 — Ex 20-01 (Error Handling)

| Suggestion                                                            | Action   | Reason / Improvement                                                                    |
| --------------------------------------------------------------------- | -------- | --------------------------------------------------------------------------------------- |
| PDO connection and query wrapped in `try` / `catch (PDOException $e)` | Accepted | Specific exception type with `PDO::ERRMODE_EXCEPTION`                                   |
| `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`                    | Accepted | Keeps row access as `$row["id"]` / `$row["name"]`                                       |
| `finally` for `$stmt = null` and `fclose($handle)`                    | Accepted | Cleanup runs whether the operation succeeds or throws                                   |
| `catch (PDOException \| RuntimeException $e)` and `$pdo?->query(...)` | Accepted | PHP 8 union catch and nullsafe operator, as required                                    |
| `DatabaseException extends RuntimeException`                          | Accepted | Custom exception with `$previous` as required                                           |
| `error_log($e->getMessage())` for every exception                     | Accepted | Keeps internal details out of the browser                                               |
| `DateTime` + `America/Chicago` timestamp                              | Accepted | Apollo timezone fix; no bare `date()`                                                   |
| Outer `catch (DatabaseException $e)` and `$pdo` guard                 | Improved | The sample's `throw` was uncaught; the page now stays alive and shows a generic message |
| `catch (Exception $e) { die($e->getMessage()); }`                     | Rejected | Exposes internals and kills the page                                                    |
| Raw SQL concatenation / `mysqli_connect()`                            | Rejected | SQL injection risk; PDO with prepared statements is required                            |
