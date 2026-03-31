<?php
/**
 * Tool Template - Use this as a template for creating new tools
 * Copy this file to tools/your-tool/handler.php and modify accordingly
 */

// This file is loaded by process.php and receives:
// $userInput - the user's input
// $toolConfig - configuration from config.php
// $TOOLS - array of all tools

/**
 * Example: Text Summarization Tool Handler
 * Uncomment and modify for your tool
 */

/*
function handleTextSummarizer($input, $toolConfig) {
    // Validate input
    $validation = validateInput($input, 50, 5000);
    if (!$validation['valid']) {
        echo json_encode(['error' => $validation['error']]);
        return;
    }

    // Create a prompt for the task
    $systemPrompt = "You are an expert text summarizer. Provide a concise summary highlighting key points.";
    $fullPrompt = $systemPrompt . "\n\nText to summarize:\n" . $input;

    // Call API
    $result = callGeminiAPI($fullPrompt, $toolConfig['model'], [
        "temperature" => 0.3  // Lower temperature for more consistent summaries
    ]);

    if ($result['success']) {
        logActivity('summarizer', 'summarize', ['input_length' => strlen($input)]);
        echo json_encode(['reply' => $result['text'], 'tool' => 'summarizer']);
    } else {
        echo json_encode(['error' => $result['error']]);
    }
}
*/

/**
 * Example: Code Analyzer Tool Handler
 */

/*
function handleCodeAnalyzer($input, $toolConfig) {
    $validation = validateInput($input, 10, 10000);
    if (!$validation['valid']) {
        echo json_encode(['error' => $validation['error']]);
        return;
    }

    $systemPrompt = "You are an expert code reviewer and analyzer. Analyze the provided code and explain what it does, identify potential issues, and suggest improvements.";
    $fullPrompt = $systemPrompt . "\n\nCode to analyze:\n```\n" . $input . "\n```";

    $result = callGeminiAPI($fullPrompt, $toolConfig['model'], [
        "temperature" => 0.5
    ]);

    if ($result['success']) {
        logActivity('code-analyzer', 'analyze', ['language_detected' => 'auto']);
        echo json_encode(['reply' => $result['text'], 'tool' => 'code-analyzer']);
    } else {
        echo json_encode(['error' => $result['error']]);
    }
}
*/

/**
 * Example: Translation Tool Handler
 */

/*
function handleTranslator($input, $toolConfig) {
    $language = $_POST['target-language'] ?? 'Spanish';
    
    $validation = validateInput($input, 1, 5000);
    if (!$validation['valid']) {
        echo json_encode(['error' => $validation['error']]);
        return;
    }

    $systemPrompt = "You are a professional translator. Translate the following text to $language. Maintain tone and style.";
    $fullPrompt = $systemPrompt . "\n\nText to translate:\n" . $input;

    $result = callGeminiAPI($fullPrompt, $toolConfig['model'], [
        "temperature" => 0.3
    ]);

    if ($result['success']) {
        logActivity('translator', 'translate', ['target_language' => $language]);
        echo json_encode(['reply' => $result['text'], 'tool' => 'translator']);
    } else {
        echo json_encode(['error' => $result['error']]);
    }
}
*/

?>
