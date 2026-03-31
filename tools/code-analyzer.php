<?php
/**
 * Code Analyzer Tool Handler
 * To activate: Update config.php to set status as 'active'
 * Then update process.php to route to this handler
 */

function handleCodeAnalyzer($input, $toolConfig) {
    // Validate input
    $validation = validateInput($input, 10, 20000);
    if (!$validation['valid']) {
        echo json_encode(['error' => $validation['error']]);
        return;
    }

    // Create code analysis prompt
    $systemPrompt = "You are an expert code reviewer and analyzer. Analyze the provided code and:\n1. Explain what it does\n2. Identify any potential issues or bugs\n3. Suggest improvements for performance and readability\n4. Provide security recommendations if applicable";
    $fullPrompt = $systemPrompt . "\n\nCode to analyze:\n```\n" . $input . "\n```";

    // Call API with settings for code analysis
    $result = callGeminiAPI($fullPrompt, $toolConfig['model'], [
        "temperature" => 0.5,
        "maxOutputTokens" => 1500
    ]);

    if ($result['success']) {
        logActivity('code-analyzer', 'analyze', [
            'lines_of_code' => count(explode("\n", $input)),
            'output_length' => strlen($result['text'])
        ]);
        echo json_encode(['reply' => $result['text']]);
    } else {
        echo json_encode(['error' => $result['error']]);
    }
}

?>
