# Agent System Documentation

## Overview (نظرة عامة)

The **Agent** system in this application is a system built on **Laravel** with **Multi-Tenancy** support using **Sanctum** for authentication and **Spatie Permissions** for permissions management. The application is designed to manage external Agents (such as Elevenlabs AI Agents) with an advanced access control and authentication system.

---

## Application Structure (هيكل التطبيق)

```
app/
├── Core/                    # Shared core functionality
│   ├── Controllers/         # Basic controllers (Auth, Storage, Types)
│   ├── Models/             # Basic models (User, Tenant, PersonalAccessToken)
│   ├── Repositories/       # Data access layer (Token, Tenant)
│   ├── Requests/           # Form validation (FormRequest, Auth requests)
│   ├── Resources/          # API Resources (AgentToken/Resource, AgentToken/Collection)
│   ├── Middleware/         # Middleware for authentication and verification
│   ├── Support/            # Helper classes (http, Logger, Broadcasting)
│   └── Helpers/            # Helper traits (Result, InitTenant, Storage, Url)
│
├── Management/             # Staff and internal users management
│   ├── Controllers/        # Staff management (Staff, Auth)
│   ├── Models/            # Staff model
│   ├── Repositories/      # Staff data access
│   ├── Requests/          # Staff validation requests
│   └── Resources/         # Staff API resources
│
├── Roles/                  # Roles and permissions system
│   ├── Controllers/        # Role management
│   ├── Models/            # Role model (extends Spatie)
│   └── Repositories/      # Role data access
│
├── Integration/            # External integration services
│   └── Services/          # Elevenlabs service (Agent provider)
│
└── Agents/                 # Agents system (under development)
    └── Models/            # Agent models

routes/
├── tenant.php             # Tenant-specific routes
├── api.php               # Global API routes
└── Webhook.php           # Webhook handlers
```

---

## Architecture (البنية المعمارية)

### 1. Multi-Tenancy System

The application uses a Multi-Tenancy system where:
- Each **Tenant** represents a separate organization or company
- Data is isolated between Tenants
- Tenant is initialized using the `InitTenant` trait

```php
// Example of using InitTenant
use \App\Core\Helpers\InitTenant;

class Model extends \Illuminate\Database\Eloquent\Model {
    use InitTenant;
}
```

### 2. Authentication & Authorization

#### Authentication System (نظام المصادقة)
- **Laravel Sanctum** للـ API tokens
- **Personal Access Tokens** مع صلاحيات محددة (abilities)
- دعم OTP للتسجيل وتسجيل الدخول
- Rate limiting للحماية من الهجمات

#### Authorization System (نظام الصلاحيات)
- **Spatie Laravel Permission** للأدوار والصلاحيات
- Separate guards: `staff` for employees
- Verification middleware: `permission:`, `role:`

### 3. Repository Pattern

التطبيق يستخدم **Repository Pattern** لفصل منطق الوصول للبيانات:

```php
// مثال: Token Repository
class Token extends Repository {
    public function filters(Builder $Query, Array $Array = []): Builder {
        // تطبيق الفلاتر
    }

    public function createToken($by, $Model, string $name, array $abilities): PersonalAccessToken {
        // إنشاء token
    }
}
```

---

## نظام الـ Agents

### المكونات الأساسية

#### 1. Personal Access Token
```php
// app/Core/Models/PersonalAccessToken.php
class PersonalAccessToken extends \Laravel\Sanctum\PersonalAccessToken {
    protected $fillable = [
        'name',
        'token',
        'abilities',         // صلاحيات الـ token
        'expires_at',        // تاريخ الانتهاء
        'company_id',        // ربط بشركة
        'tokenable_type',    // نوع الكيان (Agent, User, etc)
        'tokenable_id',      // معرف الكيان
        'created_by_type',   // من أنشأ الـ token
        'created_by_id',
    ];
}
```

#### 2. Agent Token Resources
```php
// app/Core/Resources/AgentToken/Resource.php
class Resource extends JsonResource {
    public function toArray($request) {
        return [
            'name'            => $this->name,
            'is_expire'       => $this->isExpire,
            'expires_at'      => $this->expires_at,
            'publicToken'     => $this->publicToken,
            'abilities'       => $this->permissions,
            'created_by'      => $this->created_by,
            'tokenable'       => $this->tokenable,
        ];
    }
}
```

#### 3. Integration with External Agents (Elevenlabs)
```php
// app/Integration/Services/Elevenlabs.php
class Elevenlabs extends \App\Core\Support\http {
    public function createAgent(array $data): Response {
        return $this->post($this->config(__FUNCTION__), $data);
    }

    public function updateAgent(string $agentId, array $data): Response {
        return $this->patch($url, $data);
    }

    public function getAgent(string $agentId): Response {
        return $this->get($url);
    }
}
```

---

## طريقة عمل التطبيق (Application Flow)

### 1. تدفق المصادقة (Authentication Flow)

```
Client Request
    ↓
[SendOtp] → Send OTP via email/phone
    ↓
[VerifyOtp] → Verify OTP code
    ↓
[Registration/Login] → Create/Find user
    ↓
[CreateToken] → Generate PersonalAccessToken
    ↓
Return Token → Client can use token for API calls
```

**كود التنفيذ:**
```php
// 1. طلب OTP
POST /Auth/SendOtp
{
    "email": "user@example.com",
    "for": "registration"
}

// 2. التحقق من OTP
POST /Auth/VerifyOtp
{
    "email": "user@example.com",
    "otp": "123456"
}

// 3. التسجيل
POST /Auth/registration
{
    "name": "User Name",
    "email": "user@example.com",
    "password": "password"
}
→ Returns: Bearer Token
```

### 2. تدفق إنشاء Agent Token

```php
// في Repository
\App\Core\Repositories\Token::instance()
    ->createToken(
        $createdBy,                        // Staff user
        $agent,                            // Agent model
        'API Token for Agent',             // Token name
        ['Agent:dispatch']                 // Abilities
    );
```

**الخطوات:**
1. Staff user يقوم بإنشاء token
2. يتم ربط Token بـ Agent (polymorphic relation)
3. يتم تحديد الصلاحيات (abilities)
4. يتم حفظ معلومات المنشئ (created_by)
5. إرجاع plainTextToken للاستخدام

### 3. تدفق استخدام API مع Agent

```
Client (with token)
    ↓
[Middleware: auth:staff]
    ↓
[Check token abilities]
    ↓
[Check permissions] (permission:)
    ↓
[Controller]
    ↓
[Repository]
    ↓
[Model/Database]
    ↓
[Resource] (format response)
    ↓
Return JSON Response
```

---

## الـ Models والعلاقات (Models & Relationships)

### Base Model
```php
// app/Core/Models/Model.php
abstract class Model extends \Illuminate\Database\Eloquent\Model {
    use Url, Storage, InitTenant;

    // Attributes
    public function publicPath(): Attribute;
    public function AwsPath(): Attribute;
    public function publicId(): Attribute;
}
```

### User Models Hierarchy
```
Auth (Core Model)
    ↓
User (Core Model)
    ↓
Staff (Management Model)
```

### Staff Model
```php
class Staff extends \App\Core\Models\User {
    protected string $guard_name = 'staff';

    // Relations
    - roles (many-to-many)
    - permissions (many-to-many)
    - tokens (one-to-many)
}
```

### Token Relations (Polymorphic)
```php
PersonalAccessToken
    ├── tokenable (morphTo)      // Agent, User, etc
    └── created_by (morphTo)     // Staff who created it

// Example:
tokenable_type: "App\Agents\Models\Agent"
tokenable_id: 1
created_by_type: "App\Management\Models\Staff"
created_by_id: 2
```

---

## Form Validation Strategy

### Base FormRequest
```php
// app/Core/Requests/FormRequest.php
class FormRequest extends \Illuminate\Foundation\Http\FormRequest {
    use Result, InitTenant;

    // Custom error handling
    public function failedValidation(Validator $validator);

    // Helper methods
    public function webhookData(string $eventEnum = null, array $add = []): array;
    public function inFuture(string $required = 'required', string $date = 'now'): array;
    public function email(string $required = 'required', array $add = []): array;
}
```

**الاستخدام:**
```php
class CreateStaff extends FormRequest {
    public function rules(): array {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => $this->email('required', ['unique:users']),
            'webhook' => $this->webhookData(),
        ];
    }
}
```

---

## Route Structure

### Tenant Routes (`routes/tenant.php`)

```php
// Authentication (no auth)
Route::group(['prefix' => 'Auth'], function() {
    Route::post('SendOtp', [Auth::class, 'SendOtp']);
    Route::post('registration', [Auth::class, 'registration'])
        ->middleware('otp:registration')
        ->middleware('ratelimiter:registration,1,15');
    Route::post('login', [Auth::class, 'login']);
});

// Protected routes
Route::middleware('auth:staff')->group(function() {
    // Staff management
    Route::apiResource('Staff', Staff::class)
        ->middleware(['permission:view_team']);

    // Role management
    Route::group(['prefix' => 'Role'], function() {
        Route::get('/', [Role::class, 'index']);
        Route::post('/', [Role::class, 'store'])
            ->middleware('role:Owner');
    });
});
```

---

## Security Features

### 1. Rate Limiting
```php
// في routes
->middleware('ratelimiter:registration,1,15')
// 1 محاولة كل 15 دقيقة
```

### 2. OTP Verification
```php
// في middleware
->middleware('otp:registration')
// يتحقق من OTP قبل التسجيل
```

### 3. Token Expiration
```php
// في Model
public function isExpire(): Attribute {
    return Attribute::get(
        fn() => $this->expires_at <= now()
    );
}
```

### 4. Abilities-based Authorization
```php
// إنشاء token بصلاحيات محددة
$token = $user->createToken('token-name', [
    'Agent:dispatch',
    'Agent:read',
]);

// التحقق من الصلاحيات
if ($token->can('Agent:dispatch')) {
    // ...
}
```

---

## Support Classes

### 1. HTTP Client
```php
// app/Core/Support/http.php
class http {
    protected function baseUrl(string $url): static;
    protected function post(string $url, array $data): Response;
    protected function get(string $url): Response;
    protected function LogResponse(Response $response, string $class);
}
```

### 2. Logger
```php
// app/Core/Support/Logger.php
- OpenSearchHandler
- SlackWebhookHandler
- TeamsWebhookHandler
- MonitoringWebhookHandler
```

### 3. Result Trait
```php
use \App\Core\Helpers\Result;

// في Controller
return $this->Successful($data);
return $this->Errors($message, $code);
return $this->ok();
```

---

## Best Practices

### 1. استخدام Repository Pattern
```php
// ✅ صحيح
public function __construct(public StaffRepository $repo) {}

public function index(Request $request) {
    return Collection::make(
        $this->repo->query($request->all())->paginate(15)
    );
}

// ❌ خطأ - مباشرة مع Model
$staff = Staff::where('active', true)->get();
```

### 2. استخدام Resources للاستجابات
```php
// ✅ صحيح
return Resource::make($staff);

// ❌ خطأ - إرجاع Model مباشرة
return $staff;
```

### 3. التحقق من الصلاحيات
```php
// ✅ صحيح - في Route
Route::post('Staff', [Staff::class, 'store'])
    ->middleware('permission:invite_members');

// ✅ صحيح - في Controller
if (!$user->hasPermissionTo('invite_members')) {
    abort(403);
}
```

### 4. استخدام Form Requests
```php
// ✅ صحيح
public function store(CreateStaffRequest $request) {
    return Resource::make(
        $this->repo->create($request->validated())
    );
}

// ❌ خطأ - Validation في Controller
public function store(Request $request) {
    $request->validate(['name' => 'required']);
}
```

---

## Environment Configuration

### متغيرات البيئة المطلوبة

```env
# Application
APP_NAME=Laravel
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Database
DB_CONNECTION=sqlite

# Authentication
SESSION_DRIVER=database
BROADCAST_CONNECTION=log

# Queue & Cache
QUEUE_CONNECTION=database
CACHE_STORE=database

# Storage
FILESYSTEM_DISK=local
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_BUCKET=

# Mail
MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@example.com"
```

---

## Testing & Development

### إنشاء Token للتطوير
```php
// في tinker أو seeder
tenancy()->initialize('tenant_id');

$staff = \App\Management\Models\Staff::find(1);
$agent = \App\Agents\Models\Agent::find(1);

$token = \App\Core\Repositories\Token::instance()->createToken(
    $staff,
    $agent,
    'Development Token',
    ['*']
);

echo $token->plainTextToken;
```

### استخدام Token في API
```bash
curl -X GET \
  http://localhost/api/Staff \
  -H 'Authorization: Bearer YOUR_TOKEN_HERE' \
  -H 'Content-Type: application/json'
```

---

## المراجع والموارد (References)

- **Laravel Documentation**: https://laravel.com/docs
- **Laravel Sanctum**: https://laravel.com/docs/sanctum
- **Spatie Permissions**: https://spatie.be/docs/laravel-permission
- **Multi-Tenancy**: Stancl/Tenancy package
- **Elevenlabs API**: https://elevenlabs.io/docs

---

## الخلاصة (Summary)

هذا التطبيق يوفر:
- ✅ نظام Multi-Tenancy متكامل
- ✅ مصادقة آمنة مع Sanctum و OTP
- ✅ إدارة صلاحيات متقدمة مع Spatie
- ✅ Repository Pattern لتنظيم الكود
- ✅ Form Validation محكم
- ✅ API Resources لتنسيق الاستجابات
- ✅ تكامل مع Agents خارجية (Elevenlabs)
- ✅ Rate Limiting و Security Features

البنية مصممة لتكون قابلة للتوسع وسهلة الصيانة مع اتباع أفضل ممارسات Laravel.
