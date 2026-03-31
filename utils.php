<?php
/**
 * WebTools Hub - Utility Functions
 * Common functions used across all tools
 */

/**
 * Make API request to Gemini
 */
function callGeminiAPI($prompt, $model = GEMINI_MODEL_DEFAULT, $config = []) {
    $apiKey = GEMINI_API_KEY;
    $url = GEMINI_API_BASE_URL . '/' . $model . ':generateContent?key=' . $apiKey;

    $defaultConfig = [
        "temperature" => TEMPERATURE,
        "maxOutputTokens" => MAX_OUTPUT_TOKENS
    ];

    $generationConfig = array_merge($defaultConfig, $config);

    $data = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ],
        "generationConfig" => $generationConfig
    ];

    // Add small delay to respect rate limits
    usleep(100000); // 0.1 second delay

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($httpCode === 200) {
        $responseData = json_decode($response, true);
        return [
            'success' => true,
            'text' => $responseData['candidates'][0]['content']['parts'][0]['text'] ?? 'No response',
            'data' => $responseData
        ];
    } else if ($httpCode === 429) {
        return [
            'success' => false,
            'error' => 'API Rate Limit Exceeded. Please wait a moment and try again.',
            'details' => 'Too many requests to the API'
        ];
    } else if ($httpCode === 401 || $httpCode === 403) {
        return [
            'success' => false,
            'error' => 'API Authentication Error. Invalid or expired API key.',
            'details' => 'Please check your API key configuration'
        ];
    } else if ($httpCode === 0) {
        return [
            'success' => false,
            'error' => 'Connection Error: ' . $curlError,
            'details' => 'Could not connect to API'
        ];
    } else {
        return [
            'success' => false,
            'error' => 'API Error (HTTP ' . $httpCode . ')',
            'details' => $response
        ];
    }
}

/**
 * Log activity
 */
function logActivity($tool, $action, $details = []) {
    if (!LOG_REQUESTS) return;

    $logEntry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'tool' => $tool,
        'action' => $action,
        'details' => $details,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ];

    $logFile = 'logs/activity.log';
    if (!is_dir('logs')) {
        mkdir('logs', 0755, true);
    }

    file_put_contents($logFile, json_encode($logEntry) . PHP_EOL, FILE_APPEND);
}

/**
 * Validate input
 */
function validateInput($input, $minLength = 1, $maxLength = 5000) {
    $input = trim($input);
    
    if (strlen($input) < $minLength) {
        return ['valid' => false, 'error' => 'Input is too short'];
    }
    
    if (strlen($input) > $maxLength) {
        return ['valid' => false, 'error' => 'Input is too long'];
    }
    
    return ['valid' => true];
}

/**
 * Format API response
 */
function formatResponse($success, $data, $message = null) {
    $response = [
        'success' => $success,
        'timestamp' => time()
    ];

    if ($success) {
        $response['data'] = $data;
    } else {
        $response['error'] = $message ?? 'An error occurred';
    }

    return $response;
}

?>
