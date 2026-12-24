# Lab 9 notes

## Task 1: arrays
1. What does unset() leave behind in the keys of an indexed array?
It leaves a gap. The other keys are not renumbered (for example 0 and 2).

2. Why did array_filter print keys 2, 3, 4? How do I get a fresh list?
It keeps the original keys of the matching items. array_values() numbers them from 0 again.

3. What is the PHP equivalent of JavaScript's map, filter and reduce?
array_map, array_filter and array_reduce.

4. What does usort need as its second argument, and what does <=> return?
A function that compares two items. <=> returns -1, 0 or 1.

5. Why is an array of records the same shape as JSON?
It is a list of items with named keys, like a JSON array of objects.

## Task 2: storage
1. What does LOCK_EX do and why does a web application need it?
It locks the file while writing, so two requests can't write at the same time.

2. What does loadEvents return when the file is damaged? Why not let the error show?
An empty list. The page keeps working and visitors don't see internal details.

3. Why is the data folder blocked with .htaccess?
So nobody can download the data file through the browser.

4. What did the test page print for each row?
6, 7, yes, 7, yes, yes, 6.

5. What would happen if two visitors saved at the same instant without a lock?
One change could overwrite the other, or the file could get damaged.

## Task 3: list
| Address | Events shown |
|---|---|
| category=Workshop | 2 |
| when=upcoming | 4 |
| when=past | 2 |
| q=lab | 3 |
| category=Talk&when=past | 0 |

1. What does `use ($category, $when, $q, $today)` do in the filter function?
It lets the function use these variables from outside it.

2. Why is the date compared as a string and why does this work?
The format is year-month-day with fixed digits, so text order is the same as date order.

3. Why are the flash messages looked up in an array instead of printed?
So only our own messages can show. Printing $_GET["msg"] directly would allow XSS.

4. Which array functions calculate the statistics?
array_filter, array_column, array_sum, array_count_values and count.

## Task 5: delete and export
| Address | Status | What the page shows |
|---|---|---|
| events.php | 200 | Events list |
| delete.php (typed) | 405 | Method Not Allowed message |
| nonexistent.php | 404 | Not Found |
| data/events.json | 403 | Forbidden |
| export.php | 200 | A CSV file downloads |

1. Why must delete use POST?
Links can be opened automatically by browsers or bots. Actions that change data should not happen that way.

2. What do the two headers in export.php do?
One says the content is CSV. The other makes the browser download it with a file name.

3. Why does delete.php use basename() before unlink()?
It removes folder paths, so only a file inside uploads can be deleted.

4. What does fputcsv do for a value that contains a comma?
It puts the value in quotes, so it stays in one cell.

## Task 6: upload
| Test | Result |
|---|---|
| Normal PNG | Saved, thumbnail shown |
| File over 1 MB | Refused with size message |
| fake.jpg (really text) | Refused, not a real image |
| shell.png (really PHP) | Refused, not a real image |

1. Why is the real type checked with finfo and not with the file name or the browser's type?
The name and browser type can be faked. finfo checks the file's actual content.

2. Why does the file get a random name?
So it can't overwrite another file or use a dangerous name.

3. What does .htaccess in uploads protect against?
Running scripts from the folder and listing its files.

4. Which PHP settings limit upload size?
upload_max_filesize and post_max_size in php.ini.

## Task 7: attack table
| # | What I did | What happened | Code that stopped it |
|---|---|---|---|
| 1 | Added a title with an img tag | Shown as text, no alert | e() in events.php |
| 2 | Put a script in the search address | Shown as text in the search box | e($q) |
| 3 | Opened delete.php directly | 405, nothing changed | REQUEST_METHOD check |
| 4 | Sent id=abc to delete.php | "That event does not exist" | filter_var and redirect |
| 5 | Uploaded a 2 MB image | Size message, nothing saved | file size check |
| 6 | Uploaded a text file as .png | Image message, nothing saved | finfo and getimagesize |
| 7 | Opened data file and uploads folder | Both refused (403) | .htaccess files |
| 8 | Sent id=1 OR 1=1 to the API | 404 JSON error | FILTER_VALIDATE_INT |

Something I would still improve: add CSRF tokens, a login for admin actions and a real database.