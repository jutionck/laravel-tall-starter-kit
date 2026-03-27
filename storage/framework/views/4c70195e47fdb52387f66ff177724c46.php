<?php
    $account = $account ?? null;
    $isEdit = isset($account);
    $action = $isEdit ? route('operator.accounts.update', $account) : route('operator.accounts.store');
    $submitLabel = $isEdit ? 'Simpan Perubahan' : 'Simpan Data Akun';
    $loadingLabel = $isEdit ? 'Menyimpan Perubahan...' : 'Menyimpan Data...';
    $activeValue = old('is_active', $isEdit ? ($account->is_active ? '1' : '0') : '1');
    $roleValue = old('role', $isEdit ? $account->roles->pluck('name')->first() : 'operator');

    $inputBaseClass =
        'mt-1.5 block w-full rounded-lg border sm:text-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2';
    $inputStateClass = fn(string $field) => $errors->has($field)
        ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500/30'
        : 'border-gray-300 placeholder-gray-400 focus:border-primary-500 focus:ring-primary-500/20';
?>

<form method="POST" action="<?php echo e($action); ?>" x-data="{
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
    <?php echo csrf_field(); ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isEdit): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <section class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5">
        <div class="mb-4">
            <h3 class="text-base font-semibold text-gray-900">Data Akun</h3>
            <p class="text-sm text-gray-500">Atur profil login dan hak akses pengguna.</p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap <span
                        class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="<?php echo e(old('name', $account->name ?? '')); ?>"
                    placeholder="Nama Lengkap" required aria-invalid="<?php echo e($errors->has('name') ? 'true' : 'false'); ?>"
                    <?php if($errors->has('name')): ?> aria-describedby="name-error" <?php endif; ?>
                    class="<?php echo e($inputBaseClass); ?> <?php echo e($inputStateClass('name')); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p id="name-error" class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-700">Role <span
                        class="text-red-500">*</span></label>
                <?php if (isset($component)) { $__componentOriginal231e2c645bf8af0c5c05a5dc5a94c862 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal231e2c645bf8af0c5c05a5dc5a94c862 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.select','data' => ['id' => 'role','name' => 'role','options' => $roleOptions,'placeholder' => 'Pilih role','variant' => 'form','value' => $roleValue,'class' => 'w-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'role','name' => 'role','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($roleOptions),'placeholder' => 'Pilih role','variant' => 'form','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($roleValue),'class' => 'w-full']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal231e2c645bf8af0c5c05a5dc5a94c862)): ?>
<?php $attributes = $__attributesOriginal231e2c645bf8af0c5c05a5dc5a94c862; ?>
<?php unset($__attributesOriginal231e2c645bf8af0c5c05a5dc5a94c862); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal231e2c645bf8af0c5c05a5dc5a94c862)): ?>
<?php $component = $__componentOriginal231e2c645bf8af0c5c05a5dc5a94c862; ?>
<?php unset($__componentOriginal231e2c645bf8af0c5c05a5dc5a94c862); ?>
<?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email <span
                        class="text-red-500">*</span></label>
                <input type="email" name="email" id="email" value="<?php echo e(old('email', $account->email ?? '')); ?>"
                    placeholder="Email" required aria-invalid="<?php echo e($errors->has('email') ? 'true' : 'false'); ?>"
                    <?php if($errors->has('email')): ?> aria-describedby="email-error" <?php endif; ?>
                    class="<?php echo e($inputBaseClass); ?> <?php echo e($inputStateClass('email')); ?> lowercase">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p id="email-error" class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">No. HP/Whatsapp</label>
                <input type="text" name="phone" id="phone" value="<?php echo e(old('phone', $account->phone ?? '')); ?>"
                    placeholder="08..." aria-invalid="<?php echo e($errors->has('phone') ? 'true' : 'false'); ?>"
                    <?php if($errors->has('phone')): ?> aria-describedby="phone-error" <?php endif; ?>
                    class="<?php echo e($inputBaseClass); ?> <?php echo e($inputStateClass('phone')); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p id="phone-error" class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">Username <span
                        class="text-red-500">*</span></label>
                <input type="text" name="username" id="username"
                    value="<?php echo e(old('username', $account->username ?? '')); ?>" placeholder="Username"
                    oninput="this.value = this.value.toLowerCase().replace(/\\s+/g, '')" required
                    aria-invalid="<?php echo e($errors->has('username') ? 'true' : 'false'); ?>"
                    <?php if($errors->has('username')): ?> aria-describedby="username-error" <?php endif; ?>
                    class="<?php echo e($inputBaseClass); ?> <?php echo e($inputStateClass('username')); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p id="username-error" class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isEdit): ?>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" id="password" placeholder="Kosongkan jika tidak diubah"
                        aria-invalid="<?php echo e($errors->has('password') ? 'true' : 'false'); ?>"
                        <?php if($errors->has('password')): ?> aria-describedby="password-error" <?php endif; ?>
                        class="<?php echo e($inputBaseClass); ?> <?php echo e($inputStateClass('password')); ?>">
                    <p class="mt-1 text-xs text-gray-500">Isi hanya jika ingin mengganti password.</p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p id="password-error" class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php else: ?>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password <span
                            class="text-red-500">*</span></label>
                    <input type="password" name="password" id="password" placeholder="Minimal 8 karakter" required
                        aria-invalid="<?php echo e($errors->has('password') ? 'true' : 'false'); ?>"
                        <?php if($errors->has('password')): ?> aria-describedby="password-error" <?php endif; ?>
                        class="<?php echo e($inputBaseClass); ?> <?php echo e($inputStateClass('password')); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p id="password-error" class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5">
        <div class="mb-4">
            <h3 class="text-base font-semibold text-gray-900">Publikasi</h3>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <label class="cursor-pointer">
                <input type="radio" name="is_active" value="1" class="peer sr-only"
                    <?php echo e($activeValue === '1' ? 'checked' : ''); ?>>
                <div
                    class="flex items-center rounded-lg border-2 border-gray-200 p-3 transition-all duration-200 peer-checked:border-primary-500 peer-checked:bg-primary-50">
                    <div
                        class="flex h-5 w-5 items-center justify-center rounded-full border-2 border-gray-300 transition-all duration-200 peer-checked:border-primary-600 peer-checked:bg-primary-600">
                        <div class="h-2.5 w-2.5 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                    </div>
                    <div class="ml-3">
                        <span class="block text-sm font-medium text-gray-700 peer-checked:text-primary-900">Publish</span>
                        <span class="block text-xs text-gray-500 peer-checked:text-primary-700">Data ditampilkan.</span>
                    </div>
                </div>
            </label>

            <label class="cursor-pointer">
                <input type="radio" name="is_active" value="0" class="peer sr-only"
                    <?php echo e($activeValue === '0' ? 'checked' : ''); ?>>
                <div
                    class="flex items-center rounded-lg border-2 border-gray-200 p-3 transition-all duration-200 peer-checked:border-red-500 peer-checked:bg-red-50">
                    <div
                        class="flex h-5 w-5 items-center justify-center rounded-full border-2 border-gray-300 transition-all duration-200 peer-checked:border-red-600 peer-checked:bg-red-600">
                        <div class="h-2.5 w-2.5 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                    </div>
                    <div class="ml-3">
                        <span class="block text-sm font-medium text-gray-700 peer-checked:text-red-900">Unpublish</span>
                        <span class="block text-xs text-gray-500 peer-checked:text-red-700">Data disembunyikan.</span>
                    </div>
                </div>
            </label>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['is_active'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>

    <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-2 sm:flex-row">
        <a href="<?php echo e(route('operator.accounts.index')); ?>"
            @click="if (dirty && !confirm('Perubahan belum disimpan. Tetap keluar dari halaman ini?')) { $event.preventDefault(); }"
            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
            Batal
        </a>

        <button type="submit" :disabled="isSubmitting"
            class="inline-flex items-center justify-center rounded-lg border border-transparent bg-primary-600 px-4 py-2 text-sm font-medium text-white transition-colors focus:outline-none focus:ring-2 focus:ring-primary-600 focus:ring-offset-2"
            :class="isSubmitting ? 'cursor-not-allowed opacity-80' : 'hover:bg-primary-700'">
            <svg x-show="isSubmitting" class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                x-cloak>
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            <span x-text="isSubmitting ? '<?php echo e($loadingLabel); ?>' : '<?php echo e($submitLabel); ?>'"></span>
        </button>
    </div>
</form>
<?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/operator/accounts/_form.blade.php ENDPATH**/ ?>