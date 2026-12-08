(function () {
    const app = window.AjaxVotingSystem;

    function formatPercentage(value) {
        return Number(value || 0).toFixed(2) + '%';
    }

    function updateSummaryCards(totalVotes, rows) {
        const candidateCount = document.getElementById('summary-candidate-count');
        const totalVotesEl = document.getElementById('summary-total-votes');
        const leadingCandidateEl = document.getElementById('summary-leading-candidate');
        const heroCandidateCount = document.getElementById('hero-candidate-count');
        const heroVoteCount = document.getElementById('hero-vote-count');
        const heroLeadingCandidate = document.getElementById('hero-leading-candidate');

        if (candidateCount) candidateCount.textContent = String(rows.length);
        if (totalVotesEl) totalVotesEl.textContent = String(totalVotes);
        if (heroCandidateCount) heroCandidateCount.textContent = String(rows.length);
        if (heroVoteCount) heroVoteCount.textContent = String(totalVotes);

        const leader = rows.length ? rows.reduce(function(best, candidate) {
            return Number(candidate.votes_received) > Number(best.votes_received) ? candidate : best;
        }, rows[0]) : null;

        const leaderName = leader ? leader.candidate_name : '-';
        if (leadingCandidateEl) leadingCandidateEl.textContent = leaderName;
        if (heroLeadingCandidate) heroLeadingCandidate.textContent = leaderName;
    }

    function updateResultsTable(rows) {
        const tableBody = document.getElementById('results-table-body');
        if (!tableBody) {
            return;
        }

        tableBody.innerHTML = '';

        if (!rows.length) {
            tableBody.innerHTML = '<tr><td colspan="4">No votes have been cast yet.</td></tr>';
            return;
        }

        rows.forEach(function(row) {
            const tr = document.createElement('tr');
            const nameCell = document.createElement('td');
            const deptCell = document.createElement('td');
            const votesCell = document.createElement('td');
            const percentageCell = document.createElement('td');

            nameCell.textContent = row.candidate_name;
            deptCell.textContent = row.department;
            votesCell.textContent = String(row.votes_received);

            const barWrapper = document.createElement('div');
            barWrapper.className = 'progress-bar';
            const bar = document.createElement('span');
            bar.style.width = formatPercentage(row.percentage).replace('%', '') + '%';
            barWrapper.appendChild(bar);

            percentageCell.innerHTML = '<div>' + formatPercentage(row.percentage) + '</div><div class="progress-bar"><span style="width: ' + (Number(row.percentage) || 0) + '%"></span></div>';

            tr.appendChild(nameCell);
            tr.appendChild(deptCell);
            tr.appendChild(votesCell);
            tr.appendChild(percentageCell);
            tableBody.appendChild(tr);
        });
    }

    function updateChart(rows) {
        const canvas = document.getElementById('resultsChart');
        if (!canvas) {
            return;
        }

        const labels = rows.map(function(row) {
            return row.candidate_name;
        });

        const data = rows.map(function(row) {
            return Number(row.votes_received);
        });

        if (!app.chart) {
            app.chart = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Votes Received',
                        data: data,
                        backgroundColor: ['#2563EB', '#10B981', '#102A43'],
                        borderRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
            return;
        }

        app.chart.data.labels = labels;
        app.chart.data.datasets[0].data = data;
        app.chart.update();
    }

    app.loadResults = function() {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'results.php', true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState !== 4) {
                return;
            }

            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    const payload = JSON.parse(xhr.responseText);
                    if (!payload || !payload.success) {
                        return;
                    }

                    app.currentResults = payload;
                    const rows = Array.isArray(payload.candidates) ? payload.candidates : [];
                    updateSummaryCards(Number(payload.total_votes || 0), rows);
                    updateResultsTable(rows);
                    updateChart(rows);
                } catch (error) {
                    console.error('Unable to parse result data:', error);
                }
            }
        };
        xhr.send();
    };
})();
