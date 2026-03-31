<?php
/**
 * Email Composer Tool Handler
 * To activate: Update config.php to set status as 'active'
 * Then update process.php to route to this handler
 */

function handleEmailComposer($input, $toolConfig) {
    // Get email type from request
    $emailType = $_POST['email_type'] ?? 'professional';
    
    // Validate input
    $validation = validateInput($input, 5, 1000);
    if (!$validation['valid']) {
        echo json_encode(['error' => $validation['error']]);
        return;
    }

    // Create email composition prompt
    $systemPrompt = "You are a professional email writer. Create a well-structured, $emailType email based on the following requirements. Include subject line, greeting, body, and closing.";
    $fullPrompt = $systemPrompt . "\n\nEmail requirements:\n" . $input;

    // Call API with settings for email composition
    $result = callGeminiAPI($fullPrompt, $toolConfig['model'], [
        "temperature" => 0.6,
        "maxOutputTokens" => 800
    ]);

    if ($result['success']) {
        logActivity('email-composer', 'compose', [
            'email_type' => $emailType
        ]);
        echo json_encode(['reply' => $result['text']]);
    } else {
        echo json_encode(['error' => $result['error']]);
    }
}

?>
