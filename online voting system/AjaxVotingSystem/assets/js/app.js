window.AjaxVotingSystem = window.AjaxVotingSystem || {
    selectedCandidateId: null,
    selectedCandidateName: '',
    candidates: [],
    currentResults: { total_votes: 0, candidates: [] },
    voteInProgress: false,
    chart: null,
    pollingTimer: null,
};

window.AjaxVotingSystem.escapeHtml = function(input) {
    const value = String(input ?? '');
    return value
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
};

window.AjaxVotingSystem.setMessage = function(elementId, message, type) {
    const element = document.getElementById(elementId);
    if (!element) {
        return;
    }

    element.textContent = message || '';
    element.className = 'status-message';
    if (type) {
        element.classList.add(type);
    }
};

window.AjaxVotingSystem.clearMessage = function(elementId) {
    const element = document.getElementById(elementId);
    if (!element) {
        return;
    }
    element.textContent = '';
    element.className = 'status-message';
};

window.AjaxVotingSystem.handleAjaxError = function(xhr, fallbackMessage) {
    let message = fallbackMessage;

    if (xhr.responseText) {
        try {
            const parsed = JSON.parse(xhr.responseText);
            if (parsed && parsed.message) {
                message = parsed.message;
            }
        } catch (error) {
            message = fallbackMessage;
        }
    }

    return message;
};

window.AjaxVotingSystem.getCandidateById = function(candidateId) {
    return this.candidates.find(function(candidate) {
        return Number(candidate.candidate_id) === Number(candidateId);
    }) || null;
};

window.AjaxVotingSystem.getLeadingCandidate = function() {
    if (!this.currentResults || !this.currentResults.candidates || this.currentResults.candidates.length === 0) {
        return '-';
    }

    const leader = this.currentResults.candidates.reduce(function(best, candidate) {
        return Number(candidate.votes_received) > Number(best.votes_received) ? candidate : best;
    }, this.currentResults.candidates[0]);

    return leader.candidate_name || '-';
};

window.AjaxVotingSystem.refreshDashboard = function() {
    this.loadResults();
    if (!this.pollingTimer) {
        this.pollingTimer = window.setInterval(function() {
            window.AjaxVotingSystem.loadResults();
        }, 10000);
    }
};

document.addEventListener('DOMContentLoaded', function() {
    window.AjaxVotingSystem.refreshDashboard();
});
