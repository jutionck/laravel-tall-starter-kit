<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="mb-8 text-left">
        <span
            class="inline-flex items-center gap-2 rounded-full bg-primary-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.12em] text-primary-700">
            <i class="fa-solid fa-shield-halved text-[10px]"></i>
            Login Aman
        </span>
        <h3 class="mt-3 text-3xl font-bold tracking-tight text-gray-900">Masuk ke TALL Starter Kit</h3>
        <p class="mt-2 text-sm text-gray-500">
            Pilih metode login untuk mengakses TALL Starter Kit.
        </p>
    </div>

    <?php if (isset($component)) { $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-session-status','data' => ['class' => 'mb-4','status' => session('status')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-session-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-4','status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('status'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $attributes = $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $component = $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
        <div x-data="{ show: true }" x-show="show" x-transition
            class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 font-medium">
            <span class="flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?php echo e(session('error')); ?>

            </span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('oauth')): ?>
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" x-transition.duration.500ms
            class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <?php echo e($errors->first('oauth')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php
        $showForgotPassword = false;
        $recaptchaEnabled = (bool) config('services.recaptcha.enabled');
        $recaptchaSiteKey = (string) config('services.recaptcha.site_key');
        $allowedGoogleDomains = collect(config('services.google.allowed_domains', []))
            ->filter()
            ->map(fn($domain) => trim((string) $domain))
            ->values();
        $googleDomainHint =
            $allowedGoogleDomains->count() === 1
                ? 'Hanya email @' . $allowedGoogleDomains->first()
                : ($allowedGoogleDomains->isNotEmpty()
                    ? 'Email organisasi: ' . $allowedGoogleDomains->map(fn($domain) => '@' . $domain)->implode(', ')
                    : 'Gunakan akun institusi terhubung');

        $defaultLoginMode =
            $errors->has('email') ||
            $errors->has('password') ||
            $errors->has('recaptcha_token') ||
            old('email') ||
            old('recaptcha_token')
                ? 'password'
                : 'options';
    ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recaptchaEnabled && $recaptchaSiteKey !== ''): ?>
        <script src="https://www.google.com/recaptcha/api.js?render=<?php echo e($recaptchaSiteKey); ?>"></script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div x-data="{ mode: <?php echo \Illuminate\Support\Js::from($defaultLoginMode)->toHtml() ?> }" class="space-y-5">
        <div x-show="mode === 'options'" x-cloak>
            <div class="space-y-3">
                <a href="<?php echo e(route('google.redirect')); ?>"
                    class="group inline-flex w-full items-center justify-between rounded-xl border border-gray-200 bg-white px-4 py-3 text-left shadow-sm transition-all hover:border-primary-300 hover:bg-primary-50/40 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:ring-offset-2">
                    <span class="flex items-center gap-3">
                        <svg class="h-5 w-5" viewBox="0 0 48 48" aria-hidden="true">
                            <path fill="#EA4335"
                                d="M24 9.5c3.55 0 6.74 1.22 9.25 3.62l6.9-6.9C35.97 2.2 30.45 0 24 0 14.6 0 6.48 5.38 2.53 13.22l8.03 6.24C12.57 13.22 17.81 9.5 24 9.5z" />
                            <path fill="#4285F4"
                                d="M46.1 24.55c0-1.64-.15-3.22-.43-4.75H24v9h12.42c-.53 2.85-2.15 5.27-4.58 6.9l7.07 5.48c4.13-3.8 6.52-9.4 6.52-16.63z" />
                            <path fill="#FBBC05"
                                d="M10.56 28.54A14.5 14.5 0 019.5 24c0-1.58.37-3.08 1.06-4.46l-8.03-6.24A23.9 23.9 0 000 24c0 3.84.92 7.47 2.53 10.7l8.03-6.16z" />
                            <path fill="#34A853"
                                d="M24 48c6.45 0 11.87-2.13 15.83-5.82l-7.07-5.48c-2 1.35-4.56 2.15-8.76 2.15-6.19 0-11.43-3.72-13.44-8.96l-8.03 6.16C6.48 42.62 14.6 48 24 48z" />
                        </svg>
                        <span>
                            <span class="block text-sm font-semibold text-gray-800">Masuk cepat dengan Google</span>
                            <span class="block text-xs text-gray-500"><?php echo e($googleDomainHint); ?></span>
                        </span>
                    </span>
                    <i
                        class="fa-solid fa-arrow-right text-xs text-gray-400 transition-transform group-hover:translate-x-0.5 group-hover:text-primary-700"></i>
                </a>

                <button type="button" @click="mode = 'password'"
                    class="group inline-flex w-full items-center justify-between rounded-xl border border-primary-200 bg-primary-50 px-4 py-3 text-left transition-all hover:bg-primary-100/80 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:ring-offset-2">
                    <span class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-800 text-white">
                            <i class="fa-solid fa-envelope text-xs"></i>
                        </span>
                        <span>
                            <span class="block text-sm font-semibold text-primary-900">Masuk dengan Email &
                                Password</span>
                            <span class="block text-xs text-primary-700/80">Jika terkendala login dengan Google,
                                gunakan alternatif ini</span>
                        </span>
                    </span>
                    <i
                        class="fa-solid fa-chevron-right text-xs text-primary-700 transition-transform group-hover:translate-x-0.5"></i>
                </button>

                <p class="pt-1 text-center text-xs text-gray-500">
                    Silahkan hubungi operator jika terkendala masuk.
                </p>
            </div>
        </div>
        <div x-show="mode === 'password'" x-cloak x-transition>
            <div class="mb-5 flex items-center justify-between">
                <h4 class="text-base font-semibold text-gray-900">Login dengan Email & Password</h4>
                <button type="button" @click="mode = 'options'"
                    class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold text-primary-700 transition-colors hover:bg-primary-50 hover:text-primary-800">
                    <i class="fa-solid fa-arrow-left mr-1 text-[10px]"></i>
                    Kembali ke pilihan login
                </button>
            </div>

            <div class="mb-5 rounded-xl border border-primary-100 bg-primary-50/70 px-4 py-3">
                <p class="text-xs leading-relaxed text-primary-900">
                    Gunakan email terdaftar dan password akun sistem.
                </p>
            </div>

            <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-5" novalidate x-data="{
                isSubmitting: false,
                ajaxErrors: {},
                ajaxMessage: '',
                throttleSeconds: 0,
                throttleTimer: null,
                recaptchaEnabled: <?php echo \Illuminate\Support\Js::from($recaptchaEnabled)->toHtml() ?>,
                recaptchaSiteKey: <?php echo \Illuminate\Support\Js::from($recaptchaSiteKey)->toHtml() ?>,
                recaptchaTokenCached: '',
                recaptchaTokenIssuedAt: 0,
                unhandledRejectionHandler: null,
                init() {
                    this.unhandledRejectionHandler = (event) => {
                        const reason = event?.reason;
                        const rawMessage = typeof reason?.message === 'string' ?
                            reason.message :
                            String(reason ?? '');
                        if (!this.recaptchaEnabled || !this.isSubmitting) {
                            return;
                        }
                        if (/timeout/i.test(rawMessage)) {
                            event.preventDefault();
                            this.ajaxMessage = 'Layanan verifikasi keamanan timeout. Coba lagi beberapa detik.';
                            this.isSubmitting = false;
                        }
                    };
                    window.addEventListener('unhandledrejection', this.unhandledRejectionHandler);
                },
                delay(ms) {
                    return new Promise((resolve) => setTimeout(resolve, ms));
                },
                isRecaptchaTokenFresh() {
                    if (!this.recaptchaTokenCached || !this.recaptchaTokenIssuedAt) {
                        return false;
                    }
            
                    return (Date.now() - this.recaptchaTokenIssuedAt) < 90000;
                },
                async waitRecaptchaReady(maxWaitMs = 10000) {
                    if (!window.grecaptcha || typeof window.grecaptcha.ready !== 'function') {
                        throw new Error('recaptcha-not-loaded');
                    }
            
                    await Promise.race([
                        new Promise((resolve) => {
                            window.grecaptcha.ready(resolve);
                        }),
                        new Promise((_, reject) => {
                            setTimeout(() => reject(new Error('recaptcha-ready-timeout')), maxWaitMs);
                        }),
                    ]);
                },
                async requestRecaptchaToken(action = 'login') {
                    await this.waitRecaptchaReady();
            
                    return await Promise.race([
                        window.grecaptcha.execute(this.recaptchaSiteKey, { action }),
                        new Promise((_, reject) => {
                            setTimeout(() => reject(new Error('recaptcha-timeout')), 15000);
                        }),
                    ]);
                },
                clearFieldError(field) {
                    if (this.ajaxErrors[field]) {
                        delete this.ajaxErrors[field];
                    }
                },
                parseThrottleSeconds(message) {
                    if (!message) return null;
                    const hasThrottleKeyword = /second|seconds|detik|minute|minutes|menit/i.test(message);
                    if (!hasThrottleKeyword) return null;
                    const match = message.match(/(\d+)/);
                    if (!match) return null;
                    const seconds = parseInt(match[1], 10);
                    return Number.isNaN(seconds) ? null : seconds;
                },
                startThrottleCountdown(seconds) {
                    if (!seconds || seconds <= 0) return;
                    if (this.throttleTimer) {
                        clearInterval(this.throttleTimer);
                    }
                    this.throttleSeconds = seconds;
                    this.throttleTimer = setInterval(() => {
                        if (this.throttleSeconds <= 1) {
                            clearInterval(this.throttleTimer);
                            this.throttleTimer = null;
                            this.throttleSeconds = 0;
                            return;
                        }
                        this.throttleSeconds -= 1;
                    }, 1000);
                },
                stopThrottleCountdown() {
                    if (this.throttleTimer) {
                        clearInterval(this.throttleTimer);
                        this.throttleTimer = null;
                    }
                    this.throttleSeconds = 0;
                },
                async assignRecaptchaToken() {
                    if (!this.recaptchaEnabled) {
                        return true;
                    }
            
                    if (!this.recaptchaSiteKey) {
                        this.ajaxMessage = 'Konfigurasi reCAPTCHA belum lengkap.';
                        return false;
                    }
            
                    if (!window.grecaptcha || typeof window.grecaptcha.execute !== 'function') {
                        this.ajaxMessage = 'Layanan verifikasi keamanan belum siap. Silakan coba lagi.';
                        return false;
                    }
            
                    if (this.isRecaptchaTokenFresh()) {
                        this.$refs.recaptchaToken.value = this.recaptchaTokenCached;
                        return true;
                    }
            
                    try {
                        let token = '';
                        let lastError = null;
            
                        for (let attempt = 1; attempt <= 2; attempt += 1) {
                            try {
                                token = await this.requestRecaptchaToken('login');
                                if (token) {
                                    break;
                                }
                            } catch (error) {
                                lastError = error;
                                if (attempt < 2) {
                                    await this.delay(600);
                                }
                            }
                        }
            
                        if (!token) {
                            if (lastError) {
                                throw lastError;
                            }
                            this.ajaxMessage = 'Verifikasi keamanan gagal. Silakan coba kembali.';
                            return false;
                        }
            
                        this.recaptchaTokenCached = token;
                        this.recaptchaTokenIssuedAt = Date.now();
                        this.$refs.recaptchaToken.value = token;
            
                        return true;
                    } catch (error) {
                        const rawMessage = typeof error?.message === 'string' ? error.message : '';
                        if (rawMessage.toLowerCase().includes('invalid key type')) {
                            this.ajaxMessage = 'Key reCAPTCHA tidak sesuai tipe v3. Periksa konfigurasi Google reCAPTCHA.';
                        } else if (rawMessage.toLowerCase().includes('timeout')) {
                            this.ajaxMessage = 'Verifikasi keamanan timeout. Coba lagi beberapa detik lalu ulangi.';
                        } else if (rawMessage.toLowerCase().includes('not-loaded')) {
                            this.ajaxMessage = 'Script reCAPTCHA belum termuat. Coba nonaktifkan adblocker atau refresh halaman.';
                        } else {
                            this.ajaxMessage = 'Verifikasi keamanan gagal. Silakan coba kembali.';
                        }
                        console.error('reCAPTCHA execute error:', error);
                        return false;
                    }
                },
                focusFirstError() {
                    if (this.ajaxErrors.email) {
                        this.$refs.emailInput?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        this.$refs.emailInput?.focus();
                        return;
                    }
                    if (this.ajaxErrors.password) {
                        this.$refs.passwordInput?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        this.$refs.passwordInput?.focus();
                        return;
                    }
                },
                async handleSubmit(event) {
                    if (this.isSubmitting) {
                        event.preventDefault();
                        return;
                    }
            
                    if (this.throttleSeconds > 0) {
                        event.preventDefault();
                        this.ajaxMessage = `Terlalu banyak percobaan login. Coba lagi dalam ${this.throttleSeconds} detik.`;
                        return;
                    }
            
                    if (!window.fetch) {
                        event.preventDefault();
                        this.isSubmitting = true;
                        this.ajaxErrors = {};
                        this.ajaxMessage = '';
                        const hasRecaptchaToken = await this.assignRecaptchaToken();
                        if (!hasRecaptchaToken) {
                            this.isSubmitting = false;
                            return;
                        }
                        this.recaptchaTokenCached = '';
                        this.recaptchaTokenIssuedAt = 0;
                        event.target.submit();
                        return;
                    }
            
                    event.preventDefault();
                    this.isSubmitting = true;
                    this.ajaxErrors = {};
                    this.ajaxMessage = '';
                    const hasRecaptchaToken = await this.assignRecaptchaToken();
                    if (!hasRecaptchaToken) {
                        this.isSubmitting = false;
                        return;
                    }
            
                    try {
                        const response = await fetch(event.target.action, {
                            method: 'POST',
                            headers: {
                                Accept: 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            credentials: 'same-origin',
                            body: new FormData(event.target),
                        });
            
                        const payload = await response.json().catch(() => ({}));
            
                        if (response.ok && payload.redirect) {
                            this.stopThrottleCountdown();
                            window.location.assign(payload.redirect);
                            return;
                        }
            
                        if (response.status === 422 && payload.errors) {
                            this.ajaxErrors = payload.errors;
                            const recaptchaError = Array.isArray(payload.errors.recaptcha_token) ?
                                payload.errors.recaptcha_token[0] :
                                null;
                            this.ajaxMessage = recaptchaError ?? payload.message ?? 'Data login belum valid.';
                            const firstEmailError = Array.isArray(payload.errors.email) ? payload.errors.email[0] : null;
                            const throttleSeconds = this.parseThrottleSeconds(firstEmailError);
                            if (throttleSeconds) {
                                this.startThrottleCountdown(throttleSeconds);
                            } else {
                                this.stopThrottleCountdown();
                            }
                            this.$nextTick(() => this.focusFirstError());
                            return;
                        }
            
                        if (response.status === 419) {
                            this.ajaxMessage = 'Sesi login kadaluarsa. Silakan coba lagi.';
                            return;
                        }
            
                        this.stopThrottleCountdown();
                        this.ajaxMessage = payload.message ?? 'Login gagal. Silakan coba beberapa saat lagi.';
                    } catch (error) {
                        this.ajaxMessage = 'Terjadi gangguan jaringan. Periksa koneksi Anda lalu coba kembali.';
                    } finally {
                        this.recaptchaTokenCached = '';
                        this.recaptchaTokenIssuedAt = 0;
                        this.isSubmitting = false;
                    }
                },
                destroy() {
                    this.stopThrottleCountdown();
                    if (this.unhandledRejectionHandler) {
                        window.removeEventListener('unhandledrejection', this.unhandledRejectionHandler);
                    }
                }
            }"
                @submit="handleSubmit($event)">
                <?php echo csrf_field(); ?>

                <div x-show="ajaxMessage" x-text="ajaxMessage" x-cloak
                    class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert"
                    aria-live="assertive"></div>

                <div x-show="throttleSeconds > 0" x-cloak
                    class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3" role="status" aria-live="polite">
                    <p class="text-sm font-medium text-amber-800">
                        Sistem keamanan aktif. Coba login lagi dalam
                        <span x-text="throttleSeconds" class="font-semibold"></span> detik.
                    </p>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                    <div class="relative rounded-md shadow-sm">
                        <input id="email" x-ref="emailInput" @input="clearFieldError('email')" type="email"
                            name="email" value="<?php echo e(old('email')); ?>" autofocus autocomplete="username"
                            class="block w-full border-gray-300 rounded-lg py-2.5 text-gray-900 focus:border-primary-800 focus:ring-primary-800 sm:text-sm sm:leading-6 transition-colors duration-200"
                            placeholder="nama@example.com">
                    </div>
                    <p x-show="ajaxErrors.email" x-text="ajaxErrors.email?.[0]" x-cloak
                        class="mt-2 text-sm text-red-600"></p>
                    <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('email'),'class' => 'mt-2 text-sm text-red-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('email')),'class' => 'mt-2 text-sm text-red-600']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
                </div>

                <div x-data="{
                    show: false,
                    capsLock: false,
                    updateCapsLock(event) {
                        this.capsLock = event.getModifierState && event.getModifierState('CapsLock');
                    }
                }">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showForgotPassword): ?>
                            <button type="button" @click="mode = 'forgot'"
                                class="text-xs font-semibold text-primary-700 hover:text-primary-800 transition-colors">
                                Lupa password?
                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div
                        class="relative flex items-center border border-gray-300 overflow-hidden rounded-lg shadow-sm focus-within:ring-1 focus-within:ring-primary-800 focus-within:border-primary-800 transition-colors duration-200 bg-white">
                        <input id="password" x-ref="passwordInput" @input="clearFieldError('password')"
                            @keydown="updateCapsLock($event)" @keyup="updateCapsLock($event)" @blur="capsLock = false"
                            :type="show ? 'text' : 'password'" name="password" autocomplete="current-password"
                            class="block w-full border-0 bg-transparent py-2.5 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6"
                            placeholder="••••••••">
                        <button type="button" @click="show = !show"
                            class="px-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none shrink-0 bg-white"
                            title="Tampilkan/Sembunyikan Password">
                            <svg x-show="!show" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    <p x-show="capsLock" x-cloak class="mt-2 text-xs font-medium text-amber-700" role="status"
                        aria-live="polite">
                        Caps Lock aktif. Pastikan password sesuai.
                    </p>
                    <p x-show="ajaxErrors.password" x-text="ajaxErrors.password?.[0]" x-cloak
                        class="mt-2 text-sm text-red-600"></p>
                    <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('password'),'class' => 'mt-2 text-sm text-red-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('password')),'class' => 'mt-2 text-sm text-red-600']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
                </div>

                <input type="hidden" name="recaptcha_action" value="login">
                <input type="hidden" name="recaptcha_token" x-ref="recaptchaToken" value="">
                <p x-show="ajaxErrors.recaptcha_token" x-text="ajaxErrors.recaptcha_token?.[0]" x-cloak
                    class="text-sm text-red-600"></p>
                <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('recaptcha_token'),'class' => 'text-sm text-red-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('recaptcha_token')),'class' => 'text-sm text-red-600']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>

                <div class="flex items-center pt-2">
                    <input id="remember_me" name="remember" type="checkbox"
                        class="h-4 w-4 rounded border-gray-300 text-primary-800 focus:ring-primary-800 transition duration-150 ease-in-out">
                    <label for="remember_me" class="ml-2 block text-xs leading-6 text-gray-600">
                        Ingat Saya
                    </label>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recaptchaEnabled): ?>
                    <p class="text-[11px] leading-relaxed text-gray-500">
                        Protected by reCAPTCHA. Google
                        <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer"
                            class="font-medium text-primary-700 hover:text-primary-800">Privacy Policy</a>
                        &
                        <a href="https://policies.google.com/terms" target="_blank" rel="noopener noreferrer"
                            class="font-medium text-primary-700 hover:text-primary-800">Terms of Service</a>
                        apply.
                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="pt-2">
                    <button type="submit" :disabled="isSubmitting || throttleSeconds > 0"
                        class="flex w-full items-center justify-center rounded-xl bg-primary-800 px-3 py-3 text-sm font-semibold leading-6 text-white shadow-lg shadow-primary-900/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-800 transition-all duration-200"
                        :class="(isSubmitting || throttleSeconds > 0) ? 'cursor-not-allowed opacity-80' :
                        'hover:-translate-y-0.5 hover:bg-primary-900'">
                        <svg x-show="isSubmitting" class="mr-2 h-4 w-4 animate-spin" fill="none"
                            viewBox="0 0 24 24" x-cloak>
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        <i x-show="!isSubmitting && throttleSeconds === 0" x-cloak
                            class="fa-solid fa-right-to-bracket mr-2 text-[13px]"></i>
                        <span
                            x-text="isSubmitting ? 'Memproses Login...' : (throttleSeconds > 0 ? `Coba lagi dalam ${throttleSeconds} detik` : 'Masuk ke Sistem')">Masuk
                            ke Sistem</span>
                    </button>
                </div>
            </form>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showForgotPassword): ?>
            <div x-show="mode === 'forgot'" x-cloak x-transition>
                <div class="mb-5 flex items-center justify-between">
                    <h4 class="text-base font-semibold text-gray-900">Lupa Password</h4>
                    <button type="button" @click="mode = 'password'"
                        class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold text-primary-700 transition-colors hover:bg-primary-50 hover:text-primary-800">
                        <i class="fa-solid fa-arrow-left mr-1 text-[10px]"></i>
                        Kembali ke login
                    </button>
                </div>

                <form method="POST" action="<?php echo e(route('password.email')); ?>" class="space-y-5" novalidate
                    x-data="{
                        isSubmitting: false,
                        ajaxErrors: {},
                        ajaxSuccess: '',
                        ajaxMessage: '',
                        clearFieldError(field) {
                            if (this.ajaxErrors[field]) {
                                delete this.ajaxErrors[field];
                            }
                        },
                        async handleSubmit(event) {
                            if (this.isSubmitting) {
                                event.preventDefault();
                                return;
                            }
                    
                            if (!window.fetch) {
                                this.isSubmitting = true;
                                return;
                            }
                    
                            event.preventDefault();
                            this.isSubmitting = true;
                            this.ajaxErrors = {};
                            this.ajaxSuccess = '';
                            this.ajaxMessage = '';
                    
                            try {
                                const response = await fetch(event.target.action, {
                                    method: 'POST',
                                    headers: {
                                        Accept: 'application/json',
                                        'X-Requested-With': 'XMLHttpRequest',
                                    },
                                    credentials: 'same-origin',
                                    body: new FormData(event.target),
                                });
                    
                                const payload = await response.json().catch(() => ({}));
                    
                                if (response.ok) {
                                    this.ajaxSuccess = payload.message ?? 'Link reset password berhasil dikirim.';
                                    event.target.reset();
                                    return;
                                }
                    
                                if (response.status === 422 && payload.errors) {
                                    this.ajaxErrors = payload.errors;
                                    this.ajaxMessage = payload.message ?? 'Email belum valid.';
                                    this.$nextTick(() => this.$refs.forgotEmail?.focus());
                                    return;
                                }
                    
                                if (response.status === 419) {
                                    this.ajaxMessage = 'Sesi kadaluarsa. Silakan coba lagi.';
                                    return;
                                }
                    
                                this.ajaxMessage = payload.message ?? 'Gagal mengirim link reset password.';
                            } catch (error) {
                                this.ajaxMessage = 'Terjadi gangguan jaringan. Periksa koneksi Anda lalu coba kembali.';
                            } finally {
                                this.isSubmitting = false;
                            }
                        }
                    }" @submit="handleSubmit($event)">
                    <?php echo csrf_field(); ?>

                    <p class="text-sm text-gray-500 leading-relaxed">
                        Masukkan email akun Anda, lalu kami kirim tautan untuk mengatur ulang password.
                    </p>

                    <div x-show="ajaxSuccess" x-text="ajaxSuccess" x-cloak
                        class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700"></div>
                    <div x-show="ajaxMessage" x-text="ajaxMessage" x-cloak
                        class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"></div>

                    <div>
                        <label for="forgot_email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <input id="forgot_email" x-ref="forgotEmail" @input="clearFieldError('email')"
                            type="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="username"
                            class="block w-full border-gray-300 rounded-lg py-2.5 text-gray-900 focus:border-primary-800 focus:ring-primary-800 sm:text-sm sm:leading-6 transition-colors duration-200"
                            placeholder="nama@example.com">
                        <p x-show="ajaxErrors.email" x-text="ajaxErrors.email?.[0]" x-cloak
                            class="mt-2 text-sm text-red-600">
                        </p>
                    </div>

                    <button type="submit" :disabled="isSubmitting"
                        class="flex w-full items-center justify-center rounded-xl bg-primary-800 px-3 py-3 text-sm font-semibold leading-6 text-white shadow-lg shadow-primary-900/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-800 transition-all duration-200"
                        :class="isSubmitting ? 'cursor-not-allowed opacity-80' : 'hover:-translate-y-0.5 hover:bg-primary-900'">
                        <svg x-show="isSubmitting" class="mr-2 h-4 w-4 animate-spin" fill="none"
                            viewBox="0 0 24 24" x-cloak>
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        <i x-show="!isSubmitting" x-cloak class="fa-solid fa-paper-plane mr-2 text-[13px]"></i>
                        <span x-text="isSubmitting ? 'Mengirim Tautan...' : 'Kirim Tautan Reset Password'">Kirim Tautan
                            Reset
                            Password</span>
                    </button>
                </form>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/auth/login.blade.php ENDPATH**/ ?>