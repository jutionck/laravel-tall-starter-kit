<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleOAuthController extends Controller
{
    public function __construct(
        private AuditLogService $auditLogService,
    ) {}

    public function redirect(): RedirectResponse
    {
        $domains = $this->allowedDomains();
        $parameters = ['prompt' => 'select_account'];

        // "hd" only hints Google account selector, hard enforcement tetap dilakukan di callback.
        if (count($domains) === 1) {
            $parameters['hd'] = $domains[0];
        }

        /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
        $driver = Socialite::driver('google');
        $provider = $driver->with($parameters);

        return $provider->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            $errorContext = Str::lower(trim(
                $request->string('error').' '.$request->string('error_subtype').' '.$request->string('error_description')
            ));

            $domainRestrictedByProvider = Str::contains($errorContext, [
                'admin_policy_enforced',
                'organization',
                'org_internal',
                'access blocked',
            ]);

            return redirect()->route('login')->withErrors([
                'oauth' => $domainRestrictedByProvider
                    ? $this->domainRejectedMessage()
                    : 'Login Google dibatalkan atau ditolak. Gunakan email organisasi untuk melanjutkan.',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $exception) {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Login Google gagal. Silakan coba kembali.',
            ]);
        }

        $email = Str::lower((string) $googleUser->getEmail());

        if ($email === '') {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Email Google tidak ditemukan.',
            ]);
        }

        if (! $this->isAllowedEmailDomain($email, (array) $googleUser->user)) {
            return redirect()->route('login')->withErrors([
                'oauth' => $this->domainRejectedMessage(),
            ]);
        }

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if (! $user) {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Email belum terdaftar oleh admin.',
            ]);
        }

        if (! $user->is_active) {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Akun dinonaktifkan. Hubungi admin.',
            ]);
        }

        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $user->forceFill(['last_login_at' => now()])->save();

        Auth::login($user, true);
        request()->session()->regenerate();

        $this->auditLogService->record(
            action: 'auth.login',
            request: $request,
            description: 'User login via Google OAuth.',
            meta: [
                'email'  => (string) $user->email,
                'method' => 'google',
            ],
        );

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * @return array<int, string>
     */
    protected function allowedDomains(): array
    {
        $domains = config('services.google.allowed_domains', []);

        if (! is_array($domains)) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn ($domain): string => Str::lower(trim((string) $domain)),
            $domains
        )));
    }

    /**
     * @param array<string, mixed> $rawUser
     */
    protected function isAllowedEmailDomain(string $email, array $rawUser): bool
    {
        $allowedDomains = $this->allowedDomains();

        if ($allowedDomains === []) {
            return true;
        }

        $emailDomain = Str::lower(Str::after($email, '@'));
        if (in_array($emailDomain, $allowedDomains, true)) {
            return true;
        }

        $hostedDomain = Str::lower((string) ($rawUser['hd'] ?? ''));

        return $hostedDomain !== '' && in_array($hostedDomain, $allowedDomains, true);
    }

    protected function domainRejectedMessage(): string
    {
        $allowedDomains = $this->allowedDomains();

        if ($allowedDomains === []) {
            return 'Email akun Google tidak diizinkan.';
        }

        if (count($allowedDomains) === 1) {
            return 'Akses hanya untuk email organisasi @'.$allowedDomains[0].'.';
        }

        return 'Akses hanya untuk email organisasi: '.implode(', ', array_map(
            static fn (string $domain): string => '@'.$domain,
            $allowedDomains
        )).'.';
    }
}
