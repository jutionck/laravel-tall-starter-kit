<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];

        if (config('services.recaptcha.enabled')) {
            $rules['recaptcha_token'] = ['required', 'string'];
            $rules['recaptcha_action'] = ['nullable', 'string'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'recaptcha_token.required' => 'Verifikasi keamanan wajib dilakukan.',
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();
        $this->ensureRecaptchaVerified();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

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

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')) . '|' . $this->ip());
    }

    protected function ensureRecaptchaVerified(): void
    {
        if (! config('services.recaptcha.enabled')) {
            return;
        }

        $secret = (string) config('services.recaptcha.secret_key');
        $token = (string) $this->input('recaptcha_token');
        $expectedAction = Str::lower(trim((string) $this->input('recaptcha_action', 'login')));
        if ($expectedAction === '') {
            $expectedAction = 'login';
        }
        $minScore = (float) config('services.recaptcha.min_score', 0.5);
        $enforceScore = (bool) config('services.recaptcha.enforce_score', true);
        $timeout = max((int) config('services.recaptcha.timeout', 10), 5);

        if ($secret === '' || $token === '') {
            $this->failRecaptcha('Konfigurasi reCAPTCHA belum lengkap. Hubungi admin.');
        }

        try {
            $response = Http::asForm()
                ->connectTimeout(min($timeout, 5))
                ->timeout($timeout)
                ->retry(2, 200, throw: false)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $this->ip(),
                ]);
        } catch (Throwable) {
            $this->failRecaptcha('Layanan verifikasi keamanan tidak dapat diakses. Coba lagi beberapa saat.');
        }

        if (! $response->ok()) {
            $this->failRecaptcha('Layanan verifikasi keamanan tidak merespons dengan benar.');
        }

        $payload = $response->json();
        $success = (bool) data_get($payload, 'success', false);
        $score = (float) data_get($payload, 'score', 0);
        $action = Str::lower(trim((string) data_get($payload, 'action', '')));
        $hostname = Str::lower((string) data_get($payload, 'hostname', ''));
        $requestHost = Str::lower((string) $this->getHost());
        $errorCodes = collect(data_get($payload, 'error-codes', []))
            ->filter()
            ->map(fn($code) => Str::lower((string) $code))
            ->values()
            ->all();

        if (! $success) {
            if (in_array('invalid-input-secret', $errorCodes, true)) {
                $this->failRecaptcha('Secret key reCAPTCHA tidak valid. Periksa konfigurasi .env.');
            }

            if (in_array('invalid-input-response', $errorCodes, true)) {
                $this->failRecaptcha('Token reCAPTCHA tidak valid. Pastikan domain aplikasi sudah didaftarkan.');
            }

            if (in_array('timeout-or-duplicate', $errorCodes, true)) {
                $this->failRecaptcha('Token verifikasi kadaluarsa. Coba login sekali lagi.');
            }

            $this->failRecaptcha('Verifikasi keamanan gagal. Pastikan domain aplikasi terdaftar di Google reCAPTCHA.');
        }

        if ($hostname !== '' && $hostname !== $requestHost && !($requestHost === '127.0.0.1' && $hostname === 'localhost')) {
            $this->failRecaptcha('Domain aplikasi belum terdaftar di Google reCAPTCHA: ' . $requestHost . '.');
        }

        if (app()->environment('local') && in_array($requestHost, ['localhost', '127.0.0.1'], true)) {
            $minScore = 0.0;
        }

        if ($action !== '' && $action !== $expectedAction) {
            $this->failRecaptcha('Aksi reCAPTCHA tidak sesuai. Diterima: ' . $action . ', diharapkan: ' . $expectedAction . '.');
        }

        if ($enforceScore && $score < $minScore) {
            $this->failRecaptcha('Skor verifikasi terlalu rendah (' . $score . '). Coba beberapa detik lagi.');
        }
    }

    protected function failRecaptcha(?string $message = null): void
    {
        throw ValidationException::withMessages([
            'recaptcha_token' => $message ?? 'Verifikasi keamanan gagal. Silakan coba lagi.',
        ]);
    }
}
