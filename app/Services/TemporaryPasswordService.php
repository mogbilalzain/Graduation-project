<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TemporaryPasswordService
{
    /**
     * Generate a secure temporary password
     *
     * @param int $length Length of the password (default: 12)
     * @return string
     */
    public function generate(int $length = 12): string
    {
        // Generate a password with:
        // - Uppercase letters
        // - Lowercase letters
        // - Numbers
        // - Special characters
        $uppercase = 'ABCDEFGHJKLMNPQRSTUVWXYZ'; // without I, O
        $lowercase = 'abcdefghijkmnpqrstuvwxyz'; // without l, o
        $numbers = '23456789'; // without 0, 1
        $special = '!@#$%^&*';

        $password = '';
        
        // Ensure at least one of each type
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $special[random_int(0, strlen($special) - 1)];

        // Fill the rest randomly
        $allCharacters = $uppercase . $lowercase . $numbers . $special;
        for ($i = 4; $i < $length; $i++) {
            $password .= $allCharacters[random_int(0, strlen($allCharacters) - 1)];
        }

        // Shuffle the password
        return str_shuffle($password);
    }

    /**
     * Create a new user with a temporary password
     *
     * @param array $data User data (name, email, etc.)
     * @param string|null $role Role to assign (default: student)
     * @return array ['user' => User, 'plain_password' => string]
     */
    public function createUserWithTempPassword(array $data, ?string $role = 'student'): array
    {
        // Generate temporary password
        $plainPassword = $this->generate();

        // Create the user
        // Note: Don't use Hash::make() here because User model has 'password' => 'hashed' cast
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $plainPassword, // Will be auto-hashed by model cast
            'must_change_password' => true,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'gender' => $data['gender'] ?? null,
        ]);

        // Assign role
        if ($role) {
            $user->assignRole($role);
        }

        return [
            'user' => $user,
            'plain_password' => $plainPassword,
        ];
    }

    /**
     * Update existing user with temporary password
     *
     * @param User $user
     * @return string The plain password
     */
    public function updateUserWithTempPassword(User $user): string
    {
        $plainPassword = $this->generate();

        // Note: Don't use Hash::make() here because User model has 'password' => 'hashed' cast
        $user->update([
            'password' => $plainPassword, // Will be auto-hashed by model cast
            'must_change_password' => true,
            'password_changed_at' => null,
        ]);

        return $plainPassword;
    }

    /**
     * Check if a user needs to change their password
     *
     * @param User $user
     * @return bool
     */
    public function needsPasswordChange(User $user): bool
    {
        return $user->must_change_password === true;
    }

    /**
     * Mark password as changed
     *
     * @param User $user
     * @param string $newPassword
     * @return void
     */
    public function markPasswordChanged(User $user, string $newPassword): void
    {
        // Note: Don't use Hash::make() here because User model has 'password' => 'hashed' cast
        $user->update([
            'password' => $newPassword, // Will be auto-hashed by model cast
            'must_change_password' => false,
            'password_changed_at' => now(),
        ]);
    }
}

