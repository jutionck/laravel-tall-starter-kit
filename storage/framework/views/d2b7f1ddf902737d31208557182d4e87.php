<?php
    $role = $role ?? null;
    $isEdit = isset($role);
    $action = $isEdit ? route('operator.roles.update', $role) : route('operator.roles.store');
    $submitLabel = $isEdit ? 'Simpan Perubahan' : 'Simpan Role';
    $loadingLabel = $isEdit ? 'Menyimpan Perubahan...' : 'Menyimpan Data...';

    $inputBaseClass = 'mt-1.5 block w-full rounded-lg border sm:text-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2';
    $inputStateClass = fn(string $field) => $errors->has($field)
        ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500/30'
        : 'border-gray-300 placeholder-gray-400 focus:border-primary-500 focus:ring-primary-500/20';

    $availablePermissions = Spatie\Permission\Models\Permission::all();
    $rolePermissions = $isEdit ? $role->permissions->pluck('name')->toArray() : [];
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
            <h3 class="text-base font-semibold text-gray-900">Data Role Utama</h3>
            <p class="text-sm text-gray-500">Isi identifikasi utama untuk role tersebut.</p>
        </div>

        <div class="grid grid-cols-1 gap-5">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Role <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="<?php echo e(old('name', $role->name ?? '')); ?>"
                    placeholder="Contoh: author, moderator..." required aria-invalid="<?php echo e($errors->has('name') ? 'true' : 'false'); ?>"
                    <?php if($errors->has('name')): ?> aria-describedby="name-error" <?php endif; ?>
                    class="<?php echo e($inputBaseClass); ?> <?php echo e($inputStateClass('name')); ?> lowercase"
                    oninput="this.value = this.value.toLowerCase().replace(/[^a-z0-9_-]/g, '')">
                <p class="mt-1 text-xs text-gray-500">Nama role format lowercase, alfanumerik, strip/underscore tanpa spasi.</p>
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
        </div>
    </section>

    <section class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5">
        <div class="mb-4">
            <h3 class="text-base font-semibold text-gray-900">Hak Akses (Permissions) Terkait Role</h3>
            <p class="text-sm text-gray-500">Ceklis hak akses spesifik yang ingin diberikan pada anggota Role ini.</p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:grid-cols-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $availablePermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="cursor-pointer relative flex items-start">
                    <div class="flex items-center h-5">
                        <input type="checkbox" name="permissions[]" value="<?php echo e($permission->name); ?>" 
                            class="h-4 w-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500"
                            <?php echo e((is_array(old('permissions')) && in_array($permission->name, old('permissions'))) || (old('_token') === null && in_array($permission->name, $rolePermissions)) ? 'checked' : ''); ?>>
                    </div>
                    <div class="ml-3 text-sm flex flex-col">
                        <span class="font-medium text-gray-700"><?php echo e($permission->name); ?></span>
                    </div>
                </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($availablePermissions->isEmpty()): ?>
            <div class="text-sm text-gray-500 italic mt-2">Belum ada permission tersedia di database.</div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>

    <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-4 sm:flex-row">
        <a href="<?php echo e(route('operator.roles.index')); ?>"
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
<?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/operator/roles/_form.blade.php ENDPATH**/ ?>