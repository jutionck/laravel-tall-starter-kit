<?php
    $menu = $menu ?? null;
    $isEdit = isset($menu);
    $action = $isEdit ? route('operator.menus.update', $menu) : route('operator.menus.store');
    $submitLabel = $isEdit ? 'Simpan Perubahan' : 'Simpan Menu';
    $loadingLabel = $isEdit ? 'Menyimpan Perubahan...' : 'Menyimpan Data...';

    $inputBaseClass = 'mt-1.5 block w-full rounded-lg border sm:text-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2';
    $inputStateClass = fn(string $field) => $errors->has($field)
        ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500/30'
        : 'border-gray-300 placeholder-gray-400 focus:border-primary-500 focus:ring-primary-500/20';

    $parentMenus = App\Models\NavigationMenu::whereNull('parent_id')->get();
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
            <h3 class="text-base font-semibold text-gray-900">Spesifikasi Navigasi</h3>
            <p class="text-sm text-gray-500">Isi detail yang akan ditampilkan secara interaktif di sidebar.</p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Menu <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="<?php echo e(old('name', $menu->name ?? '')); ?>"
                    placeholder="Contoh: Dasbor Pegawai" required aria-invalid="<?php echo e($errors->has('name') ? 'true' : 'false'); ?>"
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
                <label for="route" class="block text-sm font-medium text-gray-700">Route Laravel / URL Target</label>
                <input type="text" name="route" id="route" value="<?php echo e(old('route', $menu->route ?? '')); ?>"
                    placeholder="Contoh: operator.dashboard" aria-invalid="<?php echo e($errors->has('route') ? 'true' : 'false'); ?>"
                    <?php if($errors->has('route')): ?> aria-describedby="route-error" <?php endif; ?>
                    class="<?php echo e($inputBaseClass); ?> <?php echo e($inputStateClass('route')); ?> font-mono text-sm">
                <p class="mt-1 text-xs text-gray-500">Dapat dikosongkan jika menu ini adalah tipe Dropdown Parent.</p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['route'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p id="route-error" class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div>
                <label for="parent_id" class="block text-sm font-medium text-gray-700">Parent Menu (Opsional)</label>
                <select name="parent_id" id="parent_id" class="<?php echo e($inputBaseClass); ?> <?php echo e($inputStateClass('parent_id')); ?>">
                    <option value="">Sebagai Menu Utama (Tidak Punya Parent)</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $parentMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isEdit || $parent->id !== $menu->id): ?>
                            <option value="<?php echo e($parent->id); ?>" <?php echo e(old('parent_id', $menu->parent_id ?? '') == $parent->id ? 'selected' : ''); ?>>
                                <?php echo e($parent->name); ?>

                            </option>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
                <p class="mt-1 text-xs text-gray-500">Pilih menu lain untuk menjadikan menu ini sebagai Sub-Menu (Child).</p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['parent_id'];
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
                <label for="order" class="block text-sm font-medium text-gray-700">Urutan (Order) <span class="text-red-500">*</span></label>
                <input type="number" name="order" id="order" value="<?php echo e(old('order', $menu->order ?? 0)); ?>"
                    required aria-invalid="<?php echo e($errors->has('order') ? 'true' : 'false'); ?>"
                    <?php if($errors->has('order')): ?> aria-describedby="order-error" <?php endif; ?>
                    class="<?php echo e($inputBaseClass); ?> <?php echo e($inputStateClass('order')); ?>">
                <p class="mt-1 text-xs text-gray-500">Semakin kecil angkanya, muncul semakin di atas sidebar.</p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['order'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p id="order-error" class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="md:col-span-2">
                <label for="permission_name" class="block text-sm font-medium text-gray-700">Syarat Permission Akses</label>
                <input type="text" name="permission_name" id="permission_name" value="<?php echo e(old('permission_name', $menu->permission_name ?? '')); ?>"
                    placeholder="Contoh: operator.menus.manage" aria-invalid="<?php echo e($errors->has('permission_name') ? 'true' : 'false'); ?>"
                    <?php if($errors->has('permission_name')): ?> aria-describedby="permission_name-error" <?php endif; ?>
                    class="<?php echo e($inputBaseClass); ?> <?php echo e($inputStateClass('permission_name')); ?> font-mono text-sm">
                <p class="mt-1 text-xs text-gray-500">Kosongkan jika menu ini bebas diakses semua akun yang sedang aktif.</p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['permission_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p id="permission_name-error" class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="md:col-span-2">
                <label for="icon" class="block text-sm font-medium text-gray-700">SVG Icon Code</label>
                <textarea name="icon" id="icon" rows="3"
                    placeholder="<svg>...</svg>"
                    class="<?php echo e($inputBaseClass); ?> <?php echo e($inputStateClass('icon')); ?> font-mono text-sm"><?php echo e(old('icon', $menu->icon ?? '')); ?></textarea>
                <p class="mt-1 text-xs text-gray-500">Ambil string SVG *Heroicons* atau icon lain (rekomendasi tanpa atribut width dan height).</p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['icon'];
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
        </div>
    </section>

    <section class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5">
        <div class="mb-4">
            <h3 class="text-base font-semibold text-gray-900">Publikasi (Penempatan)</h3>
        </div>

        <?php
            $activeValue = old('is_active', $isEdit ? ($menu->is_active ? '1' : '0') : '1');
        ?>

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
                        <span class="block text-sm font-medium text-gray-700 peer-checked:text-primary-900">Tampilkan</span>
                        <span class="block text-xs text-gray-500 peer-checked:text-primary-700">Muncul di sistem (sesuai permission).</span>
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
                        <span class="block text-sm font-medium text-gray-700 peer-checked:text-red-900">Sembunyikan</span>
                        <span class="block text-xs text-gray-500 peer-checked:text-red-700">Dimatikan paksa dari database.</span>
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

    <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-4 sm:flex-row">
        <a href="<?php echo e(route('operator.menus.index')); ?>"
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
            <span x-text="isSubmitting ? '<?php echo e($loadingLabel); ?>' : '<?php echo e($submitLabel); ?>'"></span>
        </button>
    </div>
</form>
<?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/operator/menus/_form.blade.php ENDPATH**/ ?>