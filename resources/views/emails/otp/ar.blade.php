<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رمز التحقق الخاص بك</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            line-height: 1.8;
            color: #333333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            direction: rtl;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .content {
            padding: 40px 30px;
            text-align: right;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #333333;
        }
        .message {
            margin-bottom: 30px;
            color: #666666;
            font-size: 16px;
        }
        .otp-container {
            background-color: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            margin: 30px 0;
        }
        .otp-label {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        .otp-code {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
            direction: ltr;
        }
        .validity {
            background-color: #fff3cd;
            border-right: 4px solid #ffc107;
            padding: 12px;
            margin: 20px 0;
            color: #856404;
            font-size: 14px;
        }
        .warning {
            background-color: #f8d7da;
            border-right: 4px solid #dc3545;
            padding: 12px;
            margin: 20px 0;
            color: #721c24;
            font-size: 14px;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 25px 30px;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }
        .footer p {
            margin: 5px 0;
            color: #6c757d;
            font-size: 14px;
        }
        .ignore-message {
            color: #6c757d;
            font-size: 13px;
            font-style: italic;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        @media only screen and (max-width: 600px) {
            .container {
                margin: 0;
                border-radius: 0;
            }
            .content {
                padding: 30px 20px;
            }
            .otp-code {
                font-size: 28px;
                letter-spacing: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>رمز التحقق</h1>
        </div>

        <div class="content">
            <p class="greeting">مرحباً {{ $name ?? '' }}،</p>

            <p class="message">رمز التحقق الخاص بك هو:</p>

            <div class="otp-container">
                <div class="otp-label">رمز التحقق</div>
                <div class="otp-code">{{ $otp }}</div>
            </div>

            <div class="validity">
                <strong>⏱️ هذا الرمز صالح لمدة 10 دقائق.</strong>
            </div>

            <div class="warning">
                <strong>🔒 الرجاء عدم مشاركة هذا الرمز مع أي شخص.</strong>
            </div>

            <p class="ignore-message">
                إذا لم تطلب هذا الرمز، يرجى تجاهل هذا البريد الإلكتروني.
            </p>
        </div>

        <div class="footer">
            <p>مع تحيات،</p>
            <p><strong>فريق {{ config('app.name') }}</strong></p>
            <p>© {{ date('Y') }} {{ config('app.name') }}. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</body>
</html>