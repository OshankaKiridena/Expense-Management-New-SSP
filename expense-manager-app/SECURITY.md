# Security Documentation

This document outlines the security practices, threat mitigations, and protocols implemented in the Expense Management application.

## Authentication & Authorization

### 1. User Authentication
*   **Web Authentication**: Web routes (`/admin`, `/user`) are protected using Laravel's built-in session-based authentication mechanism. Passwords are securely hashed using the `Bcrypt` algorithm (Cost factor: 12) before being stored in the database.
*   **API Authentication**: API endpoints (e.g., `/api/expenses`, `/api/categories`) are authenticated using **Laravel Sanctum**. Sanctum issues API tokens which must be passed as Bearer tokens in the `Authorization` header for all protected API requests.

### 2. Role-Based Access Control (RBAC)
*   **Admin Middleware**: A custom `admin` middleware ensures that only users with the `admin` role can access the `/admin/dashboard` and associated administrative actions. Attempting to access admin routes with a standard user account results in an immediate redirection and logout.
*   **User Isolation**: Standard users (`user` role) only have access to their specific dashboard (`/user/dashboard`) and cannot perform administrative CRUD operations on other users.

## Data Validation & Sanitization

*   **Form Requests**: All incoming API requests (e.g., `StoreExpenseRequest`, `UpdateExpenseRequest`) utilize Laravel's Form Requests to strictly validate input data types, required fields, and constraints (e.g., numeric values for amounts, max string lengths) before reaching the controller logic.
*   **Livewire Validation**: Livewire components (e.g., `AdminDashboard`) strictly validate input data (`$this->validate()`) before performing any database insertions or updates, preventing malformed data and mitigating SQL injection risks.
*   **Eloquent ORM**: The application exclusively uses Laravel's Eloquent ORM and Query Builder, which utilize PDO parameter binding behind the scenes. This inherently protects the application from **SQL Injection (SQLi)** attacks.

## Web Application Security

*   **Cross-Site Request Forgery (CSRF)**: All state-changing web routes (POST, PUT, DELETE) are automatically protected against CSRF attacks using Laravel's built-in CSRF token validation (`VerifyCsrfToken` middleware).
*   **Cross-Site Scripting (XSS)**: Laravel's Blade templating engine `{{ }}` automatically escapes all output data using `htmlspecialchars`, preventing XSS attacks when displaying user-generated content (e.g., expense descriptions or category names).
*   **Mass Assignment Protection**: Eloquent models explicitly define a `$fillable` property (e.g., `user_id`, `category_id`, `title`, `amount` in `Expense.php`) to whitelist attributes that can be mass-assigned, protecting against unauthorized data manipulation.

## Session Management

*   **Secure Sessions**: The application is configured to use secure, encrypted session cookies (when served over HTTPS).
*   **Regeneration**: Upon successful login, the session ID is explicitly regenerated (`session()->regenerate()`) to prevent **Session Fixation** attacks.

## Database & Infrastructure Security

*   **Environment Variables**: Sensitive configuration details (Database credentials, App Keys, API secrets) are stored exclusively in the `.env` file and are never committed to version control.
*   **Database Transactions**: Critical multi-step database operations (e.g., User creation) are wrapped in `DB::transaction()` to ensure atomicity. If any step fails, the transaction is rolled back, preventing orphaned records and maintaining database integrity.

## Testing & Vulnerability Management

*   It is recommended to run regular automated security tests using tools like Laravel Pint, PHPStan, and security vulnerability scanners on composer dependencies (e.g., `composer audit`).
*   Any newly discovered security vulnerabilities in the framework or dependencies should be patched immediately by running `composer update`.
