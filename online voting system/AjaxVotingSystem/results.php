<?php

require __DIR__ . '/config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Only GET requests are allowed.']);
    exit;
}

try {
    $pdo = getDatabaseConnection();
    $query = '
        SELECT
            c.candidate_id,
            c.full_name,
            c.department,
            COUNT(v.vote_id) AS votes_received
        FROM candidates c
        LEFT JOIN votes v ON v.candidate_id = c.candidate_id
        GROUP BY c.candidate_id, c.full_name, c.department
        ORDER BY c.candidate_id ASC
    ';

    $statement = $pdo->query($query);
    $rows = $statement->fetchAll();

    $totalVotes = 0;
    foreach ($rows as $row) {
        $totalVotes += (int)$row['votes_received'];
    }

    $candidates = [];
    foreach ($rows as $row) {
        $votesReceived = (int)$row['votes_received'];
        $percentage = $totalVotes > 0 ? ($votesReceived / $totalVotes) * 100 : 0;

        $candidates[] = [
            'candidate_id' => (int)$row['candidate_id'],
            'candidate_name' => $row['full_name'],
            'department' => $row['department'],
            'votes_received' => $votesReceived,
            'percentage' => round($percentage, 2),
        ];
    }

    echo json_encode([
        'success' => true,
        'total_votes' => $totalVotes,
        'candidates' => $candidates,
    ]);
} catch (Throwable $exception) {
    error_log('Results retrieval failed: ' . $exception->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve election results right now.',
    ]);
}
