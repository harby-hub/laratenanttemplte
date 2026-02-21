# Frontend API Documentation

Complete API reference for frontend integration with the Laravel Multi-Tenant Application.

## Table of Contents

1. [Base Configuration](#base-configuration)
2. [Authentication APIs](#authentication-apis)
3. [Error Handling](#error-handling)
4. [Rate Limiting](#rate-limiting)
5. [Response Format](#response-format)

---

## Base Configuration

### Base URLs

```
Tenant API: https://{tenant-domain}/api
Dashboard API: https://dashboard.yourdomain.com/api/Dashboard
Webhooks: https://yourdomain.com/webhook
```

### Headers

All API requests should include:

```http
Content-Type: application/json
Accept: application/json
Authorization: Bearer {token}  # For authenticated requests
```

---

## Authentication APIs

### 1. Send OTP

Send OTP to user's email for login or registration.

**Endpoint:** `POST /api/Auth/SendOtp`

**Request Body:**
```json
{
    "email": "user@example.com",
    "for": "login"  // or "registration" or "reset_password"
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "OTP sent successfully",
    "data": {
        "expires_in": 300  // seconds
    }
}
```

**Error Response (422):**
```json
{
    "success": false,
    "message": "Validation error",
    "errors": {
        "email": ["The email field is required."]
    }
}
```

**Rate Limit:** 5 requests per 15 minutes per email

---

### 2. User Registration

Register a new user account with OTP verification.

**Endpoint:** `POST /api/Auth/registration`

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "SecurePassword123!",
    "password_confirmation": "SecurePassword123!",
    "otp": "123456"
}
```

**Success Response (201):**
```json
{
    "success": true,
    "message": "Registration successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "user@example.com",
            "created_at": "2024-01-01T12:00:00.000000Z"
        },
        "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
        "token_type": "Bearer",
        "expires_in": 3600
    }
}
```

**Error Response (422):**
```json
{
    "success": false,
    "message": "Invalid OTP or OTP expired",
    "errors": {
        "otp": ["Invalid or expired OTP"]
    }
}
```

**Validation Rules:**
- `name`: required, string, max 255 characters
- `email`: required, valid email, unique
- `password`: required, min 8 characters, confirmed
- `otp`: required, 6 digits

**Rate Limit:** 1 request per 15 minutes per email

---

### 3. User Login

Login with email, password and OTP.

**Endpoint:** `POST /api/Auth/login`

**Request Body:**
```json
{
    "email": "user@example.com",
    "password": "SecurePassword123!",
    "otp": "123456"
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "user@example.com",
            "created_at": "2024-01-01T12:00:00.000000Z"
        },
        "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
        "token_type": "Bearer",
        "expires_in": 3600
    }
}
```

**Error Response (401):**
```json
{
    "success": false,
    "message": "Invalid credentials"
}
```

**Validation Rules:**
- `email`: required, valid email
- `password`: required
- `otp`: required, 6 digits

---

### 4. Reset Password

Reset user password using OTP verification.

**Endpoint:** `POST /api/Auth/reset-password`

**Request Body:**
```json
{
    "email": "user@example.com",
    "otp": "123456",
    "password": "NewSecurePassword123!",
    "auth_type": "staff"
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Password reset successfully"
}
```

**Error Response (422):**
```json
{
    "success": false,
    "message": "Invalid OTP or OTP expired",
    "errors": {
        "otp": ["Invalid or expired OTP"]
    }
}
```

**Validation Rules:**
- `email`: required, valid email
- `otp`: required, 6 digits
- `password`: required, min 8 characters
- `auth_type`: required, valid auth type (e.g., "staff")

**Usage Flow:**
1. User requests OTP by calling `POST /api/Auth/SendOtp` with `"for": "reset_password"`
2. User receives OTP via email
3. User submits email, OTP, new password, and auth_type to reset password
4. Password is updated and user can login with new password

---

### 5. Get Current User

Get authenticated user information.

**Endpoint:** `GET /api/Auth/me`

**Headers:**
```http
Authorization: Bearer {token}
```

**Success Response (200):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "roles": ["admin"],
        "permissions": ["view_products", "create_products"],
        "created_at": "2024-01-01T12:00:00.000000Z",
        "updated_at": "2024-01-02T14:30:00.000000Z"
    }
}
```

**Error Response (401):**
```json
{
    "success": false,
    "message": "Unauthenticated"
}
```

---

### 6. Update User Profile

Update authenticated user's profile information.

**Endpoint:** `POST /api/Auth/update`

**Headers:**
```http
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "name": "John Updated",
    "email": "newemail@example.com",
    "password": "NewPassword123!",
    "password_confirmation": "NewPassword123!",
    "current_password": "SecurePassword123!"
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Profile updated successfully",
    "data": {
        "id": 1,
        "name": "John Updated",
        "email": "newemail@example.com",
        "updated_at": "2024-01-02T14:30:00.000000Z"
    }
}
```

**Validation Rules:**
- `name`: optional, string, max 255 characters
- `email`: optional, valid email, unique
- `password`: optional, min 8 characters, confirmed
- `current_password`: required if changing password

---

### 7. Logout

Logout and invalidate the current token.

**Endpoint:** `POST /api/Auth/logout`

**Headers:**
```http
Authorization: Bearer {token}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Logged out successfully"
}
```

---

## Dashboard APIs

### Get All Tenants

Get list of all tenants (Dashboard admin only).

**Endpoint:** `GET /api/Dashboard/Tenants`

**Headers:**
```http
Authorization: Bearer {dashboard_token}
```

**Success Response (200):**
```json
{
    "success": true,
    "data": [
        {
            "id": "tenant1",
            "data": {
                "name": "Company One",
                "email": "admin@company1.com"
            },
            "domains": [
                {
                    "domain": "company1.yourdomain.com",
                    "tenant_id": "tenant1"
                }
            ],
            "created_at": "2024-01-01T12:00:00.000000Z"
        }
    ]
}
```

---

## Error Handling

### Standard Error Response Format

```json
{
    "success": false,
    "message": "Error message here",
    "errors": {
        "field_name": ["Error detail"]
    }
}
```

### HTTP Status Codes

- `200 OK` - Request successful
- `201 Created` - Resource created successfully
- `400 Bad Request` - Invalid request data
- `401 Unauthorized` - Authentication required or failed
- `403 Forbidden` - Insufficient permissions
- `404 Not Found` - Resource not found
- `422 Unprocessable Entity` - Validation error
- `429 Too Many Requests` - Rate limit exceeded
- `500 Internal Server Error` - Server error

### Common Error Codes

```javascript
// Authentication errors
{
    "success": false,
    "message": "Unauthenticated",
    "code": "UNAUTHENTICATED"
}

// Permission errors
{
    "success": false,
    "message": "Insufficient permissions",
    "code": "FORBIDDEN"
}

// Validation errors
{
    "success": false,
    "message": "Validation failed",
    "code": "VALIDATION_ERROR",
    "errors": {
        "email": ["The email field is required."]
    }
}

// Rate limit errors
{
    "success": false,
    "message": "Too many requests",
    "code": "RATE_LIMIT_EXCEEDED",
    "retry_after": 60  // seconds
}
```

---

## Rate Limiting

### Rate Limit Headers

All responses include rate limit information:

```http
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
X-RateLimit-Reset: 1640000000
```

### Rate Limits by Endpoint

| Endpoint | Limit |
|----------|-------|
| `POST /api/Auth/SendOtp` | 5 per 15 minutes |
| `POST /api/Auth/registration` | 1 per 15 minutes |
| `POST /api/Auth/login` | 10 per 1 minute |
| `POST /api/Auth/reset-password` | Protected by OTP middleware |
| Other authenticated endpoints | 60 per 1 minute |
| Public endpoints | 30 per 1 minute |

### Handling Rate Limits

When rate limit is exceeded:

```json
{
    "success": false,
    "message": "Too many requests. Please try again later.",
    "retry_after": 60
}
```

**Frontend Implementation Example:**

```javascript
async function apiRequest(endpoint, options) {
    try {
        const response = await fetch(endpoint, options);

        if (response.status === 429) {
            const data = await response.json();
            const retryAfter = data.retry_after || 60;

            // Show user-friendly message
            showError(`Please wait ${retryAfter} seconds before trying again`);

            // Optional: Auto-retry after delay
            await new Promise(resolve => setTimeout(resolve, retryAfter * 1000));
            return apiRequest(endpoint, options);
        }

        return response.json();
    } catch (error) {
        console.error('API request failed:', error);
        throw error;
    }
}
```

---

## Response Format

### Success Response

All successful responses follow this format:

```json
{
    "success": true,
    "message": "Operation successful",
    "data": {
        // Response data here
    }
}
```

### Paginated Response

For list endpoints with pagination:

```json
{
    "success": true,
    "data": [
        // Items array
    ],
    "meta": {
        "current_page": 1,
        "last_page": 10,
        "per_page": 15,
        "total": 150,
        "from": 1,
        "to": 15
    },
    "links": {
        "first": "https://api.example.com/items?page=1",
        "last": "https://api.example.com/items?page=10",
        "prev": null,
        "next": "https://api.example.com/items?page=2"
    }
}
```

---

## Frontend Integration Examples

### JavaScript/Fetch Example

```javascript
class ApiClient {
    constructor(baseUrl, token = null) {
        this.baseUrl = baseUrl;
        this.token = token;
    }

    async request(endpoint, options = {}) {
        const url = `${this.baseUrl}${endpoint}`;
        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            ...(this.token && { 'Authorization': `Bearer ${this.token}` }),
            ...options.headers
        };

        const response = await fetch(url, {
            ...options,
            headers
        });

        if (!response.ok) {
            const error = await response.json();
            throw new Error(error.message || 'Request failed');
        }

        return response.json();
    }

    async login(email, password, otp) {
        const data = await this.request('/Auth/login', {
            method: 'POST',
            body: JSON.stringify({ email, password, otp })
        });

        this.token = data.data.token;
        localStorage.setItem('auth_token', this.token);

        return data;
    }

    async getCurrentUser() {
        return this.request('/Auth/me');
    }

    async logout() {
        const result = await this.request('/Auth/logout', {
            method: 'POST'
        });

        this.token = null;
        localStorage.removeItem('auth_token');

        return result;
    }
}

// Usage
const api = new ApiClient('https://tenant1.yourdomain.com/api');

try {
    await api.login('user@example.com', 'password', '123456');
    const user = await api.getCurrentUser();
    console.log('Logged in user:', user);
} catch (error) {
    console.error('Login failed:', error.message);
}
```

### Axios Example

```javascript
import axios from 'axios';

const apiClient = axios.create({
    baseURL: 'https://tenant1.yourdomain.com/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    }
});

// Request interceptor
apiClient.interceptors.request.use(
    config => {
        const token = localStorage.getItem('auth_token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    error => Promise.reject(error)
);

// Response interceptor
apiClient.interceptors.response.use(
    response => response.data,
    error => {
        if (error.response?.status === 401) {
            // Handle unauthorized
            localStorage.removeItem('auth_token');
            window.location.href = '/login';
        }

        if (error.response?.status === 429) {
            // Handle rate limit
            const retryAfter = error.response.data.retry_after || 60;
            console.warn(`Rate limited. Retry after ${retryAfter} seconds`);
        }

        return Promise.reject(error.response?.data || error);
    }
);

// API methods
export const authApi = {
    sendOtp: (email, type) =>
        apiClient.post('/Auth/SendOtp', { email, type }),

    register: (data) =>
        apiClient.post('/Auth/registration', data),

    login: (email, password, otp) =>
        apiClient.post('/Auth/login', { email, password, otp }),

    resetPassword: (email, otp, password, auth_type = 'staff') =>
        apiClient.post('/Auth/reset-password', { email, otp, password, auth_type }),

    getCurrentUser: () =>
        apiClient.get('/Auth/me'),

    updateProfile: (data) =>
        apiClient.post('/Auth/update', data),

    logout: () =>
        apiClient.post('/Auth/logout')
};
```

### React Hook Example

```javascript
import { useState, useEffect } from 'react';
import { authApi } from './api';

export function useAuth() {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    useEffect(() => {
        loadUser();
    }, []);

    async function loadUser() {
        try {
            const token = localStorage.getItem('auth_token');
            if (token) {
                const response = await authApi.getCurrentUser();
                setUser(response.data);
            }
        } catch (err) {
            setError(err.message);
        } finally {
            setLoading(false);
        }
    }

    async function login(email, password, otp) {
        try {
            setLoading(true);
            const response = await authApi.login(email, password, otp);
            localStorage.setItem('auth_token', response.data.token);
            setUser(response.data.user);
            return response;
        } catch (err) {
            setError(err.message);
            throw err;
        } finally {
            setLoading(false);
        }
    }

    async function logout() {
        try {
            await authApi.logout();
            localStorage.removeItem('auth_token');
            setUser(null);
        } catch (err) {
            setError(err.message);
        }
    }

    return {
        user,
        loading,
        error,
        login,
        logout,
        isAuthenticated: !!user
    };
}
```

---

## WebSocket/Real-time (Future Feature)

This section will be updated when real-time features are implemented.

---

## Additional Resources

- [Complete Documentation](DOCUMENTATION.md)
- [API Testing Collection](postman_collection.json) *(coming soon)*
- [GraphQL Schema](schema.graphql) *(if applicable)*

For questions or issues, please contact the development team.
