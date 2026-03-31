<?php
require_once 'utils.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST['prompt'] ?? '';
    
    if (empty($input)) {
        echo json_encode(['error' => 'Please enter your content niche or topic']);
        exit;
    }

    $prompt = "You are a content strategist. Generate 10 engaging content ideas for: " . $input . "\n\nProvide content types, hooks, and key points for each idea. Focus on audience engagement and value.";
    
    $response = callGeminiAPI($prompt, 0.8);
    
    if (isset($response['error'])) {
        echo json_encode($response);
    } else {
        echo json_encode(['reply' => $response]);
    }
} else {
    echo json_encode(['error' => 'Invalid request method']);
}
?>
