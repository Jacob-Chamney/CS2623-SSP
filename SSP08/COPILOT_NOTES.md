# CS2623 Week 5 Copilot Notes

<!--toc:start-->

- [CS2623 Week 5 Copilot Notes](#cs2623-week-5-copilot-notes)
  - [SSP08 — Ex 03-1 (Control Structures)](#ssp08--ex-03-1-control-structures)
  - [SSP08 — Ex 16-1 (File I/O)](#ssp08--ex-16-1-file-io)

<!--toc:end-->

## SSP08 — Ex 03-1 (Control Structures)

| Suggestion                             | Action   | Reason / Improvement                                              |
| -------------------------------------- | -------- | ----------------------------------------------------------------- |
| `match` expression for `fn_dayOfWeek`  | Rejected | Exercise requires an if/elseif chain per Murach Ch03              |
| `match` expression for `fn_gradeLabel` | Rejected | Exercise requires a switch statement                              |
| Type hints on function parameters      | Accepted | `int` parameters and `string` returns align with `strict_types=1` |
| `for` loop boundary `$i <= $end + 1`   | Improved | Corrected to `$i <= $end`; off-by-one error                       |
| `echo` inside function body            | Improved | Functions return values; the view escapes and echoes them         |
| `while (true)` without a break guard   | Rejected | Replaced with bounded counted loops                               |
| Reusing the planner's `fn_dayOfWeek`   | Rejected | Wrong index range (1–7 vs 0–6); added `fn_weekdayName()`          |
| `start > end` silently clamped         | Improved | Now shows an error and skips the results                          |

## SSP08 — Ex 16-1 (File I/O)

| Suggestion                                     | Action   | Reason / Improvement                                                    |
| ---------------------------------------------- | -------- | ----------------------------------------------------------------------- |
| `date()` without timezone in the log timestamp | Improved | Replaced with `DateTime` + `DateTimeZone('America/Chicago')` for Apollo |
| `fopen()`/`fgets()` for a small log file       | Improved | Simplified to `file_get_contents()` — less code, same result            |
| User input directly in a file path             | Rejected | Used `basename()` to prevent directory traversal                        |
| `LOCK_EX` omitted on `file_put_contents()`     | Improved | Added `FILE_APPEND \| LOCK_EX` to prevent race conditions               |
| `scandir()` without filtering `.` and `..`     | Improved | Added `is_file()` filter via `array_filter()`                           |
| World-writable `0777` log permissions          | Rejected | Set the log file to `0644` with `chmod()`                               |
| Download link without headers                  | Improved | Added `Content-Disposition: attachment` + `readfile()`                  |
