# Coding Guidelines - Error Handling & Traits

## Error Handling Convention

### 1. Validation Exceptions
- **DO NOT** use `abort()` for validation or permission errors
- **USE** `\Illuminate\Validation\ValidationException::withMessages()` instead

```php
// ❌ Wrong
abort(403, 'You do not have permission to access this resource.');

// ✅ Correct
throw \Illuminate\Validation\ValidationException::withMessages([
    'permission' => ['You do not have permission to access this resource.']
]);
```

### 2. Authentication Exceptions
- **DO NOT** use `abort(401)` or create `AuthenticationException` directly
- **USE** the `Result` trait's `Unauthenticated()` method

```php
// ❌ Wrong
abort(401, 'Unauthenticated.');
throw new \Illuminate\Auth\AuthenticationException('Unauthenticated.');

// ✅ Correct
throw $this->Unauthenticated();
```

## Trait Usage Convention

### Result Trait
When using the `Result` trait, always use the full namespace inline:

```php
// ❌ Wrong
use \App\Core\Helpers\Result;

class MyClass {
    use Result;
}

// ✅ Correct
class MyClass {
    use \App\Core\Helpers\Result;
}
```

### Benefits of This Approach
1. **Clarity**: Makes it immediately clear where the trait comes from
2. **Consistency**: Maintains a uniform coding style across the application
3. **IDE Support**: Better IDE autocomplete and navigation
4. **Refactoring**: Easier to refactor and find usages

## Example Implementation

### Middleware Example
```php
<?php

namespace App\Management\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanAccessTeamManagement {
    use \App\Core\Helpers\Result;

    public function handle(Request $request, Closure $next): Response {
        $user = $request->user('staff');

        if (!$user) {
            throw $this->Unauthenticated();
        }

        if (!$this->hasPermission($user)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'access' => ['Access denied. Only authorized roles can access this resource.']
            ]);
        }

        return $next($request);
    }
}
```

### Repository Example
```php
<?php

namespace App\Roles\Repositories;

use App\Roles\Models\Role as Model;
use Illuminate\Database\Eloquent\Builder;

class Role extends \App\Core\Repositories\Repository {
    use \App\Core\Helpers\Result;

    public function delete(Model $role): void {
        if ($role->is_preset) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'role' => ['Preset roles cannot be deleted.']
            ]);
        }

        $role->delete();
    }
}
```

## Summary of Changes Made

All `abort()` calls and direct `AuthenticationException` instantiations have been replaced across the application:

1. **Authentication errors**: Use `$this->Unauthenticated()` from Result trait
2. **Validation/Permission errors**: Use `ValidationException::withMessages()`
3. **Trait usage**: All `use Result;` changed to `use \App\Core\Helpers\Result;`

### Files Updated
- `app/Management/Middleware/EnsureCanAccessTeamManagement.php`
- `app/Management/Repositories/Staff.php`
- `app/Management/Controllers/Staff.php`
- `app/Management/Requests/Staff/Update.php`
- `app/Roles/Repositories/Role.php`
- `app/Core/Middleware/ML.php`
- `app/Core/Middleware/Plugins.php`
- `app/Auth/Repositories/Auth.php`