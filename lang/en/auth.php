<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user.
    |
    */

    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',

    // Staff Login Specific
    'staff' => [
        'login_title' => 'Staff Portal Login',
        'login_subtitle' => 'Admin & Registrar Access',
        'email_label' => 'Email Address',
        'email_placeholder' => 'Enter your institutional email',
        'email_hint' => 'Use your official university email address',
        'password_label' => 'Password',
        'password_placeholder' => 'Enter your password',
        'remember_label' => 'Remember me',
        'forgot_password' => 'Forgot your password?',
        'submit_button' => 'Sign In',
        'back_home' => 'Back to Home',
        'staff_only' => 'Staff Members Only',
        'security_notice' => 'This area is restricted to authorized personnel.',
        
        // Success messages
        'login_success' => 'Welcome back! You have successfully logged in.',
        'logout_success' => 'You have been logged out successfully.',
        
        // Error messages
        'failed' => 'Invalid credentials. Please check your email and password.',
        'not_staff_role' => 'Access denied. Only staff members can log in here.',
        'role_not_supported' => 'Your role is not authorized for this system.',
        'must_login' => 'You must be logged in to access this page.',
        'throttle_warning' => 'Too many login attempts. Please wait a moment and try again.',
        
        // Validation messages
        'email_required' => 'Email address is required.',
        'email_invalid' => 'Please enter a valid email address.',
        'email_too_long' => 'Email must not exceed 255 characters.',
        'password_required' => 'Password is required.',
        'password_invalid' => 'Please enter a valid password.',
        'password_min' => 'Password must be at least 6 characters.',
        
        // Field labels
        'email_field' => 'Email',
        'password_field' => 'Password',
        'remember_field' => 'Remember Me',
    ],

    // Student Login Specific
    'student' => [
        'login_title' => 'Student Portal Login',
        'login_subtitle' => 'Sign in to access your student dashboard',
        'login_label' => 'Email or Student ID',
        'login_placeholder' => 'Enter your email or student ID',
        'login_hint' => 'You can use either your university email or student ID number',
        'password_label' => 'Password',
        'password_placeholder' => 'Enter your password',
        'remember_label' => 'Remember me',
        'forgot_password' => 'Forgot your password?',
        'submit_button' => 'Sign In',
        'back_home' => 'Back to Home',
        'or_continue_with' => 'Or continue with',
        'social_placeholder' => 'Coming Soon',
        
        // Success messages
        'login_success' => 'Welcome back! You have successfully logged in.',
        'logout_success' => 'You have been logged out successfully.',
        
        // Error messages
        'failed' => 'Invalid credentials or not a student account.',
        'not_student_role' => 'Access denied. Only students can log in here.',
        'must_login' => 'You must be logged in to access this page.',
        'throttle_warning' => 'Too many login attempts. Please wait a moment and try again.',
        
        // Validation messages
        'login_required' => 'Email or Student ID is required.',
        'login_invalid' => 'Please enter a valid email or student ID.',
        'login_too_long' => 'Login identifier must not exceed 255 characters.',
        'password_required' => 'Password is required.',
        'password_invalid' => 'Please enter a valid password.',
        'password_min' => 'Password must be at least 6 characters.',
        
        // Field labels
        'login_field' => 'Email/Student ID',
        'password_field' => 'Password',
        'remember_field' => 'Remember Me',
    ],
];
