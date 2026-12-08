(function() {
    const app = window.AjaxVotingSystem;

    function renderSelectedCandidateSummary() {
        const summary = document.getElementById('selected-candidate-summary');
        if (!summary) {
            return;
        }

        if (!app.selectedCandidateId) {
            summary.textContent = 'No candidate selected.';
            return;
        }

        const candidate = app.getCandidateById(app.selectedCandidateId);
        if (!candidate) {
            summary.textContent = 'No candidate selected.';
            return;
        }

        summary.textContent = candidate.full_name + ' — ' + candidate.department;
    }

    function renderCandidateCards(candidates) {
        const container = document.getElementById('candidate-list');
        if (!container) {
            return;
        }

        if (!candidates.length) {
            container.innerHTML = '<div class="empty-state">No candidates are available at the moment.</div>';
            return;
        }

        container.innerHTML = '';

        candidates.forEach(function(candidate) {
            const card = document.createElement('article');
            card.className = 'candidate-card' + (Number(candidate.candidate_id) === Number(app.selectedCandidateId) ? ' selected' : '');

            const photoWrap = document.createElement('div');
            photoWrap.className = 'candidate-photo-wrap';

            const photo = document.createElement('img');
            photo.className = 'candidate-photo';
            photo.src = candidate.photograph || 'assets/images/default-candidate.svg';
            photo.alt = candidate.full_name + ' candidate photograph';
            photoWrap.appendChild(photo);

            const body = document.createElement('div');
            body.className = 'candidate-body';

            const name = document.createElement('h3');
            name.textContent = candidate.full_name;

            const department = document.createElement('span');
            department.className = 'department-tag';
            department.textContent = candidate.department;

            const manifesto = document.createElement('p');
            manifesto.className = 'candidate-manifesto';
            manifesto.textContent = candidate.manifesto;

            const selectionRow = document.createElement('label');
            selectionRow.className = 'candidate-select';

            const radio = document.createElement('input');
            radio.type = 'radio';
            radio.name = 'candidate';
            radio.value = candidate.candidate_id;
            radio.checked = Number(candidate.candidate_id) === Number(app.selectedCandidateId);
            radio.setAttribute('aria-label', 'Select ' + candidate.full_name);

            const labelText = document.createElement('span');
            labelText.textContent = 'Select candidate';

            selectionRow.appendChild(radio);
            selectionRow.appendChild(labelText);

            radio.addEventListener('change', function() {
                app.selectedCandidateId = Number(candidate.candidate_id);
                app.selectedCandidateName = candidate.full_name;
                renderSelectedCandidateSummary();
                document.querySelectorAll('.candidate-card').forEach(function(item) {
                    item.classList.toggle('selected', item.contains(radio));
                });
            });

            body.appendChild(name);
            body.appendChild(department);
            body.appendChild(manifesto);
            body.appendChild(selectionRow);
            card.appendChild(photoWrap);
            card.appendChild(body);
            container.appendChild(card);
        });
    }

    app.loadCandidates = function() {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'candidates.php', true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState !== 4) {
                return;
            }

            if (xhr.status >= 200 && xhr.status < 300) {
                let payload;
                try {
                    payload = JSON.parse(xhr.responseText);
                } catch (error) {
                    return;
                }

                if (payload && payload.success && Array.isArray(payload.data)) {
                    app.candidates = payload.data;
                    renderCandidateCards(payload.data);
                    renderSelectedCandidateSummary();
                }
            }
        };
        xhr.send();
    };

    function submitVote(event) {
        event.preventDefault();

        if (app.voteInProgress) {
            return;
        }

        const studentIdInput = document.getElementById('student-id');
        const voteButton = document.getElementById('vote-button');
        const messageBox = document.getElementById('vote-message');
        const loading = document.getElementById('vote-loading');

        if (!studentIdInput || !voteButton || !messageBox || !loading) {
            return;
        }

        const studentId = (studentIdInput.value || '').trim();
        const selectedCandidate = app.selectedCandidateId;

        if (!studentId || !/^[A-Za-z0-9]{6,20}$/.test(studentId)) {
            app.setMessage('vote-message', 'Please enter a valid student ID.', 'error');
            studentIdInput.focus();
            return;
        }

        if (!selectedCandidate) {
            app.setMessage('vote-message', 'Please select a candidate before submitting.', 'error');
            return;
        }

        loading.classList.remove('hidden');
        voteButton.disabled = true;
        app.voteInProgress = true;
        app.setMessage('vote-message', '', 'info');

        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'vote.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
        xhr.onreadystatechange = function() {
            if (xhr.readyState !== 4) {
                return;
            }

            loading.classList.add('hidden');
            voteButton.disabled = false;
            app.voteInProgress = false;

            try {
                const payload = JSON.parse(xhr.responseText);
                if (xhr.status >= 200 && xhr.status < 300 && payload.success) {
                    app.setMessage('vote-message', payload.message, 'success');
                    studentIdInput.value = '';
                    app.selectedCandidateId = null;
                    renderSelectedCandidateSummary();
                    document.querySelectorAll('input[name="candidate"]').forEach(function(input) {
                        input.checked = false;
                    });
                    document.querySelectorAll('.candidate-card').forEach(function(card) {
                        card.classList.remove('selected');
                    });
                    app.loadResults();
                    return;
                }

                app.setMessage('vote-message', payload.message || 'Unable to submit vote.', 'error');
            } catch (error) {
                app.setMessage('vote-message', 'There was a problem reaching the server. Please try again.', 'error');
            }
        };

        const formData = 'student_id=' + encodeURIComponent(studentId) + '&candidate_id=' + encodeURIComponent(String(selectedCandidate));
        xhr.send(formData);
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (!document.getElementById('voting-form')) {
            return;
        }

        app.loadCandidates();
        const form = document.getElementById('voting-form');
        form.addEventListener('submit', submitVote);
    });
})();
