<?php

require __DIR__ . '/config/database.php';

// Return every endpoint response as JSON for the AJAX client.
header('Content-Type: application/json; charset=utf-8');

// Send a consistent JSON response and stop processing the request.
function sendJsonResponse(int $statusCode, bool $success, string $message): void
{
    http_response_code($statusCode);
    echo json_encode([
        'success' => $success,
        'message' => $message,
    ]);
    exit;
}

// Votes must be submitted with POST; reject other request methods.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(405, false, 'Only POST requests are allowed.');
}

// Read and validate the voter ID and selected candidate ID on the server.
$studentId = trim((string)($_POST['student_id'] ?? ''));
$candidateId = filter_input(INPUT_POST, 'candidate_id', FILTER_VALIDATE_INT);

if ($studentId === '' || !preg_match('/^[A-Za-z0-9]{6,20}$/', $studentId) || $candidateId === false || $candidateId < 1) {
    sendJsonResponse(400, false, 'Please provide a valid student ID and select a candidate.');
}

try {
    // Connect to the database and verify that the selected candidate exists.
    $pdo = getDatabaseConnection();

    $candidateStatement = $pdo->prepare('SELECT candidate_id FROM candidates WHERE candidate_id = :candidate_id LIMIT 1');
    $candidateStatement->execute(['candidate_id' => $candidateId]);
    if ($candidateStatement->fetchColumn() === false) {
        sendJsonResponse(404, false, 'The selected candidate does not exist.');
    }

    // Store the vote; the database unique constraint prevents repeat votes by student ID.
    $insertStatement = $pdo->prepare(
        'INSERT INTO votes (student_id, candidate_id) VALUES (:student_id, :candidate_id)'
    );

    $insertStatement->execute([
        'student_id' => $studentId,
        'candidate_id' => $candidateId,
    ]);

    sendJsonResponse(200, true, 'Your vote has been submitted successfully.');
} catch (PDOException $exception) {
    // Report duplicate submissions separately from other database errors.
    $message = $exception->getCode() === '23000'
        ? 'This student ID has already voted.'
        : 'Unable to submit vote right now. Please try again later.';

    if (str_contains($exception->getMessage(), 'Duplicate entry')) {
        error_log('Duplicate vote attempt blocked for student ID: ' . $studentId);
        sendJsonResponse(409, false, 'This student ID has already voted.');
    }

    error_log('Vote submission failed: ' . $exception->getMessage());
    sendJsonResponse(500, false, 'Unable to submit vote right now. Please try again later.');
} catch (Throwable $exception) {
    // Log unexpected failures without exposing internal details to the client.
    error_log('Unexpected vote error: ' . $exception->getMessage());
    sendJsonResponse(500, false, 'Unable to submit vote right now. Please try again later.');
}
