<?php
require_once 'utils.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST['prompt'] ?? '';
    
    if (empty($input)) {
        echo json_encode(['error' => 'Please enter a skill or topic you want to learn']);
        exit;
    }

    $prompt = "You are a learning advisor. Create a personalized learning plan for: " . $input . "\n\nInclude: learning path, resources, milestones, time estimate, and tips for success.";
    
    $response = callGeminiAPI($prompt, 0.5);
    
    if (isset($response['error'])) {
        echo json_encode($response);
    } else {
        echo json_encode(['reply' => $response]);
    }
} else {
    echo json_encode(['error' => 'Invalid request method']);
}
?>
