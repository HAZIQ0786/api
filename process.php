<?php
/**
 * WebTools Hub - API Request Handler
 * Routes requests to appropriate tools and API endpoints
 */

// Load configuration
require_once 'config.php';
require_once 'utils.php';

// Set response header
header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userInput = $_POST['prompt'] ?? '';
    $tool = $_POST['tool'] ?? 'text-generator';
   
    if (empty(trim($userInput))) {
        echo json_encode(['error' => $ERROR_MESSAGES['empty_prompt']]);
        exit;
    }

    // Validate tool exists
    if (!isset($TOOLS[$tool])) {
        echo json_encode(['error' => $ERROR_MESSAGES['unknown_tool']]);
        exit;
    }

    // Check if tool is active
    if ($TOOLS[$tool]['status'] !== 'active') {
        echo json_encode(['error' => $ERROR_MESSAGES['tool_not_active']]);
        exit;
    }

    // Route to appropriate handler
    switch ($tool) {
        case 'text-generator':
            handleTextGenerator($userInput, $TOOLS[$tool]);
            break;
        case 'summarizer':
            require_once 'tools/summarizer.php';
            handleSummarizer($userInput, $TOOLS[$tool]);
            break;
        case 'code-analyzer':
            require_once 'tools/code-analyzer.php';
            handleCodeAnalyzer($userInput, $TOOLS[$tool]);
            break;
        case 'translator':
            require_once 'tools/translator.php';
            handleTranslator($userInput, $TOOLS[$tool]);
            break;
        case 'email-composer':
            require_once 'tools/email-composer.php';
            handleEmailComposer($userInput, $TOOLS[$tool]);
            break;
        case 'idea-generator':
            require_once 'tools/idea-generator.php';
            handleIdeaGenerator($userInput, $TOOLS[$tool]);
            break;
        case 'design-inspiration':
            require_once 'tools/design-inspiration.php';
            break;
        case 'icon-finder':
            require_once 'tools/icon-finder.php';
            break;
        case 'learning-planner':
            require_once 'tools/learning-planner.php';
            break;
        case 'content-ideas':
            require_once 'tools/content-ideas.php';
            break;
        default:
            echo json_encode(['error' => $ERROR_MESSAGES['unknown_tool']]);
            break;
    }
} else {
    echo json_encode(['error' => $ERROR_MESSAGES['invalid_request']]);
}

/**
 * Handle Text Generation
 */
function handleTextGenerator($prompt, $toolConfig) {
    global $TOOLS;
    
    $apiKey = GEMINI_API_KEY;
    $model = $toolConfig['model'];
    $url = GEMINI_API_BASE_URL . '/' . $model . ':generateContent?key=' . $apiKey;

    // Format request for Gemini API
    $data = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ],
        "generationConfig" => [
            "temperature" => TEMPERATURE,
            "maxOutputTokens" => MAX_OUTPUT_TOKENS
        ]
    ];

    // Initialize cURL
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    // Execute request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // Handle response
    if ($httpCode === 200) {
        $responseData = json_decode($response, true);
        $generatedText = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? 'No response generated.';
        echo json_encode(['reply' => $generatedText, 'tool' => 'text-generator']);
    } else if ($httpCode === 429) {
        echo json_encode(['error' => 'API Rate Limit Exceeded. Please wait a moment and try again.']);
    } else if ($httpCode === 401 || $httpCode === 403) {
        echo json_encode(['error' => 'API Authentication Error. Invalid or expired API key.']);
    } else {
        echo json_encode(['error' => 'API Error (HTTP ' . $httpCode . '): ' . htmlspecialchars($response)]);
    }
}

?>


