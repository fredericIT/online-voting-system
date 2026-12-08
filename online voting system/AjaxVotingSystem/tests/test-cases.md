# Test Cases

## Manual and automated checks

1. Database connection succeeds.
2. Candidate records display from database.
3. Selecting one candidate highlights the chosen option.
4. Valid vote persists in MySQL.
5. Duplicate student ID is rejected.
6. Empty student ID is rejected.
7. Missing candidate selection is rejected.
8. Invalid candidate ID is rejected.
9. Vote totals and percentages are correct.
10. Zero-vote candidates appear in the results set.
11. AJAX vote submission does not reload the page.
12. AJAX results refresh does not reload the page.
13. MySQL connection failure is handled gracefully.
14. Concurrent duplicate votes store only one record.
15. SQL injection attempts do not alter queries.
16. HTML/script injection attempts do not execute.
17. Empty election results are handled correctly.
18. Responsive layout works on desktop and mobile.
19. Add Candidate is accessible from the navigation and the candidate list.
20. Valid candidate details persist and appear in candidate listings and zero-vote results.
21. Empty required fields, oversized values, malformed inputs, and unsafe photo URLs are rejected without adding a candidate.
22. A missing or invalid candidate form session token is rejected.
23. A blank photo URL uses the default candidate portrait.
24. Successful submission redirects; refreshing or replaying the old form does not add another record.
25. Candidate input is escaped when redisplayed after an error or successful submission.
26. Candidate form errors preserve entered details, and navigation returns to the voting page.
27. Uploaded JPG, PNG, and WebP photos are stored and served as the candidate image; an upload takes priority over a photo URL.
28. Renamed scripts, SVGs, corrupt images, oversized files, and excessive image dimensions are rejected without creating a candidate or saving a photo.
29. An uploaded photo is re-encoded and resized to at most 1,200 pixels on its longest side, with a generated filename.
30. Photo selection previews the image, and oversized selections display a validation message.
31. Failed candidate inserts remove any newly saved photo, and failed form validation asks the user to select the photo again.
32. Requests larger than PHP's POST limit display a file-size error rather than a session-token error.

## Execution notes
The project was verified using PHP syntax checks and direct database queries with the local development MySQL instance. Browser-level verification was executed through HTTP requests against the running PHP server. Use the `tests/run-tests.sh` script for repeatable checks.
