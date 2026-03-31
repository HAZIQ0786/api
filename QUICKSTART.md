# WebTools Hub - Quick Start Guide

## 🚀 Get Started in 2 Minutes

### 1. **Access the Application**
Open your browser and go to:
```
http://localhost/api/Main.html
```

### 2. **Test the Text Generator**
- Enter any prompt (e.g., "Write a professional email...")
- Click **Generate**
- View AI-generated response instantly

### 3. **Explore the Interface**
- **Sidebar Navigation**: Switch between tools
- **Upcoming Tools Section**: See what's coming next
- **Professional Dashboard**: Clean, organized layout

---

## 📁 Project Files Overview

| File | Purpose |
|------|---------|
| `Main.html` | Beautiful frontend dashboard |
| `process.php` | Backend API request handler |
| `config.php` | Centralized configuration |
| `utils.php` | Reusable utility functions |
| `index.php` | Entry point (redirects to Main.html) |
| `README.md` | Full documentation |
| `QUICKSTART.md` | This file |

---

## 🎨 Design Features

✅ **Light Theme** - White backgrounds, dark text, blue accents  
✅ **Responsive** - Works on desktop and tablet  
✅ **Modern UI** - Smooth animations, professional layout  
✅ **Dark Scrollbars** - Custom styled scrollbars  
✅ **Loading States** - Visual feedback while generating  

---

## 🔌 How It Works

1. **User enters prompt** in the text area
2. **JavaScript sends request** to `process.php`
3. **process.php routes to handler** based on selected tool
4. **Handler calls Gemini API** with user input
5. **Response displayed** in results section
6. **All formatted beautifully** with light theme

---

## 🛠️ Common Tasks

### Change the Model
Edit `config.php`:
```php
define('GEMINI_MODEL_DEFAULT', 'gemini-3.1-pro-preview');
```

### Adjust API Temperature (Creativity)
```php
define('TEMPERATURE', 0.5);  // 0=deterministic, 1=creative
```

### Change Sidebar Color
In `Main.html`, find `.sidebar` CSS:
```css
background: linear-gradient(135deg, #YOUR_COLOR 0%, #YOUR_COLOR_2 100%);
```

### Modify Theme Colors
In `Main.html`, find the color values:
```css
color: #0066cc;  /* Blue accent */
#f5f7fa;         /* Light background */
#2c3e50;         /* Dark text */
```

---

## 🆘 Troubleshooting

### Issue: "API Error"
✅ Check API key in `config.php`
✅ Verify internet connection
✅ Check if cURL is enabled in PHP

### Issue: Button does nothing
✅ Open Developer Tools (F12)
✅ Check Console for JavaScript errors
✅ Ensure `process.php` is accessible

### Issue: Sidebar doesn't switch tools
✅ Clear browser cache (Ctrl+Shift+Delete)
✅ Check browser console (F12)
✅ Ensure JavaScript is enabled

---

## 📝 Example Prompts to Try

1. **Email**: "Write a professional email requesting a meeting with a client about Q1 results"
2. **Content**: "Create 5 catchy social media posts about a new coffee shop"
3. **Code**: "Explain this JavaScript function" + paste code
4. **Learning**: "Explain React hooks in simple terms"
5. **Ideas**: "Generate 10 creative business ideas related to AI"

---

## 📚 Next Steps

1. ✅ Test the Text Generator
2. 🔄 Try different prompts
3. 📖 Read `README.md` for adding tools
4. 🎨 Customize theme colors to your brand
5. 🚀 Deploy to production

---

## 🚀 Adding Your First Tool (Quick Version)

### Step 1: Update Config
```php
// In config.php, add to $TOOLS array:
'my-tool' => [
    'name' => 'My Tool',
    'icon' => '🎯',
    'description' => 'My tool description',
    'status' => 'active',
    'model' => GEMINI_MODEL_DEFAULT
]
```

### Step 2: Add UI
```html
<!-- In Main.html sidebar, add: -->
<div class="tool-item" onclick="switchTool('my-tool')">
    <span class="tool-icon">🎯</span>
    <span>My Tool</span>
</div>

<!-- Add tool section in content: -->
<div id="my-tool" class="tool-section">
    <div class="card">
        <div class="card-title">🎯 My Tool</div>
        <!-- Your UI here -->
    </div>
</div>
```

### Step 3: Add Handler
```php
// In process.php, add function:
function handleMyTool($input, $toolConfig) {
    $result = callGeminiAPI($input, $toolConfig['model']);
    if ($result['success']) {
        echo json_encode(['reply' => $result['text']]);
    }
}

// Add case in switch:
case 'my-tool':
    handleMyTool($userInput, $TOOLS[$tool]);
    break;
```

---

## 💡 Pro Tips

💡 Save prompts you like in a text file for reuse  
💡 Adjust temperature in config based on use case  
💡 Check browser console (F12) for debugging  
💡 Use the TEMPLATE.php for new tool handlers  
💡 Test API responses before deploying  

---

## 🔗 Useful Links

- [Gemini API Documentation](https://ai.google.dev/docs)
- [PHP Manual](https://www.php.net/manual/)
- [CSS Reference](https://developer.mozilla.org/en-US/docs/Web/CSS)

---

**Happy Building! 🚀**

For detailed docs, see `README.md`
