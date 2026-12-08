<?php

require __DIR__ . '/config/database.php';

// Tell the browser that this endpoint responds with JSON for the AJAX request.
header('Content-Type: application/json; charset=utf-8');

// Candidate information is read-only, so only allow GET requests.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Only GET requests are allowed.']);
    exit;
}

try {
    // Connect to MySQL and retrieve the details needed to display each candidate.
    $pdo = getDatabaseConnection();
    $query = 'SELECT candidate_id, full_name, photograph, department, manifesto FROM candidates ORDER BY candidate_id ASC';
    $statement = $pdo->query($query);
    $candidates = $statement->fetchAll();

    // Use the built-in placeholder image when a candidate has no photograph.
    foreach ($candidates as &$candidate) {
        $candidate['photograph'] = $candidate['photograph'] ?: 'assets/images/default-candidate.svg';
    }

    // Return the candidate list in the JSON format expected by the webpage.
    echo json_encode(['success' => true, 'data' => $candidates]);
} catch (Throwable $exception) {
    // Log the technical error for the developer and return a safe message to the browser.
    error_log('Candidate retrieval failed: ' . $exception->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to load candidates right now. Please try again later.']);
}
