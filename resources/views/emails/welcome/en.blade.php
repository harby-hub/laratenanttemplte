<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('emails.welcome.subject', ['app' => config('app.name')]) }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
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
            padding: 40px 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 600;
        }
        .header p {
            margin-top: 10px;
            font-size: 18px;
            opacity: 0.95;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 20px;
            margin-bottom: 20px;
            color: #333333;
            font-weight: 500;
        }
        .message {
            margin-bottom: 25px;
            color: #666666;
            font-size: 16px;
            line-height: 1.7;
        }
        .features {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 25px;
            margin: 30px 0;
        }
        .features h3 {
            color: #333333;
            font-size: 18px;
            margin-bottom: 15px;
        }
        .features ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .features li {
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
            color: #666666;
        }
        .features li:last-child {
            border-bottom: none;
        }
        .features li:before {
            content: "✓ ";
            color: #28a745;
            font-weight: bold;
            margin-right: 10px;
        }
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            text-decoration: none;
            padding: 15px 40px;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            margin: 25px 0;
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
        .social-links {
            margin-top: 20px;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #667eea;
            text-decoration: none;
        }
        @media only screen and (max-width: 600px) {
            .container {
                margin: 0;
                border-radius: 0;
            }
            .content {
                padding: 30px 20px;
            }
            .header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ __('emails.welcome.title') }}</h1>
            <p>{{ config('app.name') }}</p>
        </div>

        <div class="content">
            <p class="greeting">{{ __('emails.greeting', ['name' => $name ?? __('emails.greeting_generic')]) }},</p>

            <p class="message">{{ __('emails.welcome.message') }}</p>

            <div class="features">
                <h3>What you can do now:</h3>
                <ul>
                    <li>Browse our product catalog</li>
                    <li>Create and manage your orders</li>
                    <li>Track your shipments</li>
                    <li>Access exclusive member benefits</li>
                    <li>Customize your profile settings</li>
                </ul>
            </div>

            <div style="text-align: center;">
                <a href="{{ config('app.url') }}" class="cta-button">
                    {{ __('emails.welcome.action') }}
                </a>
            </div>

            <p class="message">
                If you have any questions or need assistance, please don't hesitate to contact our support team.
            </p>
        </div>

        <div class="footer">
            <p>{{ __('emails.regards') }},</p>
            <p><strong>{{ config('app.name') }} Team</strong></p>

            <div class="social-links">
                <a href="#">Facebook</a> |
                <a href="#">Twitter</a> |
                <a href="#">LinkedIn</a>
            </div>

            <p style="margin-top: 20px;">{{ __('emails.footer', ['year' => date('Y'), 'company' => config('app.name')]) }}</p>
        </div>
    </div>
</body>
</html>