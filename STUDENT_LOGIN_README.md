# Student Login System - Setup and Testing Guide

## Overview
Production-ready Student Login system for Laravel with bilingual support (English/Arabic), role-based access, rate limiting, and comprehensive security features.

## Files Created

### Backend
1. **Controller**: `app/Http/Controllers/Auth/StudentLoginController.php`
   - `showLoginForm()` - Display login page
   - `login()` - Authenticate student
   - `logout()` - Log out student

2. **Form Request**: `app/Http/Requests/StudentLoginRequest.php`
   - Server-side validation for login form
   - Custom error messages

3. **Middleware**: `app/Http/Middleware/EnsureStudentRole.php`
   - Protect student-only routes
   - Verify 'student' role

4. **Routes**: Already configured in `routes/web.php`
   - `GET /student/login` - Login form
   - `POST /student/login` - Process login (throttled: 5 attempts/minute)
   - `POST /student/logout` - Logout

### Frontend
5. **Login View**: `resources/views/auth/student/login.blade.php`
   - Tailwind CSS responsive design
   - RTL support for Arabic
   - Accessible form with ARIA attributes
   - Session flash messages
   - Social login placeholders (UI only)

6. **Dashboard View**: `resources/views/student/dashboard.blade.php`
   - Protected student dashboard
   - Display student info (ID, GPA, status)

### Localization
7. **English**: `lang/en/auth.php`
8. **Arabic**: `lang/ar/auth.php`
   - All student login labels and messages
   - Validation error messages

### Testing
9. **Feature Tests**: `tests/Feature/StudentLoginTest.php`
   - 22 comprehensive test cases
   - Login success/failure scenarios
   - Role verification
   - Rate limiting
   - Localization

### Seeding
10. **Test Seeder**: `database/seeders/TestStudentSeeder.php`
    - Creates 3 test student users

## Installation & Setup

### 1. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Build frontend assets
npm run build
```

### 2. Environment Configuration
Ensure your `.env` file has correct database settings:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
```

### 3. Database Setup
```bash
# Run migrations
php artisan migrate

# Seed roles and permissions
php artisan db:seed --class=RoleAndPermissionSeeder

# Seed test student users
php artisan db:seed --class=TestStudentSeeder
```

### 4. Register Middleware
Add to `bootstrap/app.php` or `app/Http/Kernel.php`:
```php
protected $middlewareAliases = [
    // ... existing middleware
    'student' => \App\Http\Middleware\EnsureStudentRole::class,
];
```

### 5. Configure Localization
In `app/Http/Middleware/SetLocale.php` or `app/Providers/AppServiceProvider.php`:
```php
public function boot()
{
    // Set locale from session
    if (session()->has('locale')) {
        app()->setLocale(session('locale'));
    }
}
```

## Running the Application

### Start Development Server
```bash
# Start Laravel server
php artisan serve

# In another terminal, start Vite (if using hot reload)
npm run dev
```

### Access Points
- **Student Login**: http://localhost:8000/student/login
- **Student Dashboard**: http://localhost:8000/student/dashboard (after login)
- **Home**: http://localhost:8000/

### Test Credentials
```
Email: student1@university.edu
Password: password
Student ID: 2024001

Email: student2@university.edu
Password: password
Student ID: 2024002

Email: student3@university.edu
Password: password
Student ID: 2023050
```

## Running Tests

### Run All Tests
```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/StudentLoginTest.php

# Run with coverage
php artisan test --coverage

# Run specific test method
php artisan test --filter test_successful_login_redirects_to_student_dashboard
```

### Test Coverage
The test suite includes:
- ✓ Login page accessibility (200 status)
- ✓ Form display and content
- ✓ Successful login with email
- ✓ Successful login with student ID
- ✓ Role verification (blocks non-students)
- ✓ Invalid credentials handling
- ✓ Rate limiting (5 attempts per minute)
- ✓ Validation errors
- ✓ Remember me functionality
- ✓ Logout functionality
- ✓ Dashboard access control
- ✓ CSRF protection
- ✓ Localization (EN/AR)
- ✓ Session management

## Features

### Security
- ✅ CSRF protection enabled
- ✅ Password hashing (bcrypt)
- ✅ Rate limiting (throttle:5,1)
- ✅ Session regeneration after login
- ✅ Role-based access control
- ✅ XSS protection (escaped outputs)

### UX
- ✅ Responsive design (mobile-friendly)
- ✅ RTL support for Arabic
- ✅ Accessible forms (ARIA attributes)
- ✅ Inline validation errors
- ✅ Session flash messages
- ✅ Focus states and transitions
- ✅ Loading states

### Functionality
- ✅ Login via email OR student ID
- ✅ Remember me checkbox
- ✅ Forgot password link
- ✅ Role verification (student only)
- ✅ Bilingual (English/Arabic)
- ✅ Language switcher
- ✅ Automatic locale detection

## Customization

### Change Rate Limit
Edit `routes/web.php`:
```php
Route::post('/login', [StudentLoginController::class, 'login'])
    ->middleware('throttle:10,1'); // 10 attempts per minute
```

### Modify Login Logic
Edit `app/Http/Controllers/Auth/StudentLoginController.php`:
```php
protected function getLoginField(string $login): string
{
    // Customize login field detection logic
    return filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'student_id';
}
```

### Add Additional Roles
```php
// In your seeder or controller
Role::create(['name' => 'teaching_assistant', 'guard_name' => 'web']);
```

### Customize Validation Rules
Edit `app/Http/Requests/StudentLoginRequest.php`:
```php
public function rules(): array
{
    return [
        'login' => ['required', 'string', 'max:255', 'regex:/pattern/'],
        'password' => ['required', 'string', 'min:8'], // Increase minimum
    ];
}
```

## Troubleshooting

### Issue: "Class L5Swagger\Generator not found"
**Solution**: Already resolved. L5-Swagger is properly installed.

### Issue: Locale not switching
**Solution**: Ensure session locale is set:
```php
session(['locale' => 'ar']);
app()->setLocale('ar');
```

### Issue: Rate limiting not working
**Solution**: Clear cache:
```bash
php artisan cache:clear
php artisan config:clear
```

### Issue: Tests failing
**Solution**: Run migrations in test environment:
```bash
php artisan migrate --env=testing
```

## Production Deployment

### Pre-deployment Checklist
- [ ] Update `.env` with production values
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure proper session driver (redis/database)
- [ ] Set up HTTPS/SSL
- [ ] Configure queue workers for throttling
- [ ] Set up proper logging
- [ ] Run `composer install --optimize-autoloader --no-dev`
- [ ] Run `npm run build`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`

### Performance Optimization
```bash
# Cache everything
php artisan optimize

# Or individually
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

## API Reference

### Routes
| Method | URI | Name | Middleware |
|--------|-----|------|------------|
| GET | /student/login | student.login | guest |
| POST | /student/login | student.login | guest, throttle:5,1 |
| POST | /student/logout | student.logout | auth, student |
| GET | /student/dashboard | student.dashboard | auth, student |
| GET | /lang/{locale} | lang.switch | - |

### Session Keys
- `locale` - Current language (en/ar)
- `success` - Success flash message
- `error` - Error flash message

## Support
For issues or questions:
1. Check this README
2. Review test cases in `tests/Feature/StudentLoginTest.php`
3. Check Laravel logs: `storage/logs/laravel.log`

---

**Version**: 1.0.0  
**Laravel**: 12.x  
**Tailwind CSS**: 3.x  
**PHP**: 8.2+
