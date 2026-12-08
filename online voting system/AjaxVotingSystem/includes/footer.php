    <footer class="site-footer">
        <div class="container footer-content">
            <div>
                <h3>University Online Voting System</h3>
                <p>Academic practical project for a student election.</p>
            </div>
            <p>© 2026 University Elections. All rights reserved.</p>
        </div>
    </footer>

    <?php if ($includeVotingScripts ?? true): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/app.js"></script>
    <script src="assets/js/voting.js"></script>
    <script src="assets/js/results.js"></script>
    <?php endif; ?>
</body>
</html>
