# 🚀 WebTools Hub - AI-Powered Tools Suite

A professional, scalable web application featuring AI-powered tools built with Google's Gemini API. The project is designed to be easily extensible for adding new tools.

---

## 📋 Project Structure

```
api/
├── Main.html          # Main frontend dashboard (light theme, beautiful UI)
├── process.php        # API request handler and router
├── config.php         # Centralized configuration
├── utils.php          # Utility functions
├── tools/             # [FUTURE] Directory for tool-specific handlers
│   ├── text-generator/
│   ├── summarizer/
│   └── translator/
├── logs/              # [FUTURE] Activity logs
└── README.md          # This file
```

---

## ✨ Features

### Current Tools
- **Text Generator** ✍️ - Generate high-quality text, answers, and creative content

### Upcoming Tools (Placeholder Structure Ready)
- **Text Summarizer** 📝 - Summarize long articles and documents
- **Image Generator** 🖼️ - Generate images from text descriptions
- **Code Analyzer** 💻 - Analyze and explain code
- **Translation Tool** 🌐 - Translate content into multiple languages
- **Idea Generator** 💡 - Generate creative ideas and prompts

---

## 🎨 Design & Theme

- **Light Theme**: White/light backgrounds with dark text
- **Color Scheme**: Blue accents (#0066cc), professional gradients
- **Responsive**: Fully responsive design with sidebar navigation
- **Modern UI**: Smooth animations, intuitive layout, excellent accessibility

---

## 🔧 Setup & Installation

### Prerequisites
- PHP 7.4+
- cURL extension enabled
- Web server (Apache, Nginx, etc.)

### Installation Steps

1. **Place files in your web directory** (e.g., `/xampp/htdocs/api/`)

2. **Verify API Key** in `config.php`:
   ```php
   define('GEMINI_API_KEY', 'AIzaSyD4KfaS4QxH_-HetcpakmpWy0CNbNg1ryU');
   ```

3. **Access the application**:
   ```
   http://localhost/api/Main.html
   ```

4. **Test the Text Generator**:
   - Enter a prompt
   - Click "Generate"
   - Receive AI-generated response

---

## 📝 How to Add a New Tool

### Step 1: Update Configuration (`config.php`)

Add your tool to the `$TOOLS` array:

```php
'your-tool' => [
    'name' => 'Your Tool Name',
    'icon' => '🎯',
    'description' => 'Tool description',
    'status' => 'active',  // or 'coming-soon'
    'model' => GEMINI_MODEL_DEFAULT
]
```

### Step 2: Add Frontend UI (`Main.html`)

Add a navigation item in the sidebar:
```html
<div class="tool-item" onclick="switchTool('your-tool')">
    <span class="tool-icon">🎯</span>
    <span>Your Tool Name</span>
</div>
```

Add a tool section in the content area:
```html
<div id="your-tool" class="tool-section">
    <div class="card">
        <div class="card-title">🎯 Your Tool Title</div>
        <!-- Your tool UI here -->
    </div>
</div>
```

### Step 3: Add Backend Handler (`process.php`)

Add a handler function:
```php
function handleYourTool($input, $toolConfig) {
    $result = callGeminiAPI($input, $toolConfig['model']);
    
    if ($result['success']) {
        echo json_encode(['reply' => $result['text']]);
    } else {
        echo json_encode(['error' => $result['error']]);
    }
}
```

Add routing in `process.php`:
```php
case 'your-tool':
    handleYourTool($userInput, $TOOLS[$tool]);
    break;
```

### Step 4: Update Form Submission

Modify the JavaScript in `Main.html` to send the tool parameter:
```javascript
formData.append('tool', 'your-tool');
```

---

## 🔐 API Configuration

### Gemini Models Available
- `gemini-2.5-flash` - Fast, ideal for simple tasks
- `gemini-2.5-flash-lite` - Ultra-fast, lightweight
- `gemini-3.1-pro-preview` - Advanced, for complex tasks

### Configuration Options (in `config.php`)

```php
TEMPERATURE              // 0-1, controls creativity (default: 0.7)
MAX_OUTPUT_TOKENS        // Maximum response length (default: 2048)
ENABLE_CACHING          // Cache API responses
ENABLE_RATE_LIMITING    // Prevent abuse
LOG_REQUESTS            // Log activity
```

---

## 📚 Utility Functions (utils.php)

### callGeminiAPI()
```php
$result = callGeminiAPI($prompt, $model, $config);
if ($result['success']) {
    echo $result['text'];
}
```

### validateInput()
```php
$validation = validateInput($input, $minLength, $maxLength);
if (!$validation['valid']) {
    echo $validation['error'];
}
```

### logActivity()
```php
logActivity('tool-name', 'action', ['detail' => 'value']);
```

---

## 🚀 Deployment

### For Production:
1. Update API key with environment variables
2. Enable HTTPS
3. Implement rate limiting
4. Enable request logging
5. Add authentication if needed
6. Optimize caching

### Environment Variables
```php
// Instead of hardcoding, use:
define('GEMINI_API_KEY', getenv('GEMINI_API_KEY'));
```

---

## 🐛 Troubleshooting

### "API Error" Response
- ✅ Check API key in `config.php`
- ✅ Verify cURL is enabled
- ✅ Check internet connection
- ✅ Verify API key has necessary permissions

### Blank Response
- ✅ Check browser console for JavaScript errors
- ✅ Verify `process.php` is accessible
- ✅ Check server error logs

### Sidebar Not Working
- ✅ Ensure JavaScript is enabled
- ✅ Check browser console for errors
- ✅ Clear browser cache

---

## 📊 Example Use Cases

1. **Content Writing**: Generate blog posts, social media content
2. **Code Generation**: Write code snippets and functions
3. **Email Drafting**: Create professional emails
4. **Brainstorming**: Generate ideas and solutions
5. **Q&A**: Provide answers to questions
6. **Learning**: Explain concepts and topics

---

## 🔗 Resources

- [Google Gemini API Docs](https://ai.google.dev/docs)
- [PHP cURL Documentation](https://www.php.net/manual/en/book.curl.php)

---

## 📄 License

Project created for educational and commercial use. Modify and distribute as needed.

---

## 🎯 Future Enhancements

- [ ] Database integration for history
- [ ] User authentication
- [ ] Advanced analytics dashboard
- [ ] Tool marketplace
- [ ] Multi-language support
- [ ] Dark mode toggle
- [ ] API rate limiting
- [ ] Batch processing
- [ ] Export results (PDF, DOCX)
- [ ] Team collaboration

---

**Built with ❤️ using Google Gemini API**

*Last Updated: March 27, 2026*
