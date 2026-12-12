# CS2623 Final Project Copilot Notes

<!--toc:start-->

- [CS2623 Final Project Copilot Notes](#cs2623-final-project-copilot-notes)
  - [Authentication & Sessions](#authentication--sessions)
  - [Task CRUD & Validation](#task-crud--validation)
  - [Error Handling, Security & PHP 8](#error-handling-security--php-8)

<!--toc:end-->

## Authentication & Sessions

| Suggestion                                                     | Action   | Reason / Improvement                                                 |
| -------------------------------------------------------------- | -------- | -------------------------------------------------------------------- |
| `password_hash($password, PASSWORD_DEFAULT)`                   | Accepted | Secure one-way hash; no plain-text password storage                  |
| `password_verify($input, $row["password_hash"])`               | Accepted | Correctly verifies the submitted password                            |
| `auth_check.php` guard on protected pages                      | Accepted | Redirects unauthenticated users to login                             |
| `session_destroy()` + `unset($_SESSION)` on logout             | Accepted | Clears the session completely                                        |
| `filter_input()` for login and registration fields             | Accepted | No direct `$_POST` access                                            |
| `session_regenerate_id(true)` ahead of `$_SESSION` assignments | Improved | Prevents session fixation and reconciles the login/register ordering |

## Task CRUD & Validation

| Suggestion                                              | Action   | Reason / Improvement                                 |
| ------------------------------------------------------- | -------- | ---------------------------------------------------- |
| PDO prepared statements with named placeholders         | Accepted | Prevents SQL injection on every query                |
| `in_array()` for priority and status                    | Accepted | Rejects values outside the allowed sets              |
| `DateTime::createFromFormat("Y-m-d", $due_date)`        | Accepted | Validates the due-date format                        |
| `strlen($title) >= 1 && strlen($title) <= 200`          | Accepted | Enforces the task-title length rule                  |
| Ownership checks `WHERE id = :id AND user_id = :uid`    | Accepted | Prevents editing or deleting another user's task     |
| `rowCount()` after DELETE                               | Accepted | Confirms the task belonged to the user               |
| `header("Location: dashboard.php"); exit;` after writes | Accepted | Post/redirect/get behavior; avoids duplicate submits |
| `strlen($keyword) > 100` guard before keyword search    | Improved | ReDoS guard before filtering the task list           |

## Error Handling, Security & PHP 8

| Suggestion                                                                                       | Action   | Reason / Improvement                                                                                |
| ------------------------------------------------------------------------------------------------ | -------- | --------------------------------------------------------------------------------------------------- |
| `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` and `PDO::ATTR_EMULATE_PREPARES => false`          | Accepted | Catchable DB errors and native prepared statements                                                  |
| `error_log($e->getMessage())` with generic browser messages                                      | Accepted | Keeps internals out of the UI                                                                       |
| `TaskException extends RuntimeException` with `$previous`, plus `finally` cleanup                | Accepted | Domain-specific exception with guaranteed cleanup                                                   |
| PHP 8 features: union catch, nullsafe, `match`, `str_contains`, arrow functions, named arguments | Accepted | All required PHP 8 features appear in working code                                                  |
| `htmlspecialchars()` through the `e()` helper on every output                                    | Accepted | XSS prevention                                                                                      |
| Replaced PHP 8-only syntax with PHP 5.5 equivalents                                              | Improved | Apollo runs PHP 5.5; the PHP 8 version remains in history                                           |
| Ignored `config.php` with local/server credential switch                                         | Improved | Keeps real database credentials out of the public repo                                              |
| Raw `$_POST` / `$_GET`, SQL string concatenation, `die($e->getMessage())`, or `echo $e`          | Rejected | Security and error-leakage risks; use `filter_input()`, prepared statements, and `error_log()`      |
| Plain-text passwords, `date()` without a timezone, or missing ownership checks                   | Rejected | Use `password_hash()`/`password_verify()`, `DateTime` + `America/Chicago`, and `AND user_id = :uid` |
