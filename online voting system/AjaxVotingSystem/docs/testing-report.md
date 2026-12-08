# Testing Report

## Verification

- PHP syntax checks passed for the application endpoints and database configuration.
- `bash tests/run-tests.sh` passed; the database contained three candidates.
- HTTP checks confirmed the candidates and results endpoints return JSON and include candidates with zero votes.
- Browser testing confirmed that a valid vote is submitted asynchronously and updates the results without a full-page reload.
- A repeated student ID was rejected by the server with HTTP 409; the vote total did not increase.
- The result dashboard displayed vote totals, percentages, and the chart.

## Screenshots

- [Candidate selection and voting form](./screenshots/voting-process.png)
- [Live results dashboard](./screenshots/results-dashboard.png)

The screenshots show the local demonstration database at the time of capture. Re-importing `database/university_election.sql` starts with the three candidate records and no votes.
