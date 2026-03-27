<x-guest-layout>
    <div class="mb-8 text-left">
        <h3 class="text-3xl font-bold text-gray-900 tracking-tight">Lupa Password?</h3>
        <p class="mt-3 text-sm text-gray-500 leading-relaxed">
            Tidak masalah. Masukkan alamat email Anda di bawah ini dan kami akan mengirimkan tautan untuk mengatur ulang password Anda.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6" novalidate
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
                        this.$nextTick(() => this.$refs.emailInput?.focus());
                        return;
                    }

                    if (response.status === 419) {
                        this.ajaxMessage = 'Sesi kadaluarsa. Silakan coba lagi.';
                        return;
                    }

                    this.ajaxMessage = payload.message ?? 'Gagal mengirim tautan reset password.';
                } catch (error) {
                    this.ajaxMessage = 'Terjadi gangguan jaringan. Periksa koneksi Anda lalu coba kembali.';
                } finally {
                    this.isSubmitting = false;
                }
            }
        }"
        @submit="handleSubmit($event)">
        @csrf

        <div x-show="ajaxSuccess" x-text="ajaxSuccess" x-cloak
            class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700"></div>
        <div x-show="ajaxMessage" x-text="ajaxMessage" x-cloak
            class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"></div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
            <div class="relative rounded-md shadow-sm">
                <input id="email" x-ref="emailInput" @input="clearFieldError('email')" type="email" name="email"
                    value="{{ old('email') }}" autofocus autocomplete="username"
                    class="block w-full border-gray-300 rounded-lg py-2.5 text-gray-900 focus:border-primary-800 focus:ring-primary-800 sm:text-sm sm:leading-6 transition-colors duration-200" 
                    placeholder="nama@example.com" required>
            </div>
            <p x-show="ajaxErrors.email" x-text="ajaxErrors.email?.[0]" x-cloak class="mt-2 text-sm text-red-600"></p>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
        </div>

        <div class="pt-2">
            <button type="submit" :disabled="isSubmitting"
                class="flex w-full items-center justify-center rounded-lg bg-primary-800 px-3 py-3 text-sm font-semibold leading-6 text-white shadow focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-800 transition-all duration-200"
                :class="isSubmitting ? 'cursor-not-allowed opacity-80' : 'hover:bg-primary-900'">
                <svg x-show="isSubmitting" class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"
                    x-cloak>
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                <i x-show="!isSubmitting" x-cloak class="fa-solid fa-paper-plane mr-2 text-[13px]"></i>
                <span x-text="isSubmitting ? 'Mengirim Tautan...' : 'Kirim Tautan Reset Password'">Kirim Tautan Reset
                    Password</span>
            </button>
        </div>

        <!-- Back to Login Link -->
        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-sm font-semibold text-primary-700 hover:text-primary-800 transition-colors inline-flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Halaman Login
            </a>
        </div>
    </form>
</x-guest-layout>
