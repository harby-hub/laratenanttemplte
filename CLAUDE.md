# AI Assistant Instructions for Laravel Multi-Tenant Application

This document provides guidelines for AI assistants (like Claude) when working with this Laravel multi-tenant codebase.

---

## Project Overview

This is a **Laravel 12 multi-tenant SaaS application** with:
- Database-per-tenant architecture using Stancl/Tenancy
- OTP-based authentication
- Role & permission management (Spatie)
- Modular business logic structure
- External service integrations
- Background job processing

---

## Code Style & Conventions

### 1. Naming Conventions

**Classes:**
- Controllers: `ProductController`, `OrderController`
- Models: `Product`, `Order`, `User`
- Repositories: `ProductRepository`, `OrderRepository`
- Services: `ProductService`, `OrderService`
- Jobs: `ProcessOrderJob`, `SendEmailJob`
- Middleware: `CheckPermission`, `RateLimiter`

**Methods:**
- Use camelCase: `createProduct()`, `getAllUsers()`
- Be descriptive: `findProductsByCategory()` not `find()`

**Variables:**
- Use camelCase: `$productData`, `$userId`
- Be descriptive: `$activeUsers` not `$users1`

### 2. Code Formatting

This project uses a **custom PHP-CS-Fixer configuration** that deviates from PSR-12:

**Key Style Rules:**
```php
// Braces on same line
public function example() {
    if ( $condition ) {
        // Code here
    }
}

// Spaces inside parentheses
function call( $param1, $param2 ) {
    // Code here
}

// Binary operators with single space
$result = $a + $b;
$array = ['key' => 'value'];

// No trailing commas in arrays
$array = [
    'item1',
    'item2'  // No comma here
];
```

**Always run code formatter before committing:**
```bash
composer format
```

### 3. File Structure

**Controller Example:**
```php
<?php

namespace App\Products\Controllers;

use App\Core\Controllers\ApiController;
use App\Products\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends ApiController {

    public function __construct(
        protected ProductService $productService
    ) {}

    public function index( Request $request ) {
        $products = $this->productService->getAllProducts();
        return $this->success( $products );
    }
}
```

**Always:**
- Use strict types: `declare(strict_types=1);` (if needed)
- Type hint parameters and return types
- Use dependency injection
- Keep controllers thin

---

## Architecture Guidelines

### 1. Creating New Modules

When creating a new business module (e.g., "Products"):

```bash
# Create module structure
mkdir -p app/Products/{Controllers,Models,Repositories,Services,Jobs}

# Create files
touch app/Products/Controllers/ProductController.php
touch app/Products/Models/Product.php
touch app/Products/Repositories/ProductRepository.php
touch app/Products/Services/ProductService.php
```

### 2. Layer Responsibilities

**Controllers:**
- Handle HTTP requests/responses
- Validate input
- Call services
- Return formatted responses
- NO business logic

**Services:**
- Contain business logic
- Orchestrate between repositories
- Handle transactions
- Dispatch jobs
- NO direct database queries

**Repositories:**
- Handle database operations
- Encapsulate Eloquent queries
- Return models/collections
- NO business logic

**Jobs:**
- Handle asynchronous tasks
- Keep idempotent when possible
- Handle failures gracefully

### 3. Multi-Tenancy Awareness

**Always consider tenant context:**
```php
// Routes in routes/tenant.php automatically have tenant context
Route::get('/products', function() {
    // This query is automatically scoped to current tenant
    return Product::all();
});

// For central database operations
Route::middleware('without_tenant')->group(function() {
    // Access central database
});
```

**Testing tenant isolation:**
```php
// Initialize tenant context
tenancy()->initialize('tenant1');

// Perform operations
$products = Product::all(); // Only tenant1's products

// End tenant context
tenancy()->end();
```

---

## Common Tasks

### Creating a CRUD Resource

```php
// 1. Model
class Product extends BaseModel {
    protected $fillable = ['name', 'price', 'description'];
}

// 2. Repository
class ProductRepository extends BaseRepository {
    public function __construct() {
        parent::__construct( new Product() );
    }
}

// 3. Service
class ProductService {
    public function __construct(
        protected ProductRepository $repository
    ) {}

    public function create( array $data ): Product {
        return $this->repository->create( $data );
    }
}

// 4. Controller
class ProductController extends ApiController {
    public function store( Request $request ) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0'
        ]);

        $product = $this->productService->create( $validated );
        return $this->success( $product, 'Product created', 201 );
    }
}

// 5. Route (routes/tenant.php)
Route::middleware('auth:staff')->group(function() {
    Route::apiResource('products', ProductController::class);
});
```

### Creating a Background Job

```php
class ProcessOrderJob implements ShouldQueue {
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 120;

    public function __construct(
        public Order $order
    ) {}

    public function handle( OrderService $orderService ): void {
        $orderService->processOrder( $this->order );
    }

    public function failed( \Throwable $exception ): void {
        Log::channel('Errors')->error('Job failed', [
            'order_id' => $this->order->id,
            'error' => $exception->getMessage()
        ]);
    }
}

// Dispatch the job
ProcessOrderJob::dispatch( $order );
```

### Adding External Service Integration

```php
// 1. Create service class
class YourService extends \App\Core\Support\http {

    public function setbaseUrl( string|null $url = null ) : static {
        $this->baseUrl( $this->config('url') );
        $this->withHeader('API-Key', $this->config('api_key'));
        return $this;
    }

    public function getData( array $params ) {
        $response = $this->get( $this->config('endpoint'), $params );
        $this->LogResponse( $response, static::class );
        return $response;
    }
}

// 2. Add to config/services.php
'YourService' => [
    'url' => env('YOUR_SERVICE_URL'),
    'api_key' => env('YOUR_SERVICE_API_KEY'),
    'endpoint' => 'api/v1/data'
]

// 3. Use in code
$service = new YourService();
$data = $service->getData(['param' => 'value']);
```

---

## Response Patterns

### Success Response

```php
return $this->success( $data, 'Success message', 200 );
```

### Error Response

```php
return $this->error( 'Error message', 400 );
```

### Validation Error

```php
$validated = $request->validate([
    'email' => 'required|email',
    'name' => 'required|string|max:255'
]);
// Laravel automatically returns 422 with validation errors
```

---

## Database Guidelines

### Migrations

**Central migrations** (in `database/migrations/`):
- Tenants table
- Domains table
- System-wide tables

**Tenant migrations** (in `database/migrations/tenant/`):
- User table
- Permission tables
- Business data tables

### Running Migrations

```bash
# Central migrations
php artisan migrate

# Tenant migrations (all tenants)
php artisan tenants:migrate

# Tenant migrations (specific tenant)
php artisan tenants:migrate --tenants=tenant1
```

---

## Testing Guidelines

### Writing Tests

```php
use Tests\TestCase;
use App\Products\Models\Product;

class ProductTest extends TestCase {

    public function test_can_create_product() {
        $data = [
            'name' => 'Test Product',
            'price' => 99.99
        ];

        $response = $this->postJson('/api/products', $data);

        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Product created'
                 ]);
    }

    public function test_tenant_isolation() {
        $tenant1 = Tenant::create(['id' => 'tenant1']);
        $tenant2 = Tenant::create(['id' => 'tenant2']);

        tenancy()->initialize('tenant1');
        $product1 = Product::create(['name' => 'Product 1']);

        tenancy()->initialize('tenant2');
        $product2 = Product::create(['name' => 'Product 2']);

        // Verify isolation
        $this->assertCount(1, Product::all());
    }
}
```

### Running Tests

```bash
composer test
```

---

## Logging Guidelines

### Use Appropriate Log Channels

```php
// Error logging
Log::channel('Errors')->error('Error occurred', ['context' => $data]);

// HTTP response logging
Log::channel('Responses')->info('API response', ['response' => $response]);

// Operational logging (JSON format)
Log::channel('op-log')->info('User action', [
    'action' => 'product_created',
    'user_id' => auth()->id(),
    'product_id' => $product->id
]);

// Teams notification
Log::channel('Teams-news')->info('Deployment', [
    'version' => '1.0.0',
    'environment' => 'production'
]);
```

### Structured Logging

```php
// Good: Structured
Log::info('Order created', [
    'order_id' => $order->id,
    'user_id' => $order->user_id,
    'total' => $order->total
]);

// Avoid: Unstructured
Log::info("Order {$order->id} created");
```

---

## Security Considerations

### Always:
1. Validate all input
2. Use parameterized queries (Eloquent does this)
3. Check permissions with middleware
4. Rate limit sensitive endpoints
5. Hash passwords (Laravel does this automatically)
6. Use CSRF protection for web routes
7. Sanitize output for XSS prevention

### Permission Checking

```php
// In routes
Route::middleware('permission:create_products')->group(function() {
    Route::post('/products', [ProductController::class, 'store']);
});

// In code
if ( auth()->user()->can('create_products') ) {
    // Allow action
}
```

---

## Common Mistakes to Avoid

### ❌ Don't:
```php
// Business logic in controller
public function store( Request $request ) {
    $product = Product::create( $request->all() );
    $product->calculatePrice();
    Mail::send(...);
    // Too much logic here!
}

// Direct model usage in controller
$users = User::where('active', true)->get();

// Not using type hints
public function create( $data ) {
    // What type is $data?
}

// Forgetting tenant context
Product::all(); // Might return wrong tenant's data
```

### ✅ Do:
```php
// Delegate to service
public function store( Request $request ) {
    $validated = $request->validate([...]);
    $product = $this->productService->create( $validated );
    return $this->success( $product );
}

// Use repository
$users = $this->userRepository->findActive();

// Use type hints
public function create( array $data ) : Product {
    // Clear types
}

// Be tenant-aware
// Routes in tenant.php automatically have context
```

---

## Useful Commands

```bash
# Development
composer dev              # Start dev server with queue
composer queue            # Start queue worker only

# Code Quality
composer format           # Format code
composer format-check     # Check formatting
composer test             # Run tests

# Database
php artisan migrate                      # Run migrations
php artisan tenants:migrate              # Run tenant migrations
php artisan db:seed                      # Seed database

# Tenancy
php artisan tenants:list                 # List all tenants
php artisan tenants:migrate --tenants=X  # Migrate specific tenant

# Cache
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

---

## When Working on This Project

### Before Making Changes:
1. Read relevant documentation (DOCUMENTATION.md, FRONTEND_API.md)
2. Understand the module structure
3. Check existing patterns in similar modules
4. Consider tenant isolation

### When Writing Code:
1. Follow the established patterns
2. Use dependency injection
3. Keep layers separated
4. Add type hints
5. Write descriptive names
6. Add comments for complex logic

### After Writing Code:
1. Run `composer format` to format code
2. Run `composer test` to ensure tests pass
3. Test tenant isolation if applicable
4. Update documentation if needed
5. Check error handling
6. Verify logging is appropriate

### When Stuck:
1. Check DOCUMENTATION.md for patterns
2. Look at similar existing modules
3. Check Laravel 12 documentation
4. Check Stancl Tenancy documentation
5. Ask the development team

---

## Additional Resources

- [Project Documentation](DOCUMENTATION.md)
- [Frontend API Reference](FRONTEND_API.md)
- [Laravel 12 Documentation](https://laravel.com/docs/12.x)
- [Stancl Tenancy Documentation](https://tenancyforlaravel.com/docs)
- [Spatie Permission Documentation](https://spatie.be/docs/laravel-permission)

---

## Notes for AI Assistants

- This project values **code consistency** over personal preferences
- Always match the existing code style (spaces in parentheses, braces placement, etc.)
- The project uses a **custom formatter** - don't suggest PSR-12 strict compliance
- **Multi-tenancy is critical** - always consider tenant isolation
- **Performance matters** - use queues for long operations
- **Type safety is important** - always use type hints
- When in doubt, look at existing code in the same module type

Good luck! 🚀
