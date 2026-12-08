# Technical Report

## 1. Introduction
The University Online Voting System is a responsive election application designed to let students review candidates, cast a vote, and view live results without reloading the full page. The project was built using native PHP, MySQL, and JavaScript with AJAX using the browser's XMLHttpRequest object.

## 2. Problem statement
A university election requires a simple, efficient, and reliable system that allows voting quickly while preventing duplicate submissions. The application must let voters review candidate details and submit only one valid vote using their student ID while keeping the interface modern and user-friendly.

## 3. Objectives
- Create a modern university election homepage.
- Display candidates from the MySQL database.
- Accept one vote per student ID.
- Validate inputs on both client and server sides.
- Use AJAX to post and retrieve data without page refreshes.
- Display a results dashboard with votes and percentages.
- Provide documentation and test evidence.

## 4. Technologies used
- PHP 8 with PDO for database communication
- MySQL 8 database engine
- HTML5 and CSS3 for the frontend layout and styling
- Native JavaScript and XMLHttpRequest for AJAX
- Chart.js CDN for the bar chart
- Apache or PHP built-in server for local deployment

## 5. System architecture
The application follows a simple three-layer structure:

1. Presentation layer: HTML pages, CSS, and JavaScript in the `assets` directory.
2. Application layer: PHP endpoints in `index.php`, `vote.php`, `results.php`, and `candidates.php`.
3. Data layer: MySQL `candidates` and `votes` tables with foreign key and unique constraints.

The frontend communicates with the backend using AJAX and JSON, while the backend reads and writes data using prepared SQL statements.

## 6. Database design
The database is named `university_election` and contains two main tables:

### candidates
- `candidate_id` (PRIMARY KEY, AUTOINCREMENT)
- `full_name`
- `photograph`
- `department`
- `manifesto`

### votes
- `vote_id` (PRIMARY KEY, AUTOINCREMENT)
- `student_id` (UNIQUE)
- `candidate_id` (FOREIGN KEY to `candidates`)
- `voting_datetime` default current timestamp

A UNIQUE index prevents duplicate student IDs from being stored, even in concurrent requests.

## 7. AJAX voting workflow
The voting workflow is:
1. User enters a student ID and selects a candidate.
2. JavaScript validates the form.
3. `XMLHttpRequest` sends a POST request to `vote.php`.
4. PHP validates inputs and checks whether the candidate exists.
5. PDO executes an `INSERT` into the `votes` table.
6. The database rejects duplicates using the unique key.
7. PHP sends a JSON error or success message.
8. JavaScript updates the page without reloading it.

## 8. AJAX results retrieval
The results are loaded asynchronously with a GET request to `results.php`. The PHP code queries all candidates with their vote totals using a LEFT JOIN so that zero-vote candidates are still shown. The response includes:
- total votes cast
- candidate ID
- candidate name
- department
- vote counts
- percentage value

The result data is then rendered to the table and chart without reloading the page.

## 9. Security and validation
The project applies both client-side and server-side validation.

### Client-side
- Student ID format check
- Candidate selection required
- Button disabled while processing

### Server-side
- Request method validation
- Student ID sanitization and regex validation
- Candidate ID integer validation
- Candidate existence check
- Duplicate-key exception handling
- Prepared statements to prevent SQL injection

The application also avoids inserting untrusted values directly into `innerHTML` by using textContent and explicit DOM elements when updating the page.

## 10. Testing results
The project includes a repeatable test approach and checks for database connectivity, vote storage, duplicate prevention, invalid input handling, and chart refresh behavior. The testing report records which checks were executed and their status.

## 11. Conclusion
This system demonstrates how a lightweight university election can be implemented with native web technologies and AJAX. It meets the assignment goals by providing a complete backend, secure database logic, interactive frontend, and real-time election results dashboard.
