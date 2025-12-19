<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class UniversityEmailService
{
    /**
     * University email domain
     */
    protected string $domain = 'alnasr.edu';

    /**
     * Generate a unique university email for a new student
     *
     * Format: s.firstname.id@alnasr.edu or s.firstname.lastname.id@alnasr.edu
     * Example: s.ahmed.123@alnasr.edu or s.ahmed.mohammed.123@alnasr.edu
     *
     * @param string $firstName
     * @param string $lastName
     * @param int|null $applicantId Used to ensure uniqueness
     * @return string
     */
    public function generate(string $firstName, string $lastName, ?int $applicantId = null): string
    {
        // Normalize names - remove Arabic diacritics and convert to lowercase
        $firstName = $this->normalizeArabicName($firstName);
        $lastName = $this->normalizeArabicName($lastName);

        // Build base email (s. for student prefix)
        $baseEmail = 's.' . $firstName;

        // Add last name if available
        if (!empty($lastName)) {
            $baseEmail .= '.' . $lastName;
        }

        // Try to create unique email
        $email = $this->findUniqueEmail($baseEmail, $applicantId);

        return $email;
    }

    /**
     * Find a unique email by adding suffix if needed
     *
     * @param string $baseEmail
     * @param int|null $applicantId
     * @return string
     */
    protected function findUniqueEmail(string $baseEmail, ?int $applicantId = null): string
    {
        $email = $baseEmail . '@' . $this->domain;

        // Check if email already exists
        if (!$this->emailExists($email)) {
            return $email;
        }

        // Try with applicant ID first
        if ($applicantId) {
            $email = $baseEmail . '.' . $applicantId . '@' . $this->domain;
            if (!$this->emailExists($email)) {
                return $email;
            }
        }

        // Add incrementing number until unique
        $counter = 1;
        do {
            $email = $baseEmail . '.' . $counter . '@' . $this->domain;
            $counter++;
        } while ($this->emailExists($email) && $counter < 1000);

        return $email;
    }

    /**
     * Check if email already exists in users table
     *
     * @param string $email
     * @return bool
     */
    protected function emailExists(string $email): bool
    {
        return User::where('email', $email)->exists();
    }

    /**
     * Normalize Arabic name for email
     * Transliterates Arabic characters to Latin equivalents
     *
     * @param string $name
     * @return string
     */
    protected function normalizeArabicName(string $name): string
    {
        // Arabic to Latin transliteration map
        $arabicToLatin = [
            'ا' => 'a', 'أ' => 'a', 'إ' => 'e', 'آ' => 'a',
            'ب' => 'b', 'ت' => 't', 'ث' => 'th',
            'ج' => 'j', 'ح' => 'h', 'خ' => 'kh',
            'د' => 'd', 'ذ' => 'th', 'ر' => 'r', 'ز' => 'z',
            'س' => 's', 'ش' => 'sh', 'ص' => 's', 'ض' => 'd',
            'ط' => 't', 'ظ' => 'z', 'ع' => 'a', 'غ' => 'gh',
            'ف' => 'f', 'ق' => 'q', 'ك' => 'k', 'ل' => 'l',
            'م' => 'm', 'ن' => 'n', 'ه' => 'h', 'و' => 'w',
            'ي' => 'y', 'ى' => 'a', 'ة' => 'a', 'ء' => '',
            'ئ' => 'e', 'ؤ' => 'o',
            // Common diacritics - remove them
            'َ' => '', 'ُ' => '', 'ِ' => '', 'ّ' => '',
            'ً' => '', 'ٌ' => '', 'ٍ' => '', 'ْ' => '',
        ];

        // Transliterate Arabic characters
        $name = strtr($name, $arabicToLatin);

        // Convert to lowercase
        $name = Str::lower($name);

        // Remove any remaining non-alphanumeric characters
        $name = preg_replace('/[^a-z0-9]/', '', $name);

        // Ensure minimum length
        if (strlen($name) < 2) {
            $name = 'student';
        }

        return $name;
    }

    /**
     * Set custom domain
     *
     * @param string $domain
     * @return self
     */
    public function setDomain(string $domain): self
    {
        $this->domain = $domain;
        return $this;
    }

    /**
     * Get current domain
     *
     * @return string
     */
    public function getDomain(): string
    {
        return $this->domain;
    }
}
