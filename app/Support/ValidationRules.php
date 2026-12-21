<?php

namespace App\Support;

use Closure;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ValidationRules
{
    /**
     * Common email domain typos mapped to their intended domains.
     *
     * @var array<string, string>
     */
    private const TYPO_DOMAINS = [
        'gmai.com' => 'gmail.com',
        'gnail.com' => 'gmail.com',
        'gmial.com' => 'gmail.com',
        'gmal.com' => 'gmail.com',
        'gamil.com' => 'gmail.com',
        'gmaill.com' => 'gmail.com',
        'gmil.com' => 'gmail.com',
        'gmaul.com' => 'gmail.com',
        'gimail.com' => 'gmail.com',
        'gmail.con' => 'gmail.com',
        'gmail.co' => 'gmail.com',
        'gmail.cm' => 'gmail.com',
        'gmail.om' => 'gmail.com',
        'gmail.cim' => 'gmail.com',
        'gmail.cmo' => 'gmail.com',
        'yaho.com' => 'yahoo.com',
        'yahooo.com' => 'yahoo.com',
        'yhoo.com' => 'yahoo.com',
        'yaoo.com' => 'yahoo.com',
        'yahoo.con' => 'yahoo.com',
        'yahoo.co' => 'yahoo.com',
        'yahoo.cm' => 'yahoo.com',
        'hotmal.com' => 'hotmail.com',
        'hotmai.com' => 'hotmail.com',
        'hotmial.com' => 'hotmail.com',
        'hitmail.com' => 'hotmail.com',
        'hotmail.con' => 'hotmail.com',
        'hotmail.co' => 'hotmail.com',
        'outlok.com' => 'outlook.com',
        'outloo.com' => 'outlook.com',
        'outlook.con' => 'outlook.com',
        'outlook.co' => 'outlook.com',
        'icloud.con' => 'icloud.com',
        'icoud.com' => 'icloud.com',
        'iclod.com' => 'icloud.com',
        'live.con' => 'live.com',
        'protonmail.con' => 'protonmail.com',
        'ymail.con' => 'ymail.com',
    ];

    /**
     * Common invalid / mistyped top-level domains.
     *
     * @var array<int, string>
     */
    private const INVALID_TLDS = ['con', 'cmo', 'comm', 'ocm', 'xom', 'vom', 'nett', 'orgn'];

    /**
     * Strict email format, domain typo, TLD, and DNS validation rules.
     *
     * @return array<int, mixed>
     */
    public static function email(bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            'email:rfc',
            'regex:/^[a-zA-Z0-9._%+-]+@([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$/',
            'max:100',
            function (string $attribute, mixed $value, Closure $fail): void {
                if (! is_string($value) || trim($value) === '') {
                    return;
                }

                $email = strtolower(trim($value));
                if (! str_contains($email, '@')) {
                    return;
                }

                [$local, $domain] = explode('@', $email, 2);

                if (
                    str_starts_with($local, '.')
                    || str_ends_with($local, '.')
                    || str_contains($local, '..')
                ) {
                    $fail('Please enter a valid email address (e.g., name@company.com).');

                    return;
                }

                if (isset(self::TYPO_DOMAINS[$domain])) {
                    $suggested = self::TYPO_DOMAINS[$domain];
                    $fail("Invalid email domain \"{$domain}\". Did you mean {$suggested}?");

                    return;
                }

                $parts = explode('.', $domain);
                $tld = end($parts);
                if (in_array($tld, self::INVALID_TLDS, true)) {
                    $fail("Invalid email domain \"{$domain}\". Please check your email address.");

                    return;
                }

                if (! app()->environment('testing') && self::isDnsAvailable()) {
                    if (! checkdnsrr($domain, 'MX') && ! checkdnsrr($domain, 'A')) {
                        $fail("The email domain \"{$domain}\" does not exist. Please enter a valid email address.");
                    }
                }
            },
        ];
    }

    private static function isDnsAvailable(): bool
    {
        static $available = null;

        if ($available === null) {
            $available = @checkdnsrr('gmail.com', 'MX');
        }

        return $available;
    }

    /**
     * Strict email validation rules for creating or updating users.
     *
     * @return array<int, mixed>
     */
    public static function userEmail(?int $ignoreUserId = null): array
    {
        $uniqueRule = Rule::unique('users', 'email');

        if ($ignoreUserId !== null) {
            $uniqueRule = $uniqueRule->ignore($ignoreUserId);
        }

        return array_merge(self::email(required: true), [$uniqueRule]);
    }

    /**
     * Strict username validation rules (alphanumeric, dots, underscores, hyphens).
     *
     * @return array<int, mixed>
     */
    public static function username(?int $ignoreUserId = null, bool $required = true): array
    {
        $uniqueRule = Rule::unique('users', 'username');

        if ($ignoreUserId !== null) {
            $uniqueRule = $uniqueRule->ignore($ignoreUserId);
        }

        return [
            $required ? 'required' : 'nullable',
            'string',
            'min:3',
            'max:60',
            'regex:/^[a-zA-Z0-9._-]+$/',
            $uniqueRule,
        ];
    }

    /**
     * Phone number validation rules.
     *
     * @return array<int, mixed>
     */
    public static function phone(bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            'min:6',
            'max:40',
            'regex:/^[0-9+\-\s()]{6,40}$/',
        ];
    }

    /**
     * Password validation rules (minimum 8 characters) with confirmation.
     *
     * @return array<int, mixed>
     */
    public static function password(bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            Password::min(8),
            'confirmed',
        ];
    }

    /**
     * Shared user-friendly validation messages.
     *
     * @return array<string, string>
     */
    public static function messages(): array
    {
        return [
            'company_name.required' => 'Please enter your company name.',
            'company_name.min' => 'Company name must be at least 2 characters.',
            'company_email.required' => 'Please enter the company email address.',
            'company_email.email' => 'Please enter a valid company email address (e.g., info@company.com).',
            'company_email.regex' => 'Please enter a valid company email address (e.g., info@company.com).',
            'company_phone.required' => 'Please enter the company contact phone number.',
            'company_phone.regex' => 'Please enter a valid phone number (digits, spaces, +, -, parentheses).',
            'company_address.required' => 'Please enter the company address.',
            'company_address.min' => 'Company address must be at least 3 characters.',
            'name.required' => 'Please enter your full name.',
            'name.min' => 'Name must be at least 2 characters.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address (e.g., name@company.com).',
            'email.regex' => 'Please enter a valid email address (e.g., name@company.com).',
            'email.unique' => 'This email address is already registered.',
            'admin_name.required' => 'Please enter the admin full name.',
            'admin_name.min' => 'Admin name must be at least 2 characters.',
            'admin_email.required' => 'Please enter the admin email address.',
            'admin_email.email' => 'Please enter a valid admin email address (e.g., name@company.com).',
            'admin_email.regex' => 'Please enter a valid admin email address (e.g., name@company.com).',
            'admin_email.unique' => 'This admin email address is already registered.',
            'admin_username.required' => 'Please enter an admin username.',
            'admin_username.min' => 'Admin username must be at least 3 characters.',
            'admin_username.regex' => 'Admin username may only contain letters, numbers, dots, underscores, and hyphens.',
            'admin_username.unique' => 'This admin username is already taken.',
            'admin_phone.required' => 'Please enter the admin phone number.',
            'admin_phone.regex' => 'Please enter a valid admin phone number (digits, spaces, +, -, parentheses).',
            'password.required' => 'Please enter your password.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Passwords do not match.',
            'password_confirmation.required' => 'Please confirm your password.',
            'password_confirmation.same' => 'Passwords do not match.',
            'admin_password_confirmation.same' => 'Admin passwords do not match.',
            'current_password.required' => 'Please enter your current password.',
            'current_password.current_password' => 'Your current password is incorrect.',
            'registration_number.required' => 'Please enter the company registration number.',
            'registration_number.unique' => 'This company registration number is already registered.',
            'phone.required' => 'Please enter a contact phone number.',
            'phone.regex' => 'Please enter a valid phone number (digits, spaces, +, -, parentheses).',
            'address.required' => 'Please enter the company address.',
            'website.url' => 'Please enter a valid website URL (e.g., https://www.company.com).',
            'logo.image' => 'Company logo must be a valid image file.',
            'logo.mimes' => 'Company logo must be a JPG, JPEG, PNG, or WEBP image.',
            'logo.max' => 'Company logo may not be greater than 2 MB.',
            'username.required' => 'Please enter a username.',
            'username.min' => 'Username must be at least 3 characters.',
            'username.regex' => 'Username may only contain letters, numbers, dots, underscores, and hyphens.',
            'username.unique' => 'This username is already taken.',
        ];
    }
}
