<?php
// Include the shared document head, navigation, and stylesheet links.
require __DIR__ . '/includes/header.php';
?>

    <main>
        <!-- Welcome area with summary values populated by the results AJAX request. -->
        <section class="hero" id="home">
            <div class="container hero-card">
                <div class="hero-copy">
                    <h1>Your Voice, Your Vote</h1>
                    <p>Participate in shaping the future of your university. Cast your vote for the student leader who will represent your community.</p>
                    <a href="#vote" class="primary-btn">Vote Now</a>
                </div>
                <div class="hero-panel" aria-label="Election summary">
                    <div class="mini-stat">
                        <span>Total candidates</span>
                        <strong id="hero-candidate-count">0</strong>
                    </div>
                    <div class="mini-stat">
                        <span>Total votes cast</span>
                        <strong id="hero-vote-count">0</strong>
                    </div>
                    <div class="mini-stat">
                        <span>Leading candidate</span>
                        <strong id="hero-leading-candidate">-</strong>
                    </div>
                </div>
            </div>
        </section>

        <!-- Candidate cards are loaded from candidates.php and inserted by voting.js. -->
        <section class="section" id="candidates" aria-labelledby="candidates-heading">
            <div class="container">
                <div class="section-header section-header-actions">
                    <div>
                        <h2 id="candidates-heading">Candidates</h2>
                        <p>Review the candidates and select the one you believe will best serve the university community.</p>
                    </div>
                    <a class="secondary-btn" href="add-candidate.php">Add Candidate</a>
                </div>
                <div id="candidate-list" aria-live="polite"></div>
            </div>
        </section>

        <!-- Voting form: voting.js validates the form and submits it to vote.php without reloading. -->
        <section class="section" id="vote">
            <div class="container vote-panel">
                <div class="section-header">
                    <h2>Cast Your Vote</h2>
                    <p>Enter your student ID and select a candidate to submit your vote.</p>
                </div>

                <form id="voting-form" novalidate>
                    <div class="form-grid">
                        <div class="field">
                            <label for="student-id">Student ID</label>
                            <input id="student-id" name="student_id" type="text" placeholder="Example: 24RP12345" maxlength="20" autocomplete="off">
                        </div>
                        <div class="field">
                            <label>Selected candidate</label>
                            <div id="selected-candidate-summary" class="summary-box">No candidate selected.</div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" id="vote-button" class="vote-button">Submit Vote</button>
                        <span id="vote-loading" class="status-message info hidden" aria-live="polite">Submitting your vote...</span>
                    </div>
                    <div id="vote-message" class="status-message" aria-live="polite"></div>
                </form>
            </div>
        </section>

        <!-- Live results: results.js fills in the summary, table, and chart from results.php. -->
        <section class="section" id="results">
            <div class="container">
                <div class="section-header">
                    <h2>Live Results</h2>
                    <p>Track the ongoing election outcome in real time.</p>
                </div>

                <div class="results-layout">
                    <div>
                        <div class="results-summary">
                            <div class="results-card">
                                <span class="label">Total candidates</span>
                                <span class="value" id="summary-candidate-count">0</span>
                            </div>
                            <div class="results-card">
                                <span class="label">Total votes</span>
                                <span class="value" id="summary-total-votes">0</span>
                            </div>
                            <div class="results-card">
                                <span class="label">Leading candidate</span>
                                <span class="value" id="summary-leading-candidate">-</span>
                            </div>
                        </div>

                        <!-- JavaScript creates one table row per candidate, including candidates with no votes. -->
                        <div class="results-table-wrap">
                            <table class="results-table" aria-label="Election results table">
                                <thead>
                                    <tr>
                                        <th>Candidate</th>
                                        <th>Department</th>
                                        <th>Votes</th>
                                        <th>Percentage</th>
                                    </tr>
                                </thead>
                                <tbody id="results-table-body"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Chart.js renders candidate vote totals in this canvas. -->
                    <div class="chart-wrap">
                        <canvas id="resultsChart" aria-label="Election result bar chart"></canvas>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php
// Include the shared footer and JavaScript files that power AJAX and the results chart.
require __DIR__ . '/includes/footer.php';
?>
