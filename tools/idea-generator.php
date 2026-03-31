<?php
/**
 * Idea Generator Tool Handler
 * To activate: Update config.php to set status as 'active'
 * Then update process.php to route to this handler
 */

function handleIdeaGenerator($input, $toolConfig) {
    // Get number of ideas from request
    $ideaCount = min(intval($_POST['idea_count'] ?? 5), 20);
    
    // Validate input
    $validation = validateInput($input, 5, 1000);
    if (!$validation['valid']) {
        echo json_encode(['error' => $validation['error']]);
        return;
    }

    // Create idea generation prompt
    $systemPrompt = "You are a creative idea generator. Generate $ideaCount innovative, unique, and practical ideas based on the following prompt. Present each idea clearly with a brief explanation of how it works and why it's beneficial.";
    $fullPrompt = $systemPrompt . "\n\nTopic:\n" . $input;

    // Call API with settings for idea generation
    $result = callGeminiAPI($fullPrompt, $toolConfig['model'], [
        "temperature" => 0.9,  // High temperature for creativity
        "maxOutputTokens" => 1200
    ]);

    if ($result['success']) {
        logActivity('idea-generator', 'generate', [
            'idea_count' => $ideaCount
        ]);
        echo json_encode(['reply' => $result['text']]);
    } else {
        echo json_encode(['error' => $result['error']]);
    }
}

?>
