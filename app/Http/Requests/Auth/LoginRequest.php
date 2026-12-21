<?php

namespace App\Http\Requests\Auth;

use App\Support\ValidationRules;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * The resolved rate limiting throttle key.
     */
    protected ?string $throttleKey = null;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $identifier = trim((string) $this->input('email'));

        return [
            'email' => str_contains($identifier, '@')
                ? ValidationRules::email(required: true)
                : ['required', 'string', 'min:2', 'max:100'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(ValidationRules::messages(), [
            'email.required' => 'Please enter your email address or username.',
        ]);
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $identifier = strtolower(trim((string) $this->input('email')));
        $field = str_contains($identifier, '@') ? 'email' : 'username';

        $credentials = [
            $field => $identifier,
            'password' => $this->input('password'),
        ];

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => $field === 'email'
                    ? 'Invalid email or password.'
                    : 'Invalid username or password.',
            ]);
        }

        $user = Auth::user();

        if ($user->status !== 'ACTIVE') {
            Auth::logout();
            $this->session()->forget(['session_version', 'session_user_id']);

            throw ValidationException::withMessages([
                'email' => 'Your account is INACTIVE. Please contact the Administrator.',
            ]);
        }

        if ($user->company && $user->company->status !== 'ACTIVE') {
            Auth::logout();
            $this->session()->forget(['session_version', 'session_user_id']);

            throw ValidationException::withMessages([
                'email' => 'Your company account is INACTIVE. Please contact support.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        if ($this->throttleKey !== null) {
            return $this->throttleKey;
        }

        $email = $this->input('email');

        $identifier = is_string($email) ? strtolower(trim($email)) : '';
        $field = str_contains($identifier, '@') ? 'email' : 'username';

        $user = $identifier !== ''
            ? Auth::getProvider()->retrieveByCredentials([$field => $identifier])
            : null;

        return $this->throttleKey = $user
            ? 'user:'.$user->getAuthIdentifier().'|'.$this->ip()
            : Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
