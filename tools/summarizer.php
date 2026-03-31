<?php
/**
 * Text Summarizer Tool Handler
 * To activate: Update config.php to set status as 'active'
 * Then update process.php to route to this handler
 */

function handleSummarizer($input, $toolConfig) {
    // Validate input
    $validation = validateInput($input, 50, 10000);
    if (!$validation['valid']) {
        echo json_encode(['error' => $validation['error']]);
        return;
    }

    // Create summarization prompt
    $systemPrompt = "You are an expert summarizer. Create a concise summary that captures the key points and main ideas. Keep the summary to 2-3 paragraphs.";
    $fullPrompt = $systemPrompt . "\n\nText to summarize:\n" . $input;

    // Call API with optimized settings for summarization
    $result = callGeminiAPI($fullPrompt, $toolConfig['model'], [
        "temperature" => 0.3,  // Lower temperature for consistency
        "maxOutputTokens" => 500
    ]);

    if ($result['success']) {
        logActivity('summarizer', 'summarize', [
            'input_length' => strlen($input),
            'output_length' => strlen($result['text'])
        ]);
        echo json_encode(['reply' => $result['text']]);
    } else {
        echo json_encode(['error' => $result['error']]);
    }
}

?>
