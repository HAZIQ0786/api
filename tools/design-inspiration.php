<?php
require_once 'utils.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST['prompt'] ?? '';
    
    if (empty($input)) {
        echo json_encode(['error' => 'Please enter a design topic or theme']);
        exit;
    }

    $prompt = "You are a creative design consultant. Generate 5 design inspiration ideas and tips for: " . $input . "\n\nBe practical and specific with design suggestions, color palettes, and typography recommendations.";
    
    $response = callGeminiAPI($prompt, 0.7);
    
    if (isset($response['error'])) {
        echo json_encode($response);
    } else {
        echo json_encode(['reply' => $response]);
    }
} else {
    echo json_encode(['error' => 'Invalid request method']);
}
?>
