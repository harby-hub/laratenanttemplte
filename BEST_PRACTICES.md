# Best Practices & Coding Standards

## Table of Contents

1. [Controller Rules](#controller-rules)
2. [Form Request Rules](#form-request-rules)
3. [Authorization Rules](#authorization-rules)
4. [Repository Pattern](#repository-pattern)
5. [Code Organization](#code-organization)

---

## Controller Rules

### ❌ NEVER Do This in Controllers

```php
// ❌ DON'T validate in controller
public function update(Model $Staff, Request $Request) {
    $Request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
    ]);
    // ...
}

// ❌ DON'T check permissions in controller
public function update(Model $Staff, Request $Request) {
    if (!auth()->user()->can('edit_staff')) {
        abort(403);
    }
    // ...
}

// ❌ DON'T check role hierarchy in controller
public function changeRole(Model $Staff, Request $Request) {
    if (!RoleHierarchy::canModifyUser($currentUser, $Staff)) {
        abort(403, 'Permission denied');
    }
    // ...
}

// ❌ DON'T use $Request->get() for user input
$email = $Request->get('email'); // WRONG!
```

### ✅ ALWAYS Do This in Controllers

```php
// ✅ Use Form Requests with type-hinting
public function update(Model $Staff, UpdateStaffRequest $Request): Resource {
    return Resource::make($this->repo->update($Staff, $Request->validated()));
}

// ✅ Keep controllers thin - single line for business logic
public function store(CreateStaffRequest $Request): Resource {
    return Resource::make($this->repo->create($Request->validated()));
}

// ✅ Use validated() to get data
$data = $Request->validated();
$email = $Request->validated('email');
```

### 📏 Controller Size Guidelines

- **Maximum lines per method**: 3-5 lines
- **Maximum methods per controller**: 10 methods
- **If controller exceeds 100 lines**: Consider splitting into multiple controllers

---

## Form Request Rules

### ✅ All Validation MUST Be in Form Requests

```php
class UpdateStaffRequest extends FormRequest
{
    public function rules(): array {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:staff,email,' . $this->route('Staff')->id],
            'phone' => ['nullable', 'string', 'max:20'],
        ];
    }
}
```

### ✅ All Authorization MUST Be in Form Requests

```php
class UpdateStaffRequest extends FormRequest
{
    public function authorize(): bool {
        $currentUser = $this->user('staff')->load('roles');
        $targetStaff = $this->route('Staff');

        // User can always update their own profile
        if ($currentUser->id === $targetStaff->id) {
            return true;
        }

        // Check hierarchy permissions
        if (!RoleHierarchy::canModifyUser($currentUser, $targetStaff)) {
            RoleHierarchy::logViolationAttempt($currentUser, 'update_staff', [
                'target_staff_id' => $targetStaff->id,
            ]);
            return false;
        }

        return true;
    }

    protected function failedAuthorization() {
        abort(403, 'You do not have permission to modify this user.');
    }
}
```

### 📁 Form Request Organization

```
app/[Module]/Requests/[Resource]/
├── Create.php      # Validation + Authorization for creating
├── Update.php      # Validation + Authorization for updating
├── Delete.php      # Authorization for deleting
├── ChangeRole.php  # Validation + Authorization for specific action
└── ...
```

---

## Authorization Rules

### 🚨 CRITICAL RULES

1. **NEVER check permissions in Controllers**
   - ❌ `if (!$user->can('edit'))` in controller
   - ✅ `authorize()` method in Form Request

2. **NEVER check roles in Controllers**
   - ❌ `if (!$user->hasRole('Admin'))` in controller
   - ✅ `authorize()` method in Form Request

3. **NEVER check hierarchy in Controllers**
   - ❌ `if (!RoleHierarchy::canModify())` in controller
   - ✅ `authorize()` method in Form Request

### ✅ Authorization Layers

```
Request Flow:
1. Middleware → permission:view_team
2. Form Request → authorize() method
3. Controller → business logic only
```

### 📝 Example: Complete Authorization Flow

```php
// 1. Route with middleware
Route::patch('Staff/{Staff}', [StaffController::class, 'update'])
    ->middleware('permission:edit_staff');

// 2. Form Request with authorization
class UpdateStaffRequest extends FormRequest {
    public function authorize(): bool {
        // Check hierarchy permissions
        return RoleHierarchy::canModifyUser(
            $this->user('staff'),
            $this->route('Staff')
        );
    }
}

// 3. Controller - NO authorization checks
class StaffController extends Controller {
    public function update(Model $Staff, UpdateStaffRequest $Request): Resource {
        return Resource::make($this->repo->update($Staff, $Request->validated()));
    }
}
```

---

## Repository Pattern

### ✅ All Database Logic in Repositories

```php
// ❌ DON'T do this in Controller
public function store(Request $Request) {
    $staff = Staff::create($Request->validated());
    $staff->roles()->attach($Request->input('role'));
    Mail::to($staff->email)->send(new WelcomeEmail($staff));
    return $staff;
}

// ✅ DO this instead
public function store(CreateStaffRequest $Request): Resource {
    return Resource::make($this->repo->create($Request->validated()));
}

// Repository handles all complexity
class StaffRepository {
    public function create(array $data): Staff {
        return DB::transaction(function() use ($data) {
            $staff = Staff::create($data);
            $staff->roles()->attach($data['role']);
            Mail::to($staff->email)->send(new WelcomeEmail($staff));
            return $staff;
        });
    }
}
```

---

## Code Organization

### 📂 Module Structure

```
app/[Module]/
├── Controllers/        # Thin controllers - orchestration only
├── Requests/          # All validation + authorization
│   └── [Resource]/
│       ├── Create.php
│       ├── Update.php
│       └── Delete.php
├── Repositories/      # All database logic
├── Services/          # Complex business logic
├── Resources/         # API responses
├── Models/            # Eloquent models
└── Mail/              # Email notifications
```

### 🎯 Single Responsibility

Each component has ONE job:

| Component | Responsibility | What NOT to do |
|-----------|---------------|----------------|
| **Controller** | Route requests to repositories | ❌ Validation, Authorization, DB queries |
| **Form Request** | Validate + Authorize | ❌ Business logic, DB queries |
| **Repository** | Database operations | ❌ Validation, Authorization |
| **Service** | Complex business logic | ❌ Direct DB access |
| **Model** | Data structure + relationships | ❌ Business logic |

### 📏 Code Quality Metrics

- **Controller method**: Max 5 lines
- **Form Request rules**: Clear and concise
- **Repository method**: Single transaction
- **Service method**: Max 50 lines

---

## Quick Reference Card

### ✅ DO

- ✅ Use Form Requests for ALL validation
- ✅ Use Form Requests for ALL authorization
- ✅ Use `$Request->validated()` to get data
- ✅ Keep controllers thin (1-3 lines per method)
- ✅ Put complex logic in Services
- ✅ Put DB operations in Repositories
- ✅ Document your Form Requests

### ❌ DON'T

- ❌ Validate in controllers with `$Request->validate()`
- ❌ Check permissions in controllers
- ❌ Check roles in controllers
- ❌ Use `$Request->get()` for user input
- ❌ Put business logic in controllers
- ❌ Query database directly in controllers
- ❌ Mix concerns between layers

---

## Checklist Before Committing

- [ ] No validation in controllers
- [ ] No authorization in controllers
- [ ] All Form Requests have `rules()` method
- [ ] All Form Requests have `authorize()` if needed
- [ ] Controllers use type-hinted Form Requests
- [ ] Controllers use `validated()` not `get()`
- [ ] Each controller method is 1-5 lines
- [ ] Complex logic is in Services/Repositories
- [ ] Code follows Single Responsibility Principle

---

**Remember**: Clean code is not about being clever, it's about being clear and maintainable!
