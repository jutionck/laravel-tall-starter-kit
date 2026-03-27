@php
    $permission = $permission ?? null;
    $isEdit = isset($permission);
    $action = $isEdit ? route('operator.permissions.update', $permission) : route('operator.permissions.store');
    $submitLabel = $isEdit ? 'Simpan Perubahan' : 'Simpan Permission';
    $loadingLabel = $isEdit ? 'Menyimpan Perubahan...' : 'Menyimpan Data...';

    $inputBaseClass = 'mt-1.5 block w-full rounded-lg border sm:text-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2';
    $inputStateClass = fn(string $field) => $errors->has($field)
        ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500/30'
        : 'border-gray-300 placeholder-gray-400 focus:border-primary-500 focus:ring-primary-500/20';

    $availableRoles = Spatie\Permission\Models\Role::all();
    $permissionRoles = $isEdit ? $permission->roles->pluck('name')->toArray() : [];
@endphp

<form method="POST" action="{{ $action }}" x-data="{
    initialState: '',
    dirty: false,
    isSubmitting: false,
    submitted: false,
    beforeUnloadHandler: null,
    serialize() {
        const data = new FormData(this.$refs.form);
        data.delete('_token');
        return new URLSearchParams(data).toString();
    },
    evaluateDirty() {
        this.dirty = this.serialize() !== this.initialState;
    },
    handleSubmit(event) {
        if (this.isSubmitting) {
            event.preventDefault();
            return;
        }
        this.submitted = true;
        this.isSubmitting = true;
    },
    init() {
        this.$nextTick(() => {
            this.initialState = this.serialize();
            this.beforeUnloadHandler = (event) => {
                if (this.dirty && !this.submitted) {
                    event.preventDefault();
                    event.returnValue = '';
                }
            };
            window.addEventListener('beforeunload', this.beforeUnloadHandler);
            this.$refs.form.addEventListener('input', () => this.evaluateDirty());
            this.$refs.form.addEventListener('change', () => this.evaluateDirty());
        });
    },
    destroy() {
        if (this.beforeUnloadHandler) {
            window.removeEventListener('beforeunload', this.beforeUnloadHandler);
        }
    }
}" x-ref="form" @submit="handleSubmit($event)" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <section class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5">
        <div class="mb-4">
            <h3 class="text-base font-semibold text-gray-900">Data Permission Utama</h3>
            <p class="text-sm text-gray-500">Definisikan nama *namespace permission* baru.</p>
        </div>

        <div class="grid grid-cols-1 gap-5">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Permission <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $permission->name ?? '') }}"
                    placeholder="Contoh: module.action (contoh: posts.create)" required aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                    @if ($errors->has('name')) aria-describedby="name-error" @endif
                    class="{{ $inputBaseClass }} {{ $inputStateClass('name') }} lowercase"
                    oninput="this.value = this.value.toLowerCase().replace(/[^a-z0-9_.-]/g, '')">
                <p class="mt-1 text-xs text-gray-500">Sesuai konvensi standar: tanpa spasi, menggunakan karakter alfanumerik (titik diperbolehkan untuk domain.action).</p>
                @error('name')
                    <p id="name-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5">
        <div class="mb-4">
            <h3 class="text-base font-semibold text-gray-900">Penugasan Role Tersinkronisasi</h3>
            <p class="text-sm text-gray-500">Role apa saja yang akan langsung terhubung (*auto-attached*) dengan hak izin tindakan ini?</p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:grid-cols-3">
            @foreach($availableRoles as $rol)
                <label class="cursor-pointer relative flex items-start">
                    <div class="flex items-center h-5">
                        <input type="checkbox" name="roles[]" value="{{ $rol->name }}" 
                            class="h-4 w-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500"
                            {{ (is_array(old('roles')) && in_array($rol->name, old('roles'))) || (old('_token') === null && in_array($rol->name, $permissionRoles)) ? 'checked' : '' }}>
                    </div>
                    <div class="ml-3 text-sm flex flex-col">
                        <span class="font-medium text-gray-700">{{ $rol->name }}</span>
                    </div>
                </label>
            @endforeach
        </div>

        @if($availableRoles->isEmpty())
            <div class="text-sm text-gray-500 italic mt-2">Belum ada role tersedia di database.</div>
        @endif
    </section>

    <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-4 sm:flex-row">
        <a href="{{ route('operator.permissions.index') }}"
            @click="if (dirty && !confirm('Perubahan belum disimpan. Tetap keluar dari halaman ini?')) { $event.preventDefault(); }"
            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
            Batal
        </a>

        <button type="submit" :disabled="isSubmitting"
            class="inline-flex items-center justify-center rounded-lg border border-transparent bg-primary-600 px-4 py-2 text-sm font-medium text-white transition-colors focus:outline-none focus:ring-2 focus:ring-primary-600 focus:ring-offset-2"
            :class="isSubmitting ? 'cursor-not-allowed opacity-80' : 'hover:bg-primary-700'">
            <svg x-show="isSubmitting" class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor" x-cloak>
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span x-text="isSubmitting ? '{{ $loadingLabel }}' : '{{ $submitLabel }}'"></span>
        </button>
    </div>
</form>
