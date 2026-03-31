<?php
require_once 'utils.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST['prompt'] ?? '';
    
    if (empty($input)) {
        echo json_encode(['error' => 'Please enter what icons you need']);
        exit;
    }

    $prompt = "You are an expert in icon design. Suggest icon names, styles, and descriptions for: " . $input . "\n\nProvide creative icon concepts that would work well in modern UI design.";
    
    $response = callGeminiAPI($prompt, 0.6);
    
    if (isset($response['error'])) {
        echo json_encode($response);
    } else {
        echo json_encode(['reply' => $response]);
    }
} else {
    echo json_encode(['error' => 'Invalid request method']);
}
?>
