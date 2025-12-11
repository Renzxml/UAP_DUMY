<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $message = strtolower(trim($input['message'] ?? ''));

    // Load chatbot responses from JSON
    $dataFile = __DIR__ . '/chatbot_data.json';
    if (!file_exists($dataFile)) {
        echo json_encode(['reply' => 'Chatbot data file not found.']);
        exit;
    }

    $jsonData = json_decode(file_get_contents($dataFile), true);
    if (!$jsonData) {
        echo json_encode(['reply' => 'Chatbot data file is invalid.']);
        exit;
    }

    // Find response
    $reply = $jsonData[$message] ?? "I'm not sure I understand. Try asking something else.";

    echo json_encode(['reply' => $reply]);
    exit;
}

echo json_encode(['reply' => 'Invalid request.']);
