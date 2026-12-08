# University Online Voting System

## Project overview
This project is a complete AJAX-based online voting system for a university election. It allows students to view candidates, select one candidate, submit a vote without reloading the page, and see live election results from the MySQL database.

## Technologies used
- PHP 8+ with PDO MySQL, mbstring, fileinfo, and GD extensions
- MySQL 8 / MariaDB-compatible database
- PDO with prepared statements
- Native JavaScript with XMLHttpRequest
- HTML5, CSS3, responsive layout design
- Chart.js via CDN for the results graph
- Apache or PHP built-in development server for local deployment

## System features
- Candidate listing retrieved from the database
- Add Candidate page with validated details, photo uploads with a preview, and an optional photo URL
- Student ID validation and candidate selection
- AJAX vote submission with JSON responses
- Duplicate vote prevention via database UNIQUE constraint
- Dynamic election results dashboard
- Responsive layout for desktop and mobile devices
- Error handling for invalid requests and server issues

## Folder structure
```text
AjaxVotingSystem/
├── index.php
├── add-candidate.php
├── vote.php
├── results.php
├── candidates.php
├── config/
│   └── database.php
├── includes/
│   ├── header.php
│   └── footer.php
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── responsive.css
│   ├── js/
│   │   ├── app.js
│   │   ├── voting.js
│   │   └── results.js
│   └── images/
│       ├── logo.svg
│       └── default-candidate.svg
├── database/
│   └── university_election.sql
├── docs/
│   ├── README.md
│   ├── technical-report.md
│   ├── testing-report.md
│   └── screenshots/
├── tests/
│   ├── run-tests.sh
│   └── test-cases.md
└── .htaccess (optional)
```

## Quick start
From the project root, you can launch the app with a single command:

```bash
cd AjaxVotingSystem
chmod +x start.sh
./start.sh
```

This starts the built-in PHP server on an available local port and prints the exact URL in the terminal, for example:

```text
http://127.0.0.1:46500/
```

You can also choose a specific port if needed:

```bash
./start.sh 8081
```

## Database installation
1. Start MySQL.
2. Create a database named `university_election`.
3. Run the SQL file:

```bash
mysql -uroot -S /tmp/school-dev-mysql/mysqld.sock < database/university_election.sql
```

If you are using a standard local server, the command will usually be:

```bash
mysql -u root -p < database/university_election.sql
```

## Apache configuration
The environment used here has Apache installed at `/etc/apache2` with document root `/var/www/html`. To deploy this project there, copy the project folder into the web root, then ensure the project is readable by the web server user.

Example:

```bash
sudo cp -r AjaxVotingSystem /var/www/html/
```

Then open:

```text
http://localhost/AjaxVotingSystem/
```

In this environment, the application was run directly from the project folder with PHP's built-in server:

```bash
cd /home/frederic/Pictures/online\ voting\ system/AjaxVotingSystem
php -S 127.0.0.1:8000
```

Accessible at:

```text
http://127.0.0.1:8000/
```

## How AJAX works
The application uses XMLHttpRequest to send asynchronous HTTP requests to the server.
- Candidates are loaded with `GET` requests.
- Votes are submitted with `POST` requests.
- PHP returns JSON responses.
- JavaScript updates the page without reloading it.

## Adding a candidate
Open **Add Candidate** in the navigation or beside the candidate list. Enter a full name, department, and manifesto. Use **Upload candidate photo** to choose a JPG, PNG, or WebP image and preview it before submitting. A photo URL is available as an alternative; an uploaded file takes priority. Leaving both blank uses the default portrait. Saved candidates appear with their pictures on the voting page and are included in the live results, even when they have zero votes.

Names and departments accept up to 150 characters, manifestos up to 5,000 characters, and photo URLs up to 255 characters. The form validates input on the server, uses a session token to protect submissions, and redirects after saving so refreshing does not create another candidate.

Uploaded photos must be no larger than 2 MB and 12 megapixels, with each side at most 6,000 pixels. The server checks the image contents, re-encodes the picture, and limits its longest side to 1,200 pixels. Photos are saved with generated filenames in `assets/images/candidates/`, which is created automatically and must be writable by PHP. After a form error, choose the file again before resubmitting. PHP's `upload_max_filesize` must be at least `2M` and `post_max_size` must allow room for the file plus the rest of the form (for example `8M`).

## How duplicate voting is prevented
Duplicate votes are prevented in multiple layers:
- JavaScript validates the form before submission.
- PHP validates the student ID and candidate ID server-side.
- MySQL enforces a UNIQUE constraint on `votes.student_id`.
- PDO catches duplicate-key exceptions and returns a clear error message.

This is a demonstration system. It does not authenticate the student identity. A real university election would require secure student login, identity verification, and proper access control.

## How results are calculated
The results page uses a left join between the `candidates` and `votes` tables to ensure all candidates are included, even when they have zero votes.

The percentage is computed as:

```text
(candidate_votes / total_votes) * 100
```

If there are zero votes, every candidate receives `0%`.

## How to run tests
A repeatable shell test script is included at `tests/run-tests.sh`.

```bash
cd AjaxVotingSystem
bash tests/run-tests.sh
```

Browser test evidence and screenshots are in [`testing-report.md`](./testing-report.md) and [`screenshots/`](./screenshots/).

## Known limitations
- The Add Candidate page has no administrator login and is intended for the local demonstration. A deployed election needs authenticated administrator access to candidate management.
- The system uses a student ID as the unique voter identifier for demonstration purposes only.
- The built-in PHP server is suitable for local testing, but a production deployment should use Apache with PHP-FPM or an equivalent hosting solution.
