# Complete Localization System Guide

## 📋 Table of Contents
1. [System Overview](#system-overview)
2. [Supported Languages](#supported-languages)
3. [File Structure](#file-structure)
4. [Implementation Details](#implementation-details)
5. [Email System](#email-system)
6. [Testing Guide](#testing-guide)
7. [API Usage](#api-usage)
8. [Maintenance](#maintenance)

---

## 🌍 System Overview

The application supports full bilingual localization (Arabic & English) across all components:
- ✅ Backend API responses
- ✅ Email templates (HTML with RTL support for Arabic)
- ✅ SMS messages
- ✅ Validation messages
- ✅ Frontend UI strings

### How It Works
```
HTTP Request with Accept-Language Header
    ↓
SetLanguage Middleware (Auto-detection)
    ↓
app()->setLocale()
    ↓
All responses use selected language
```

---

## 🗣️ Supported Languages

| Language | Code | Direction | Status |
|----------|------|-----------|---------|
| English  | en   | LTR       | ✅ Complete |
| Arabic   | ar   | RTL       | ✅ Complete |

---

## 📁 File Structure

### Translation Files
```
lang/
├── ar/                      # Arabic translations
│   ├── validation.php       # 110+ validation messages
│   ├── messages.php         # 80+ general messages
│   ├── emails.php           # 50+ email strings
│   └── frontend.php         # 100+ UI strings
│
└── en/                      # English translations
    ├── validation.php       # 110+ validation messages
    ├── messages.php         # 80+ general messages
    ├── emails.php           # 50+ email strings
    └── frontend.php         # 100+ UI strings
```

### Email Templates
```
resources/views/emails/
├── otp/
│   ├── ar.blade.php        # Arabic OTP (RTL, direct text)
│   └── en.blade.php        # English OTP (LTR, direct text)
├── welcome/
│   ├── ar.blade.php        # Arabic welcome
│   └── en.blade.php        # English welcome
└── staff/
    ├── create-ar.blade.php  # Staff invitation Arabic
    ├── create-en.blade.php  # Staff invitation English
    └── ...
```

---

## 🔧 Implementation Details

### 1. Middleware Configuration
**File:** `bootstrap/app.php` (Line 62)
```php
$middleware->prepend([
    \App\Core\Middleware\SetLanguage::class,
    // ...
]);
```

### 2. Updated Core Classes
- `app/Core/Helpers/Result.php` - Translated responses
- `app/Core/Requests/FormRequest.php` - Validation messages
- `app/Core/Support/Mailable.php` - Email language support
- `app/Core/Jobs/SendOtp.php` - Language passing to emails

### 3. Language Detection Flow
```php
// SetLanguage Middleware
if ($request->hasHeader('Accept-Language')) {
    app()->setLocale($request->header('Accept-Language'));
}

// In Repository/Controller
$locale = app()->getLocale(); // Get current language

// Pass to Jobs/Mailables
dispatch(new SendOtp($email, $otp, $locale));
```

---

## 📧 Email System

### Email Templates
All email templates have **direct text** without translation functions for better performance:

**Arabic Example (RTL):**
```html
<h1>رمز التحقق</h1>
<p>مرحباً {{ $name }}،</p>
<p>رمز التحقق الخاص بك هو: {{ $otp }}</p>
```

**English Example (LTR):**
```html
<h1>One-Time Password</h1>
<p>Hello {{ $name }},</p>
<p>Your OTP code is: {{ $otp }}</p>
```

### Mailable Classes
All Mailable classes support language:
```php
public function __construct(
    public string $data,
    public ?string $locale = null
) {
    $this->locale = $locale ?? app()->getLocale();
}
```

### Supported Email Types
1. **OTP Emails** - Verification codes
2. **Welcome Emails** - New user registration
3. **Staff Emails** - Invitations, role changes, removal
4. **Password Reset** - Reset instructions

---

## 🧪 Testing Guide

### 1. Test Arabic Response
```bash
curl -X POST http://api.example.com/auth/login \
  -H "Accept-Language: ar" \
  -H "Content-Type: application/json" \
  -d '{"email": "test@example.com", "password": "wrong"}'

# Expected Response:
{
  "status": {
    "message": "بيانات الدخول غير صحيحة",
    "check": false
  }
}
```

### 2. Test English Response
```bash
curl -X POST http://api.example.com/auth/login \
  -H "Accept-Language: en" \
  -H "Content-Type: application/json" \
  -d '{"email": "test@example.com", "password": "wrong"}'

# Expected Response:
{
  "status": {
    "message": "Invalid credentials",
    "check": false
  }
}
```

### 3. Test Email Sending
```bash
# Arabic Email
curl -X POST http://api.example.com/auth/send-otp \
  -H "Accept-Language: ar" \
  -d '{"email": "user@example.com", "for": "login"}'

# English Email
curl -X POST http://api.example.com/auth/send-otp \
  -H "Accept-Language: en" \
  -d '{"email": "user@example.com", "for": "login"}'
```

### 4. Postman Configuration
Add to Pre-request Script:
```javascript
pm.request.headers.add({
    key: "Accept-Language",
    value: pm.environment.get("language") || "en"
});
```

---

## 🚀 API Usage

### Request Headers
Always include the `Accept-Language` header:
```http
Accept-Language: ar  # For Arabic
Accept-Language: en  # For English
```

### Response Format
All API responses follow this structure:
```json
{
  "status": {
    "message": "Success message in selected language",
    "check": true
  },
  "data": {...}
}
```

### Validation Errors
```json
{
  "status": {
    "message": "Validation summary",
    "check": false
  },
  "errors": {
    "field": ["Error message in selected language"]
  }
}
```

---

## 🔨 Maintenance

### Adding New Translations

1. **Add to both language files:**
```php
// lang/en/messages.php
'new_key' => 'English text',

// lang/ar/messages.php
'new_key' => 'النص العربي',
```

2. **Use in code:**
```php
__('messages.new_key')
```

3. **Clear cache:**
```bash
php artisan cache:clear
php artisan config:clear
```

### Creating New Email Template

1. **Create template files:**
```bash
# Create directories
mkdir -p resources/views/emails/new-email

# Create language versions
touch resources/views/emails/new-email/ar.blade.php
touch resources/views/emails/new-email/en.blade.php
```

2. **Add direct text (no translation functions):**
```html
<!-- ar.blade.php -->
<h1>عنوان البريد</h1>
<p>محتوى الرسالة بالعربية</p>

<!-- en.blade.php -->
<h1>Email Title</h1>
<p>Email content in English</p>
```

3. **Update Mailable class:**
```php
public function content(): Content
{
    $view = $this->locale === 'ar'
        ? 'emails.new-email.ar'
        : 'emails.new-email.en';

    return new Content(view: $view);
}
```

---

## 📊 Statistics

- **Total Translations:** 680+ messages
- **Email Templates:** 10+ bilingual templates
- **Coverage:** 100% of system messages
- **File Count:** 8 translation files + 20+ email templates

---

## ⚠️ Important Notes

1. **Email Templates:** All templates use **direct text** without `__()` functions for better performance
2. **Default Language:** English (en) is the fallback
3. **RTL Support:** Arabic emails have proper RTL styling
4. **Cache:** Clear cache after adding translations
5. **Testing:** Always test both languages before deployment

---

## 🐛 Troubleshooting

### Issue: Wrong language displayed
- Check `Accept-Language` header is sent
- Verify SetLanguage middleware is registered
- Clear application cache

### Issue: Translation not found
- Check key exists in both language files
- Verify file path is correct
- Clear cache: `php artisan cache:clear`

### Issue: Email in wrong language
- Ensure locale is passed to Mailable
- Check email template exists for language
- Verify Mailable uses correct view

---

## 📈 Future Enhancements

- [ ] Add more languages (Spanish, French, etc.)
- [ ] Database content translation
- [ ] User language preferences storage
- [ ] Translation management UI
- [ ] Automated translation tests

---

## 📝 Quick Reference

### Common Translation Keys

**Success Messages:**
- `messages.success.created` - Created successfully
- `messages.success.updated` - Updated successfully
- `messages.success.deleted` - Deleted successfully

**Error Messages:**
- `messages.error.not_found` - Resource not found
- `messages.error.unauthorized` - Unauthorized
- `messages.error.server_error` - Server error

**Validation:**
- `validation.required` - Field is required
- `validation.email` - Must be valid email
- `validation.min` - Minimum length/value

**Frontend:**
- `frontend.nav.*` - Navigation items
- `frontend.auth.*` - Authentication forms
- `frontend.product.*` - Product pages
- `frontend.cart.*` - Shopping cart

---

## 🔗 Related Files

### Core System Files
- `/app/Core/Middleware/SetLanguage.php`
- `/app/Core/Helpers/Result.php`
- `/app/Core/Support/Mailable.php`

### Configuration
- `/config/app.php` - Locale settings
- `/bootstrap/app.php` - Middleware registration

### Translation Files
- `/lang/ar/*.php` - Arabic translations
- `/lang/en/*.php` - English translations

### Email Templates
- `/resources/views/emails/` - All email templates

---

**Last Updated:** February 21, 2026
**System Version:** 1.0.0
**Translation Coverage:** 100%