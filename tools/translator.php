<?php
/**
 * Translator Tool Handler
 * To activate: Update config.php to set status as 'active'
 * Then update process.php to route to this handler
 */

function handleTranslator($input, $toolConfig) {
    // Get target language from request
    $targetLanguage = $_POST['target_language'] ?? 'Spanish';
    
    // Validate input
    $validation = validateInput($input, 1, 5000);
    if (!$validation['valid']) {
        echo json_encode(['error' => $validation['error']]);
        return;
    }

    // Create translation prompt
    $systemPrompt = "You are a professional translator. Translate the following text to $targetLanguage. Maintain the original tone, style, and meaning. Do not include any explanations.";
    $fullPrompt = $systemPrompt . "\n\nText to translate:\n" . $input;

    // Call API with settings for translation
    $result = callGeminiAPI($fullPrompt, $toolConfig['model'], [
        "temperature" => 0.2,  // Very low for accuracy
        "maxOutputTokens" => 2048
    ]);

    if ($result['success']) {
        logActivity('translator', 'translate', [
            'target_language' => $targetLanguage,
            'input_length' => strlen($input)
        ]);
        echo json_encode(['reply' => $result['text']]);
    } else {
        echo json_encode(['error' => $result['error']]);
    }
}

?>
