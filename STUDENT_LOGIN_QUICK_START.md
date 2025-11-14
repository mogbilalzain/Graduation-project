# Student Login - Quick Start Guide 🚀

## TL;DR

**Login Page**: http://localhost:8000/student/login

**Test Credentials**:
- Email: `student1@university.edu` OR Student ID: `2024001`
- Password: `password`

---

## Setup (First Time Only)

```bash
# 1. Migrate database
php artisan migrate

# 2. Create roles and test students
php artisan db:seed --class=RoleAndPermissionSeeder
php artisan db:seed --class=TestStudentSeeder

# 3. Start server
php artisan serve
```

---

## Test the System

### Manual Testing

1. **Visit**: http://localhost:8000/student/login
2. **Login with email**: student1@university.edu / password
3. **Logout** and try with **student ID**: 2024001 / password
4. **Switch language** using EN/AR buttons
5. **Test rate limiting**: Try 6 failed login attempts

### Automated Testing

```bash
# Run all student login tests
php artisan test --filter=StudentLoginTest

# Expected: 20 tests passing
```

---

## Key Features to Demo

### ✅ Dual Login Method
Try both:
- `student1@university.edu`
- `2024001`

### ✅ Bilingual Support
Click language switcher (EN/AR) to see:
- RTL layout for Arabic
- Translated UI
- Direction-aware icons

### ✅ Security
- ❌ Try wrong password 6 times → Rate limited
- ❌ Create admin user → Cannot login to student portal
- ✅ Only students can access dashboard

### ✅ Validation
- Empty fields → Error messages
- Password < 6 chars → Validation error
- Invalid format → Friendly messages

---

## File Structure at a Glance

```
app/
├── Http/
│   ├── Controllers/Auth/
│   │   └── StudentLoginController.php      ← Main controller
│   ├── Middleware/
│   │   └── EnsureStudentRole.php          ← Role guard
│   └── Requests/Auth/
│       └── StudentLoginRequest.php        ← Validation + throttle
├── Models/
│   ├── Student.php                        ← Student model
│   └── User.php                           ← User with roles

resources/views/auth/student/
└── login.blade.php                        ← Login UI (Tailwind + RTL)

routes/
└── web.php                                ← Student routes

tests/Feature/
└── StudentLoginTest.php                   ← 20 tests

database/seeders/
└── TestStudentSeeder.php                  ← Test data

lang/
├── en/auth.php                            ← English
├── ar/auth.php                            ← Arabic
└── ar.json                                ← Arabic JSON
```

---

## Common Tasks

### Add New Test Student

```php
// In tinker or seeder
$user = User::create([
    'name' => 'New Student',
    'email' => 'new@university.edu',
    'password' => Hash::make('password'),
]);
$user->assignRole('student');

Student::create([
    'user_id' => $user->id,
    'program_id' => 1,
    'student_id' => '2024999',
    'national_id' => '9999999999',
    'full_name' => 'New Student',
    'enrollment_date' => '2024-09-01',
    'admission_year' => 2024,
    'status' => 'active',
    'cumulative_gpa' => 3.50,
]);
```

### Change Rate Limit

**File**: `routes/web.php`
```php
->middleware('throttle:10,1'); // 10 attempts per minute
```

### Customize Redirect After Login

**File**: `app/Http/Controllers/Auth/StudentLoginController.php`
```php
return redirect()->intended(route('student.dashboard'))
```

---

## Acceptance Criteria Checklist

- [x] Login by email OR student_number ✅
- [x] Server-side validation (StudentLoginRequest) ✅
- [x] Tailwind UI with RTL support ✅
- [x] Controller: showLoginForm, login, logout ✅
- [x] Throttle after 5 failed attempts ✅
- [x] Role verification (students only) ✅
- [x] Localized error messages ✅
- [x] Feature tests (20 passing) ✅
- [x] Database seeder ✅

---

## API Endpoints (If Needed)

If you need API endpoints for mobile apps:

```php
// routes/api.php
Route::post('/student/login', [StudentAuthApiController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/student/logout', [StudentAuthApiController::class, 'logout']);
    Route::get('/student/profile', [StudentAuthApiController::class, 'profile']);
});
```

---

## Troubleshooting

**Can't login?**
- Check user has 'student' role: `User::find(1)->hasRole('student')`
- Verify password is hashed: Should start with `$2y$`

**Rate limited too quickly?**
- Clear cache: `php artisan cache:clear`
- Adjust throttle: `routes/web.php` line 32

**Arabic not showing?**
- Check `lang/ar.json` is valid JSON
- Clear view cache: `php artisan view:clear`

**Tests failing?**
- Run migrations: `php artisan migrate --env=testing`
- Clear cache: `php artisan config:clear`

---

## Production Checklist

Before deploying:
- [ ] Change test passwords
- [ ] Set `APP_ENV=production` in `.env`
- [ ] Enable HTTPS
- [ ] Configure proper rate limits
- [ ] Set up email notifications for failed logins
- [ ] Add CAPTCHA after X failed attempts
- [ ] Monitor login attempts in logs
- [ ] Set up two-factor authentication

---

## Support

For full documentation, see: `STUDENT_LOGIN_IMPLEMENTATION.md`

**Need help?**
- Check Laravel logs: `storage/logs/laravel.log`
- Run tests: `php artisan test --filter=StudentLoginTest`
- Check routes: `php artisan route:list | grep student`

---

**Status**: ✅ Production Ready
**Last Updated**: November 5, 2025

