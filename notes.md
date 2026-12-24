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