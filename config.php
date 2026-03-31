<?php
/**
 * WebTools Hub - Configuration File
 * Centralized configuration for all tools and API keys
 */

// API KEYS
define('GEMINI_API_KEY', 'AIzaSyD4KfaS4QxH_-HetcpakmpWy0CNbNg1ryU');

// GEMINI API ENDPOINTS
define('GEMINI_API_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta/models');
define('GEMINI_MODEL_DEFAULT', 'gemini-2.5-flash-lite'); // Lightweight model with better rate limits
define('GEMINI_MODEL_ADVANCED', 'gemini-2.5-flash'); // Standard model

// TOOL CONFIGURATION - ORGANIZED BY CATEGORY
$TOOLS_BY_CATEGORY = [
    'ai-tools' => [
        'category_name' => 'AI Tools',
        'category_icon' => '⚡',
        'description' => 'Advanced AI-powered text and code tools',
        'tools' => [
            'text-generator' => [
                'name' => 'Text Generator',
                'icon' => '✍️',
                'description' => 'Generate high-quality text and content',
                'status' => 'active',
                'model' => GEMINI_MODEL_DEFAULT
            ],
            'code-analyzer' => [
                'name' => 'Code Analyzer',
                'icon' => '💻',
                'description' => 'Analyze, debug, and explain code',
                'status' => 'active',
                'model' => GEMINI_MODEL_ADVANCED
            ],
            'summarizer' => [
                'name' => 'Content Summarizer',
                'icon' => '📝',
                'description' => 'Summarize long content quickly',
                'status' => 'active',
                'model' => GEMINI_MODEL_DEFAULT
            ],
            'translator' => [
                'name' => 'Translator',
                'icon' => '🌐',
                'description' => 'Translate to 50+ languages',
                'status' => 'active',
                'model' => GEMINI_MODEL_ADVANCED
            ],
            'email-composer' => [
                'name' => 'Email Composer',
                'icon' => '📧',
                'description' => 'Write professional emails',
                'status' => 'active',
                'model' => GEMINI_MODEL_DEFAULT
            ],
            'idea-generator' => [
                'name' => 'Idea Generator',
                'icon' => '💡',
                'description' => 'Generate creative ideas',
                'status' => 'active',
                'model' => GEMINI_MODEL_DEFAULT
            ]
        ]
    ],
    'inspiration' => [
        'category_name' => 'Inspiration',
        'category_icon' => '💡',
        'description' => 'Get inspired with creative ideas and suggestions',
        'tools' => [
            'design-inspiration' => [
                'name' => 'Design Inspiration',
                'icon' => '🎨',
                'description' => 'Get design ideas and tips',
                'status' => 'active',
                'model' => GEMINI_MODEL_DEFAULT
            ],
            'content-ideas' => [
                'name' => 'Content Ideas',
                'icon' => '📝',
                'description' => 'Generate engaging content topics',
                'status' => 'active',
                'model' => GEMINI_MODEL_DEFAULT
            ]
        ]
    ],
    'icons' => [
        'category_name' => 'Icons',
        'category_icon' => '⭐',
        'description' => 'Find and create icons for your projects',
        'tools' => [
            'icon-finder' => [
                'name' => 'Icon Finder',
                'icon' => '⭐',
                'description' => 'Suggest and describe icons',
                'status' => 'active',
                'model' => GEMINI_MODEL_DEFAULT
            ]
        ]
    ],
    'illustrations' => [
        'category_name' => 'Illustrations',
        'category_icon' => '🎨',
        'description' => 'Create and find illustration ideas',
        'tools' => [
            'image-generator' => [
                'name' => 'Image Generator',
                'icon' => '🖼️',
                'description' => 'Generate images from text',
                'status' => 'coming-soon',
                'model' => null
            ]
        ]
    ],
    'mock-ui-kits' => [
        'category_name' => 'Mock UI Kits',
        'category_icon' => '📐',
        'description' => 'Design templates and UI kits',
        'tools' => [
            'ui-template-generator' => [
                'name' => 'UI Template Generator',
                'icon' => '📐',
                'description' => 'Generate UI design templates',
                'status' => 'coming-soon',
                'model' => GEMINI_MODEL_DEFAULT
            ]
        ]
    ],
    'stock-photos' => [
        'category_name' => 'Stock Photos',
        'category_icon' => '📷',
        'description' => 'Find and organize stock photos',
        'tools' => [
            'photo-finder' => [
                'name' => 'Photo Finder',
                'icon' => '📷',
                'description' => 'Get photo suggestions and descriptions',
                'status' => 'coming-soon',
                'model' => GEMINI_MODEL_DEFAULT
            ]
        ]
    ],
    'learning' => [
        'category_name' => 'Learning',
        'category_icon' => '📚',
        'description' => 'Educational tools and learning resources',
        'tools' => [
            'learning-planner' => [
                'name' => 'Learning Planner',
                'icon' => '📚',
                'description' => 'Create personalized learning plans',
                'status' => 'active',
                'model' => GEMINI_MODEL_DEFAULT
            ],
            'learning-assistant' => [
                'name' => 'Learning Assistant',
                'icon' => '🎓',
                'description' => 'Personalized tutoring and guidance',
                'status' => 'coming-soon',
                'model' => GEMINI_MODEL_DEFAULT
            ]
        ]
    ],
    'community' => [
        'category_name' => 'Community',
        'category_icon' => '👥',
        'description' => 'Community features and collaboration tools',
        'tools' => [
            'feedback-generator' => [
                'name' => 'Feedback Generator',
                'icon' => '💭',
                'description' => 'Generate constructive feedback',
                'status' => 'coming-soon',
                'model' => GEMINI_MODEL_DEFAULT
            ]
        ]
    ],
    'blogs-mags' => [
        'category_name' => 'Blogs & Mags',
        'category_icon' => '📰',
        'description' => 'Blog and magazine content tools',
        'tools' => [
            'blog-writer' => [
                'name' => 'Blog Writer',
                'icon' => '📄',
                'description' => 'Write engaging blog posts',
                'status' => 'coming-soon',
                'model' => GEMINI_MODEL_DEFAULT
            ]
        ]
    ]
];

// Flatten tools for backward compatibility
$TOOLS = [];
foreach ($TOOLS_BY_CATEGORY as $category => $category_data) {
    if (isset($category_data['tools'])) {
        foreach ($category_data['tools'] as $tool_id => $tool_data) {
            $TOOLS[$tool_id] = $tool_data;
        }
    }
}

// FEATURE FLAGS
define('ENABLE_CACHING', false);
define('ENABLE_RATE_LIMITING', false);
define('LOG_REQUESTS', true);

// RESPONSE CONFIGURATION
define('MAX_OUTPUT_TOKENS', 2048);
define('TEMPERATURE', 0.7); // 0-1, lower = more deterministic

// ERROR MESSAGES
$ERROR_MESSAGES = [
    'invalid_request' => 'Invalid request method.',
    'empty_prompt' => 'Prompt cannot be empty.',
    'api_error' => 'API Error: Unable to process your request.',
    'unknown_tool' => 'Unknown tool requested.',
    'tool_not_active' => 'This tool is not yet available.'
];

// HEADERS FOR API REQUESTS
$API_HEADERS = [
    'Content-Type: application/json'
];

?>
