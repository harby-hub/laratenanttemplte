# Laravel Multi-Tenant SaaS Application

Production-ready Laravel 12 multi-tenant application with complete architectural foundation.

## Features

- ✅ Multi-tenancy (Stancl/Tenancy) - Separate databases per tenant
- ✅ OTP Authentication
- ✅ Social Login (Laravel Socialite)
- ✅ Role & Permission Management (Spatie)
- ✅ Rate Limiting Middleware
- ✅ Background Job Processing
- ✅ External Service Integration (PhoneMessage, LiveKit, Elevenlabs)
- ✅ Multi-channel Logging (File, Slack, Teams)
- ✅ Developer Tools (Composer scripts, PHP CS Fixer)

## Requirements

- PHP 8.2+
- MySQL 8.0+ / PostgreSQL 13+
- Composer 2.0+
- Node.js 18+ (for frontend assets)

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd backend_product_poc
```

2. Install dependencies:
```bash
composer install
```

3. Configure environment:
```bash
cp .env.example .env
# Update database credentials and other settings
```

4. Run migrations:
```bash
php artisan migrate
```

5. Seed database (optional):
```bash
php artisan db:seed
```

## Quick Start

### Start Development Server
```bash
composer dev
```

### Start Queue Worker
```bash
composer queue
```

### Run Tests
```bash
composer test
```

### Format Code
```bash
composer format
```

## Creating a Tenant

```php
use App\Core\Models\Tenant;

$tenant = Tenant::create(['id' => 'tenant1']);
$tenant->domains()->create(['domain' => 'tenant1.localhost']);
```

## API Endpoints

### Authentication
- `POST /api/Auth/SendOtp` - Send OTP
- `POST /api/Auth/registration` - User registration (with OTP)
- `POST /api/Auth/login` - User login (with OTP)
- `POST /api/Auth/reset-password` - Reset password (with OTP)
- `GET /api/Auth/me` - Get current user
- `POST /api/Auth/logout` - Logout

### Rate Limiting
Most endpoints are protected with rate limiting. Check route definitions for specific limits.

## Architecture

- **Core**: Base classes, helpers, middleware, support classes
- **Integration**: External service clients
- **Modular**: Each business module in separate directory
- **Multi-tenant**: Automatic tenant isolation

## Environment Configuration

Add these variables to your `.env` file:

```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Phone Message Service
PHONE_MESSAGE_URL=

# LiveKit Configuration
LIVEKIT_DISPATCHER_URL=
LIVEKIT_URL=
LIVEKIT_API_KEY=
LIVEKIT_API_SECRET=

# ElevenLabs Configuration
ELEVENLABS_URL=https://api.elevenlabs.io
ELEVENLABS_API_KEY=
ELEVENLABS_LLM_MODEL_ID=gpt-4

# Logging
LOG_CHANNEL=stack
LOG_STACK=single,stderr
LOG_LEVEL=debug
LOG_SLACK_WEBHOOK_URL=
LOG_TEAMS_WEBHOOK_URL=

# Queue
QUEUE_CONNECTION=database
```

## Project Structure

```
backend_product_poc/
├── app/
│   ├── Core/                    # Core framework components
│   │   ├── Controllers/         # Base and Auth controllers
│   │   ├── Middleware/          # Custom middleware
│   │   ├── Models/              # Base models and Tenant model
│   │   ├── Repositories/        # Repository pattern classes
│   │   └── Support/             # Helper and support classes
│   └── Integration/             # External service integrations
│       └── Services/            # Service clients (PhoneMessage, LiveKit, etc.)
├── config/                      # Configuration files
├── database/
│   ├── migrations/              # Central database migrations
│   └── migrations/tenant/       # Tenant-specific migrations
└── routes/
    ├── tenant.php               # Tenant-scoped routes
    ├── Ml.php                   # ML/Dashboard routes
    └── Webhook.php              # Webhook routes
```

## Development Commands

```bash
# Install dependencies
composer install

# Run migrations
php artisan migrate

# Create a new tenant
php artisan tinker
>>> $tenant = App\Core\Models\Tenant::create(['id' => 'tenant1']);
>>> $tenant->domains()->create(['domain' => 'tenant1.localhost']);

# Run development server
composer dev

# Run queue worker
composer queue

# Format code
composer format

# Check code formatting
composer format-check

# Run tests
composer test
```

## Documentation

- [Complete Documentation](DOCUMENTATION.md) - Detailed architecture and patterns
- [Best Practices](BEST_PRACTICES.md) - Coding standards and guidelines
- [API Documentation](FRONTEND_API.md) - API endpoints and usage
- [AI Assistant Guide](CLAUDE.md) - Instructions for AI code assistant

## License

Proprietary - All rights reserved
