# Laravel Multi-Tenant Application - Complete Documentation

> **📚 Quick Links**: [Best Practices](BEST_PRACTICES.md) | [API Docs](FRONTEND_API.md) | [AI Guide](CLAUDE.md)

## Table of Contents

1. [Architecture Overview](#architecture-overview)
2. [Validation Strategy](#validation-strategy)
3. [Module Structure](#module-structure)
4. [Core Patterns](#core-patterns)
5. [Multi-Tenancy Guide](#multi-tenancy-guide)
6. [Authentication Flows](#authentication-flows)
7. [Background Job Patterns](#background-job-patterns)
8. [External Service Integration](#external-service-integration)
9. [Logging Strategies](#logging-strategies)
10. [Best Practices](#best-practices)

---

## Architecture Overview

This application follows a clean, modular architecture with multi-tenant capabilities at its core.

### Key Architectural Principles

1. **Separation of Concerns**: Business logic is separated from framework concerns
2. **Repository Pattern**: Data access is abstracted through repositories
3. **Service Layer**: Complex business logic lives in dedicated service classes
4. **Multi-Tenant Isolation**: Each tenant has completely isolated data and context
5. **Job-Based Processing**: Long-running tasks are handled asynchronously

### Directory Structure

```
app/
├── Core/                       # Core framework components
│   ├── Controllers/            # Base controllers and Auth
│   │   ├── ApiController.php   # Base API controller
│   │   └── Auth.php            # Authentication controller
│   ├── Middleware/             # Custom middleware
│   │   ├── CheckPermission.php # Permission checking
│   │   ├── CheckRole.php       # Role checking
│   │   ├── Otp.php             # OTP verification
│   │   ├── RateLimiter.php     # Rate limiting
│   │   ├── ML.php              # ML API authentication
│   │   ├── Dashboards.php      # Dashboard authentication
│   │   └── WithoutTenant.php   # Disable tenancy for specific routes
│   ├── Models/                 # Core models
│   │   ├── BaseModel.php       # Base model with common functionality
│   │   └── Tenant.php          # Tenant model
│   ├── Repositories/           # Repository pattern implementation
│   │   └── BaseRepository.php  # Base repository class
│   └── Support/                # Helper and support classes
│       ├── http.php            # HTTP client wrapper
│       └── TeamsWebhookHandler.php  # Teams logging handler
│
├── Integration/                # External service integrations
│   └── Services/
│       ├── PhoneMessage.php    # SMS service client
│       ├── LivekitDispatcher.php  # LiveKit service client
│       └── Elevenlabs.php      # ElevenLabs API client
│
└── [YourModule]/               # Business modules (e.g., Products, Orders)
    ├── Controllers/            # Module-specific controllers
    ├── Models/                 # Module-specific models
    ├── Repositories/           # Module-specific repositories
    ├── Services/               # Module-specific services
    └── Jobs/                   # Module-specific background jobs
```

---

## Validation Strategy

### 🚨 CRITICAL RULE: All Validation Must Be in Form Requests

**NEVER put validation logic in Controllers.** All input validation MUST be handled by Form Request classes.

### Why Form Requests?

1. **Separation of Concerns**: Controllers focus on orchestration, not validation
2. **Reusability**: Validation rules can be reused across multiple controllers
3. **Testability**: Form Requests are easier to test in isolation
4. **Cleaner Controllers**: Controllers remain thin and focused on business logic
5. **Authorization**: Form Requests can handle both validation AND authorization in one place

### Form Request Structure

```php
<?php

namespace App\Management\Requests\Staff;

class ChangeRole extends \App\Core\Requests\FormRequest {

    public function rules() {
        return [
            'role' => [ 'required', 'string', 'exists:roles,name' ],
        ];
    }

    // Optional: Add authorization logic
    public function authorize() {
        return true; // or implement custom authorization
    }
}
```

### Controller Usage - DO ✅

```php
public function changeRole(Model $Staff, \App\Management\Requests\Staff\ChangeRole $Request): Resource {
    $currentUser = $Request->user('staff')->load('roles');
    $Staff->load('roles');
    $newRole = $Request->validated('role'); // ✅ Get validated data

    RoleHierarchy::validateRoleChange($currentUser, $Staff, $newRole);
    return Resource::make($this->repo->changeRole($Staff, $newRole, $currentUser));
}
```

### Controller Usage - DON'T ❌

```php
public function changeRole(Model $Staff, Request $Request): Resource {
    // ❌ NEVER validate in controller
    $Request->validate([
        'role' => [ 'required', 'string', 'exists:roles,name' ],
    ]);

    $newRole = $Request->get('role'); // ❌ Don't use get() for validated data
    // ... rest of logic
}
```

### Form Request Organization

```
app/
└── [Module]/
    └── Requests/
        ├── [Resource]/
        │   ├── Create.php      # Validation for creating resource
        │   ├── Update.php      # Validation for updating resource
        │   ├── ChangeRole.php  # Validation for specific action
        │   └── ...
```

### Example: Staff Management Requests

```
app/Management/Requests/Staff/
├── Create.php       # Validate staff creation (email, name, role, etc.)
├── Update.php       # Validate staff updates (phone, name, etc.)
├── ChangeRole.php   # Validate role changes
└── AuthUpdate.php   # Validate authenticated user updates
```

### Custom Validation Rules in Form Requests

```php
class Create extends \App\Core\Requests\FormRequest {

    public function rules() {
        return [
            'email'       => $this->email(add: [
                \Illuminate\Validation\Rule::unique(\App\Management\Models\Staff::class)
            ]),
            'first_name'  => [ 'required', 'string', 'max:50' ],
            'last_name'   => [ 'required', 'string', 'max:50' ],
            'phone'       => [ 'nullable', 'string', 'max:50' ],
            'Landing_url' => [ 'required', 'url' ],
            'role'        => [ 'required', 'string', 'exists:roles,name' ],
        ];
    }

    public function messages() {
        return [
            'email.unique' => 'This email is already registered.',
            'role.exists' => 'The selected role does not exist.',
        ];
    }
}
```

### Getting Validated Data

```php
// ✅ Get single field
$role = $Request->validated('role');

// ✅ Get all validated data
$data = $Request->validated();

// ✅ Get subset of validated data
$data = $Request->only(['name', 'email']);

// ❌ NEVER use get() for user input - always use validated()
$role = $Request->get('role'); // DON'T DO THIS
```

### Benefits Summary

| Aspect | Controller Validation ❌ | Form Request Validation ✅ |
|--------|-------------------------|---------------------------|
| Clean Code | Cluttered controllers | Clean, focused controllers |
| Reusability | Duplicate validation | Reusable validation classes |
| Testing | Hard to test | Easy to test |
| Authorization | Mixed with validation | Can be in same class |
| Maintainability | Scattered logic | Centralized validation |

---

## Module Structure

Each business module follows this standardized structure:

### Creating a New Module

```bash
# Example: Creating a Products module
mkdir -p app/Products/{Controllers,Models,Repositories,Services,Jobs}
```

### Module Components

#### 1. Controller (`Controllers/ProductController.php`)

```php
<?php

namespace App\Products\Controllers;

use App\Core\Controllers\ApiController;
use App\Products\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends ApiController
{
    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(Request $request)
    {
        $products = $this->productService->getAllProducts();
        return $this->success($products);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $product = $this->productService->createProduct($validated);
        return $this->success($product, 'Product created successfully', 201);
    }
}
```

#### 2. Model (`Models/Product.php`)

```php
<?php

namespace App\Products\Models;

use App\Core\Models\BaseModel;

class Product extends BaseModel
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];
}
```

#### 3. Repository (`Repositories/ProductRepository.php`)

```php
<?php

namespace App\Products\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Products\Models\Product;

class ProductRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new Product());
    }

    public function findAvailableProducts()
    {
        return $this->model->where('stock', '>', 0)->get();
    }

    public function updateStock(int $productId, int $quantity): bool
    {
        return $this->model
            ->where('id', $productId)
            ->decrement('stock', $quantity);
    }
}
```

#### 4. Service (`Services/ProductService.php`)

```php
<?php

namespace App\Products\Services;

use App\Products\Repositories\ProductRepository;
use App\Products\Jobs\NotifyProductCreated;

class ProductService
{
    public function __construct(
        protected ProductRepository $productRepository
    ) {}

    public function getAllProducts()
    {
        return $this->productRepository->all();
    }

    public function createProduct(array $data)
    {
        $product = $this->productRepository->create($data);

        // Dispatch background job
        NotifyProductCreated::dispatch($product);

        return $product;
    }

    public function getAvailableProducts()
    {
        return $this->productRepository->findAvailableProducts();
    }
}
```

#### 5. Job (`Jobs/NotifyProductCreated.php`)

```php
<?php

namespace App\Products\Jobs;

use App\Products\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyProductCreated implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Product $product
    ) {}

    public function handle(): void
    {
        // Send notifications, update external systems, etc.
        \Log::info('Product created', ['product_id' => $this->product->id]);
    }
}
```

---

## Core Patterns

### Repository Pattern

The repository pattern abstracts data access logic:

**Base Repository** (`app/Core/Repositories/BaseRepository.php`):

```php
<?php

namespace App\Core\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

abstract class BaseRepository
{
    public function __construct(
        protected Model $model
    ) {}

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function find(int $id): ?Model
    {
        return $this->model->find($id);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->model->where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }
}
```

### Service Pattern

Services contain business logic and orchestrate between repositories:

```php
class OrderService
{
    public function __construct(
        protected OrderRepository $orderRepository,
        protected ProductRepository $productRepository,
        protected NotificationService $notificationService
    ) {}

    public function createOrder(array $data): Order
    {
        // Business logic here
        $order = $this->orderRepository->create($data);

        // Update product stock
        foreach ($order->items as $item) {
            $this->productRepository->updateStock($item->product_id, $item->quantity);
        }

        // Send notification
        $this->notificationService->notifyOrderCreated($order);

        return $order;
    }
}
```

### Job Pattern

Background jobs for long-running or asynchronous tasks:

```php
class ProcessOrderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 120;

    public function __construct(
        public Order $order
    ) {}

    public function handle(OrderService $orderService): void
    {
        $orderService->processPayment($this->order);
    }

    public function failed(\Throwable $exception): void
    {
        \Log::error('Order processing failed', [
            'order_id' => $this->order->id,
            'error' => $exception->getMessage()
        ]);
    }
}
```

---

## Multi-Tenancy Guide

### How Multi-Tenancy Works

This application uses **database-per-tenant** isolation:

1. **Central Database**: Stores tenant information and domains
2. **Tenant Databases**: Each tenant has a separate database with isolated data

### Creating a Tenant

```php
use App\Core\Models\Tenant;

// Create tenant
$tenant = Tenant::create([
    'id' => 'company1',
    'data' => [
        'name' => 'Company One',
        'email' => 'admin@company1.com',
    ],
]);

// Create domain for tenant
$tenant->domains()->create([
    'domain' => 'company1.yourdomain.com',
]);
```

### Tenant Context

Routes in `routes/tenant.php` automatically initialize tenant context:

```php
// This route is automatically scoped to the current tenant
Route::get('/products', function() {
    // This query only returns products for the current tenant
    return Product::all();
});
```

### Switching Tenant Context (for admin operations)

```php
use Stancl\Tenancy\Facades\Tenancy;

// Initialize specific tenant
tenancy()->initialize('company1');

// Perform operations...
$products = Product::all(); // Only company1's products

// End tenant context
tenancy()->end();
```

### Bypassing Tenancy

For operations that should run without tenant context:

```php
Route::middleware('without_tenant')->group(function() {
    Route::get('/global-stats', function() {
        // Access central database
    });
});
```

### Tenant Migrations

Migrations in `database/migrations/tenant/` run for each tenant:

```bash
# Run tenant migrations for all tenants
php artisan tenants:migrate

# Run for specific tenant
php artisan tenants:migrate --tenants=company1
```

---

## Authentication Flows

### OTP Authentication

The application uses OTP (One-Time Password) authentication:

#### 1. Send OTP

```http
POST /api/Auth/SendOtp
Content-Type: application/json

{
    "email": "user@example.com",
    "for": "login"  // or "registration" or "reset_password"
}
```

#### 2. Registration with OTP

```http
POST /api/Auth/registration
Content-Type: application/json

{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password123",
    "otp": "123456"
}
```

#### 3. Login with OTP

```http
POST /api/Auth/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password123",
    "otp": "123456"
}
```

#### 4. Reset Password with OTP

```http
POST /api/Auth/reset-password
Content-Type: application/json

{
    "email": "user@example.com",
    "otp": "123456",
    "password": "NewSecurePassword123",
    "auth_type": "staff"
}
```

**Flow:**
1. User requests OTP with `"for": "reset_password"`
2. User receives OTP via email
3. User submits email, OTP, new password, and auth_type
4. Password is updated securely

### Authentication Guards

The application uses multiple guards:

- **staff**: For tenant users (default)
- **Dashboard**: For multi-tenant dashboard access

```php
// Protect route with staff guard
Route::middleware('auth:staff')->group(function() {
    Route::get('/profile', [ProfileController::class, 'show']);
});

// Protect route with Dashboard guard
Route::middleware('auth:Dashboard')->group(function() {
    Route::get('/tenants', [DashboardController::class, 'index']);
});
```

---

## Background Job Patterns

### Dispatching Jobs

```php
// Dispatch immediately
ProcessOrderJob::dispatch($order);

// Dispatch with delay
ProcessOrderJob::dispatch($order)->delay(now()->addMinutes(5));

// Dispatch to specific queue
ProcessOrderJob::dispatch($order)->onQueue('high-priority');

// Chain jobs
ProcessOrderJob::withChain([
    new SendOrderConfirmation($order),
    new NotifyWarehouse($order),
])->dispatch($order);
```

### Job Configuration

```php
class ProcessOrderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // Number of retry attempts
    public $tries = 3;

    // Timeout in seconds
    public $timeout = 120;

    // Backoff time between retries (in seconds)
    public $backoff = [10, 30, 60];

    // Maximum exceptions allowed before failing
    public $maxExceptions = 3;
}
```

### Running Queue Workers

```bash
# Start queue worker
composer queue

# Or manually
php artisan queue:work

# With specific queue
php artisan queue:work --queue=high-priority,default

# With memory limit
php artisan queue:work --memory=512
```

---

## External Service Integration

### HTTP Service Base Class

All external service clients extend `App\Core\Support\http`:

```php
class YourService extends \App\Core\Support\http
{
    protected $_timeout = 30;

    public function setbaseUrl(string|null $url = null): static
    {
        $this->baseUrl($this->config('url', 'https://api.example.com'));
        $this->withHeader('Authorization', 'Bearer ' . $this->config('api_key'));
        return $this;
    }

    public function getData(array $params)
    {
        $response = $this->get($this->config('endpoint'), $params);
        $this->LogResponse($response, static::class);
        return $response;
    }
}
```

### Using External Services

```php
use App\Integration\Services\PhoneMessage;

// Send SMS
$phoneService = new PhoneMessage();
$phoneService->sms('+1234567890', 'Your message here');
```

### Service Configuration

Add to `config/services.php`:

```php
'YourService' => [
    'url' => env('YOUR_SERVICE_URL'),
    'api_key' => env('YOUR_SERVICE_API_KEY'),
    'endpoint' => 'api/v1/data',
],
```

---

## Logging Strategies

### Available Log Channels

- **single**: Single file log
- **daily**: Daily rotating logs
- **stderr**: Output to stderr
- **Errors**: Error-only logs
- **Responses**: HTTP response logs
- **Response_Webhook**: Webhook response logs
- **op-log**: Operational logs (JSON format)
- **Teams-news**: Microsoft Teams notifications

### Using Log Channels

```php
use Illuminate\Support\Facades\Log;

// Log to specific channel
Log::channel('Errors')->error('Something went wrong', [
    'user_id' => $userId,
    'context' => $context,
]);

// Log to Teams
Log::channel('Teams-news')->info('Deployment completed', [
    'version' => '1.0.0',
    'environment' => 'production',
]);

// Log operation in JSON format
Log::channel('op-log')->info('User action', [
    'action' => 'product_created',
    'user_id' => auth()->id(),
    'product_id' => $product->id,
    'timestamp' => now(),
]);
```

### Structured Logging

```php
// Good: Structured logging
Log::info('Order created', [
    'order_id' => $order->id,
    'user_id' => $order->user_id,
    'total' => $order->total,
    'items_count' => $order->items->count(),
]);

// Avoid: Unstructured messages
Log::info("Order {$order->id} created by user {$order->user_id}");
```

---

## Best Practices

### 1. Always Use Dependency Injection

```php
// Good
public function __construct(
    protected ProductRepository $productRepository,
    protected OrderService $orderService
) {}

// Avoid
public function someMethod()
{
    $repository = new ProductRepository(); // Don't do this
}
```

### 2. Keep Controllers Thin

```php
// Good: Controller delegates to service
public function store(Request $request)
{
    $validated = $request->validate([...]);
    $product = $this->productService->create($validated);
    return $this->success($product);
}

// Avoid: Business logic in controller
public function store(Request $request)
{
    $product = Product::create($request->all());
    $product->calculate();
    $product->notify();
    // ... more business logic
}
```

### 3. Use Type Hints

```php
// Good
public function createOrder(array $data, User $user): Order
{
    // ...
}

// Avoid
public function createOrder($data, $user)
{
    // ...
}
```

### 4. Handle Exceptions Properly

```php
// Good
try {
    $this->externalService->call();
} catch (\Exception $e) {
    Log::channel('Errors')->error('External service failed', [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
    ]);
    throw new ServiceUnavailableException('Service temporarily unavailable');
}
```

### 5. Use Database Transactions

```php
use Illuminate\Support\Facades\DB;

DB::transaction(function () use ($orderData) {
    $order = Order::create($orderData);
    $this->updateInventory($order);
    $this->processPayment($order);
});
```

### 6. Validate Input

```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users',
    'age' => 'required|integer|min:18',
]);
```

### 7. Use Queues for Long Operations

```php
// Good: Process in background
ProcessLargeDataJob::dispatch($data);

// Avoid: Synchronous processing
$this->processBigData($data); // Blocks request
```

### 8. Rate Limit External APIs

```php
Route::post('/webhook', [WebhookController::class, 'handle'])
    ->middleware('ratelimiter:webhook,60,1'); // 60 requests per minute
```

---

## Additional Resources

- [Laravel Documentation](https://laravel.com/docs/12.x)
- [Stancl Tenancy Documentation](https://tenancyforlaravel.com/docs)
- [Spatie Permission Documentation](https://spatie.be/docs/laravel-permission)
- [Frontend API Reference](FRONTEND_API.md)
- [AI Assistant Guide](CLAUDE.md)
