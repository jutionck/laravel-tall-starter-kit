<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal91a231a9270579fa1ae9246bd51fb785 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91a231a9270579fa1ae9246bd51fb785 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.page-header','data' => ['title' => 'Pengaturan Sistem','description' => 'Halaman pengaturan sistem operator.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pengaturan Sistem','description' => 'Halaman pengaturan sistem operator.']); ?>
         <?php $__env->slot('breadcrumbs', null, []); ?> 
            <li class="inline-flex items-center">
                <a href="<?php echo e(route('operator.dashboard')); ?>"
                    class="inline-flex items-center hover:text-primary-600 transition-colors">
                    Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 md:ml-2 font-medium text-gray-800">Pengaturan Sistem</span>
                </div>
            </li>
         <?php $__env->endSlot(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91a231a9270579fa1ae9246bd51fb785)): ?>
<?php $attributes = $__attributesOriginal91a231a9270579fa1ae9246bd51fb785; ?>
<?php unset($__attributesOriginal91a231a9270579fa1ae9246bd51fb785); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91a231a9270579fa1ae9246bd51fb785)): ?>
<?php $component = $__componentOriginal91a231a9270579fa1ae9246bd51fb785; ?>
<?php unset($__componentOriginal91a231a9270579fa1ae9246bd51fb785); ?>
<?php endif; ?>

    <?php
        $uploadMaxMb = (int) old(
            'upload_max_mb',
            $settings[\App\Services\SystemSettingService::KEY_UPLOAD_MAX_MB] ?? 2,
        );
        $activeTheme = (string) old(
            'theme_color',
            $settings[\App\Services\SystemSettingService::KEY_THEME_COLOR] ?? 'blue'
        );
        $backupCount = count($backupFiles ?? []);
    ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3500)"
            class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            <div class="flex items-start gap-2">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span><?php echo e(session('success')); ?></span>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3500)"
            class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <div class="flex items-start gap-2">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span><?php echo e(session('error')); ?></span>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3500)"
            class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <div class="flex items-start gap-2">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                </svg>
                <span>Pengaturan belum tersimpan. Periksa kembali input yang ditandai.</span>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="mb-6 rounded-2xl border border-gray-200 bg-gradient-to-r from-primary-50/70 via-white to-white p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-gray-900">Ringkasan Pengaturan</h2>
                <p class="mt-1 text-sm text-gray-600">Kelola batas upload proposal dan utilitas backup/restore database.</p>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span
                    class="inline-flex items-center rounded-full border border-primary-200 bg-primary-50 px-3 py-1 font-medium text-primary-700">
                    Batas Upload: <?php echo e($uploadMaxMb); ?> MB
                </span>
                <span
                    class="inline-flex items-center rounded-full border border-gray-200 bg-white px-3 py-1 font-medium text-gray-700">
                    Backup tersimpan: <?php echo e($backupCount); ?>

                </span>
            </div>
        </div>
    </div>

    <div class="mb-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 flex flex-col shadow-sm hover:shadow transition-shadow">
            <div class="flex items-center gap-2">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-100 text-primary-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l-4-4m4 4l4-4" />
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-gray-900">Batas Maksimal Upload File</h2>
            </div>
            <p class="mt-1 text-sm text-gray-600 mb-6">
                Nilai ini dipakai sebagai batasan ukuran semua file yang diunggah ke dalam sistem.
            </p>

            <form action="<?php echo e(route('operator.settings.update')); ?>" method="POST" class="flex-1 flex flex-col">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="flex-1">
                    <label for="upload_max_mb" class="block text-sm font-medium text-gray-700">
                        Maksimal ukuran file (MB)
                    </label>
                    <input type="number" id="upload_max_mb" name="upload_max_mb" value="<?php echo e($uploadMaxMb); ?>"
                        min="1" max="20" step="1"
                        class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 sm:text-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2 <?php echo e($errors->has('upload_max_mb')
                            ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500/25'
                            : 'border-gray-300 placeholder-gray-400 focus:border-primary-500 focus:ring-primary-500/20'); ?>">
                    <p class="mt-1 text-xs text-gray-500">Rentang yang disarankan: 2 - 10 MB.</p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['upload_max_mb'];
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

                <div class="flex items-center gap-2 pt-6 mt-auto">
                    <button type="submit"
                        class="inline-flex items-center rounded-lg border border-primary-600 bg-primary-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-primary-700">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 flex flex-col shadow-sm hover:shadow transition-shadow">
            <div class="flex items-center gap-2 mb-1">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-100 text-indigo-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-gray-900">Personalisasi Tema Visual</h2>
            </div>
            
            <p class="text-sm leading-relaxed text-gray-600 mb-6">
                Pilih skema warna utama untuk antarmuka sistem Anda.
            </p>
            
            <form action="<?php echo e(route('operator.settings.update')); ?>" method="POST" class="flex-1 flex flex-col"
                x-data="{ 
                    selectedTheme: '<?php echo e($activeTheme); ?>'
                }">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                
                <div class="flex flex-wrap items-center justify-around gap-4 sm:gap-5 flex-1 relative mt-2 mb-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $availableThemes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $themeInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="relative flex flex-col items-center cursor-pointer group select-none">
                            <input type="radio" name="theme_color" value="<?php echo e($key); ?>" class="peer sr-only"
                                x-model="selectedTheme" <?php echo e($activeTheme === $key ? 'checked' : ''); ?>>
                            
                            <div class="relative flex h-14 w-14 sm:h-16 sm:w-16 items-center justify-center rounded-full shadow-sm ring-4 ring-transparent transition-all duration-300 peer-checked:scale-110 peer-focus-visible:ring-gray-300 hover:shadow-md"
                                :class="selectedTheme === '<?php echo e($key); ?>' ? 'ring-gray-200 shadow-md scale-110' : 'hover:scale-105'"
                                style="background-color: <?php echo e($themeInfo['color']); ?>;">
                                
                                <div class="absolute inset-0 rounded-full opacity-30" style="background-image: linear-gradient(135deg, rgba(255,255,255,0.6) 0%, transparent 100%);"></div>
                                
                                <svg class="relative z-10 h-6 w-6 sm:h-8 sm:w-8 text-white transition-all duration-300"
                                    :class="selectedTheme === '<?php echo e($key); ?>' ? 'opacity-100 scale-100' : 'opacity-0 scale-50'"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <span class="mt-3 text-[10px] sm:text-xs font-bold tracking-wider uppercase transition-colors text-center"
                                :class="selectedTheme === '<?php echo e($key); ?>' ? 'text-gray-900' : 'text-gray-400 group-hover:text-gray-600'">
                                <?php echo e(explode(' ', $themeInfo['label'])[0]); ?>

                            </span>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['theme_color'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="mt-3 flex items-center gap-2 text-sm text-red-600 font-medium">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                        </svg>
                        <p><?php echo e($message); ?></p>
                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="flex items-center justify-between pt-6 mt-auto">
                    <button type="submit"
                        class="inline-flex items-center rounded-lg border border-primary-600 bg-primary-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-primary-700">
                        Terapkan Tema
                    </button>
                    
                    <div class="hidden sm:block text-right">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $availableThemes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $themeInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div x-show="selectedTheme === '<?php echo e($key); ?>'" style="color: <?php echo e($themeInfo['color']); ?>; display: none;" class="text-sm font-bold uppercase tracking-widest">
                                <?php echo e($themeInfo['label']); ?>

                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>



    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-6">
            <div class="flex items-center gap-2">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 7h16M4 12h16M4 17h16M9 7v10M15 7v10" />
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-gray-900">Backup Database</h2>
            </div>
            <p class="mt-1 text-sm text-gray-600">
                Membuat salinan database dalam format SQL. Fitur ini membutuhkan utilitas mysqldump di server.
            </p>

            <form action="<?php echo e(route('operator.settings.backup-db')); ?>" method="POST" class="mt-4">
                <?php echo csrf_field(); ?>
                <button type="button" x-on:click="$dispatch('open-modal', 'backup-database-confirm')"
                    class="inline-flex items-center rounded-lg border border-primary-600 bg-primary-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-primary-700">
                    Buat Backup Sekarang
                </button>
            </form>

            <div class="mt-4 border-t border-gray-100 pt-4">
                <p class="text-sm font-medium text-gray-700">Riwayat Backup</p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($backupFiles)): ?>
                    <ul class="mt-2 max-h-72 space-y-2 overflow-auto pr-1 text-sm">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $backupFiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li
                                class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-gray-100 bg-gray-50/60 px-3 py-2">
                                <div>
                                    <p class="font-medium text-gray-800"><?php echo e($file['name']); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo e($file['updated_at']); ?> •
                                        <?php echo e(number_format(($file['size'] ?? 0) / 1024, 0, ',', '.')); ?> KB</p>
                                </div>
                                <a href="<?php echo e(route('operator.settings.download-backup-db', ['filename' => $file['name']])); ?>"
                                    class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50">
                                    Unduh
                                </a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </ul>
                <?php else: ?>
                    <div
                        class="mt-2 rounded-lg border border-dashed border-gray-300 bg-gray-50 px-3 py-4 text-sm text-gray-500">
                        Belum ada file backup.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6" x-data="{
            restoreFileName: '',
            restoreFileSizeLabel: '',
            restoreError: '',
            hasValidRestoreFile: false,
            dragOver: false,
            isRestoreSubmitting: false,
            restoreToken: '',
            restorePoller: null,
            restoreCompletionHandled: false,
            restoreAutoReloadTimer: null,
            restoreStartUrl: <?php echo \Illuminate\Support\Js::from(route('operator.settings.restore-db.start'))->toHtml() ?>,
            restoreStatusUrlTemplate: <?php echo \Illuminate\Support\Js::from(route('operator.settings.restore-db.status', ['token' => '__TOKEN__']))->toHtml() ?>,
            formatSize(bytes) {
                const size = Number(bytes || 0);
                if (size >= 1024 * 1024) {
                    return `${(size / (1024 * 1024)).toFixed(2)} MB`;
                }
                if (size >= 1024) {
                    return `${Math.round(size / 1024)} KB`;
                }
                return `${size} B`;
            },
            handleRestoreFileChange(event) {
                const input = event?.target;
                if (!(input instanceof HTMLInputElement)) {
                    return;
                }
        
                const file = input.files?.[0];
                if (!file) {
                    this.restoreFileName = '';
                    this.restoreFileSizeLabel = '';
                    this.restoreError = '';
                    this.hasValidRestoreFile = false;
                    return;
                }
        
                const lowerName = String(file.name || '').toLowerCase();
                const isSqlFile = lowerName.endsWith('.sql') || lowerName.endsWith('.txt');
                if (!isSqlFile) {
                    input.value = '';
                    this.restoreFileName = '';
                    this.restoreFileSizeLabel = '';
                    this.restoreError = 'File restore harus berformat .sql.';
                    this.hasValidRestoreFile = false;
                    return;
                }
        
                const maxBytes = 50 * 1024 * 1024;
                if (Number(file.size || 0) > maxBytes) {
                    input.value = '';
                    this.restoreFileName = '';
                    this.restoreFileSizeLabel = '';
                    this.restoreError = `Ukuran file restore maksimal 50 MB. File dipilih: ${this.formatSize(file.size)}.`;
                    this.hasValidRestoreFile = false;
                    return;
                }
        
                this.restoreFileName = file.name;
                this.restoreFileSizeLabel = this.formatSize(file.size);
                this.restoreError = '';
                this.hasValidRestoreFile = true;
            },
            openRestoreFilePicker() {
                this.$refs.restoreFileInput?.click();
            },
            clearRestoreFile() {
                if (this.$refs.restoreFileInput) {
                    this.$refs.restoreFileInput.value = '';
                }
                this.restoreFileName = '';
                this.restoreFileSizeLabel = '';
                this.restoreError = '';
                this.hasValidRestoreFile = false;
                this.dragOver = false;
            },
            emitRestoreProgress(status, progress, message) {
                window.dispatchEvent(new CustomEvent('restore-progress-update', {
                    detail: {
                        status,
                        progress,
                        message,
                    },
                }));
            },
            buildStatusUrl(token) {
                return this.restoreStatusUrlTemplate.replace('__TOKEN__', encodeURIComponent(token));
            },
            stopRestorePolling() {
                if (this.restorePoller) {
                    clearInterval(this.restorePoller);
                    this.restorePoller = null;
                }
            },
            async refreshRestoreStatus() {
                if (this.restoreToken === '') {
                    return;
                }
        
                try {
                    const response = await fetch(this.buildStatusUrl(this.restoreToken), {
                        headers: {
                            Accept: 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
        
                    if (!response.ok) {
                        return;
                    }
        
                    const status = await response.json();
                    this.emitRestoreProgress(
                        String(status.status ?? 'processing'),
                        Number(status.progress ?? 0),
                        String(status.message ?? 'Restore database sedang diproses...'),
                    );
        
                    if (['completed', 'failed'].includes(String(status.status ?? ''))) {
                        this.stopRestorePolling();
                        this.isRestoreSubmitting = false;
        
                        const normalizedStatus = String(status.status ?? '');
                        if (!this.restoreCompletionHandled && normalizedStatus === 'completed') {
                            this.restoreCompletionHandled = true;
        
                            if (this.restoreAutoReloadTimer) {
                                clearTimeout(this.restoreAutoReloadTimer);
                            }
        
                            this.restoreAutoReloadTimer = setTimeout(() => {
                                this.$dispatch('close-modal', 'restore-database-progress');
                                window.location.reload();
                            }, 1500);
                        }
                    }
                } catch (error) {}
            },
            async submitRestoreAsync(event) {
                event.preventDefault();
        
                if (!this.hasValidRestoreFile || this.restoreError !== '' || this.isRestoreSubmitting) {
                    return;
                }
        
                this.isRestoreSubmitting = true;
                this.restoreToken = '';
                this.restoreCompletionHandled = false;
                this.stopRestorePolling();
        
                if (this.restoreAutoReloadTimer) {
                    clearTimeout(this.restoreAutoReloadTimer);
                    this.restoreAutoReloadTimer = null;
                }
        
                this.$dispatch('close-modal', 'restore-database-confirm');
                this.$dispatch('open-modal', 'restore-database-progress');
                this.emitRestoreProgress('queued', 4, 'Mengunggah file restore...');
        
                try {
                    const formData = new FormData(event.target);
                    const response = await fetch(this.restoreStartUrl, {
                        method: 'POST',
                        headers: {
                            Accept: 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: formData,
                    });
        
                    const payload = await response.json();
        
                    if (!response.ok) {
                        const restoreFileErrors = payload?.errors?.restore_file;
                        if (Array.isArray(restoreFileErrors) && restoreFileErrors.length > 0) {
                            this.restoreError = String(restoreFileErrors[0]);
                        }
        
                        this.emitRestoreProgress(
                            'failed',
                            100,
                            String(payload?.message ?? 'Gagal memulai restore database.'),
                        );
                        this.isRestoreSubmitting = false;
                        return;
                    }
        
                    this.restoreToken = String(payload.token ?? '');
                    this.emitRestoreProgress(
                        String(payload.status ?? 'queued'),
                        Number(payload.progress ?? 5),
                        String(payload.message ?? 'Restore dimulai, menunggu proses background...'),
                    );
        
                    this.restorePoller = setInterval(() => {
                        this.refreshRestoreStatus();
                    }, 2000);
        
                    this.refreshRestoreStatus();
                } catch (error) {
                    this.emitRestoreProgress('failed', 100, 'Terjadi kesalahan jaringan saat memulai restore.');
                    this.isRestoreSubmitting = false;
                }
            },
        }">
            <div class="flex items-center gap-2">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-100 text-red-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h11M9 21V3m12 11H10m6 7v-7" />
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-gray-900">Restore Database</h2>
            </div>
            <p class="mt-1 text-sm text-gray-600">
                Mengembalikan database dari file SQL. Gunakan dengan hati-hati karena data saat ini akan ditimpa.
            </p>

            <form id="restore-db-form" action="<?php echo e(route('operator.settings.restore-db')); ?>" method="POST"
                enctype="multipart/form-data" class="mt-4 space-y-4" x-on:submit="submitRestoreAsync($event)">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="restore_file" class="block text-sm font-medium text-gray-700">File SQL Backup</label>
                    <input type="file" id="restore_file" name="restore_file" accept=".sql,.txt"
                        x-ref="restoreFileInput" x-on:change="handleRestoreFileChange($event)" class="sr-only">

                    <button type="button" x-on:click="openRestoreFilePicker()" x-on:dragover.prevent="dragOver = true"
                        x-on:dragleave.prevent="dragOver = false"
                        x-on:drop.prevent="
                            dragOver = false;
                            const files = $event.dataTransfer?.files;
                            if (files && files.length > 0) {
                                if ($refs.restoreFileInput) {
                                    $refs.restoreFileInput.files = files;
                                }
                                handleRestoreFileChange({ target: $refs.restoreFileInput });
                            }
                        "
                        class="mt-1.5 w-full rounded-xl border-2 border-dashed px-4 py-5 text-left transition"
                        x-bind:class="dragOver
                            ?
                            'border-primary-400 bg-primary-50/70' :
                            restoreError !== '' ?
                            'border-red-300 bg-red-50/60' :
                            hasValidRestoreFile ?
                            'border-emerald-300 bg-emerald-50/60' :
                            'border-gray-300 bg-gray-50/50 hover:border-primary-300 hover:bg-primary-50/40'">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg"
                                x-bind:class="restoreError !== '' ? 'bg-red-100 text-red-600' : hasValidRestoreFile ?
                                    'bg-emerald-100 text-emerald-700' : 'bg-primary-100 text-primary-700'">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16V4m0 0L3 8m4-4l4 4M5 16v1a2 2 0 002 2h10a2 2 0 002-2v-1" />
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-800" x-show="restoreFileName === ''"
                                    x-cloak="false">
                                    Klik atau drag & drop file SQL ke area ini
                                </p>
                                <p class="text-sm font-medium text-gray-800" x-show="restoreFileName !== ''" x-cloak>
                                    <span x-text="restoreFileName"></span>
                                    <span class="text-gray-500" x-text="`(${restoreFileSizeLabel})`"></span>
                                </p>
                                <p class="mt-1 text-xs text-gray-500">Format: .sql/.txt, maksimal 50 MB.</p>
                            </div>
                        </div>
                    </button>

                    <div class="mt-2 flex items-center gap-2" x-show="restoreFileName !== ''" x-cloak>
                        <button type="button" x-on:click="openRestoreFilePicker()"
                            class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50">
                            Ganti File
                        </button>
                        <button type="button" x-on:click="clearRestoreFile()"
                            class="inline-flex items-center rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 transition-colors hover:bg-red-100">
                            Hapus File
                        </button>
                    </div>

                    <p x-show="restoreFileName !== ''" x-cloak class="mt-2 text-sm text-gray-700">
                        File dipilih: <span class="font-medium" x-text="restoreFileName"></span>
                        <span class="text-gray-500" x-text="`(${restoreFileSizeLabel})`"></span>
                    </p>
                    <p x-show="restoreError !== ''" x-cloak class="mt-2 text-sm text-red-600" x-text="restoreError"></p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['restore_file'];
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

                <button type="submit"
                    class="inline-flex items-center rounded-lg border border-red-600 bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700 disabled:cursor-not-allowed disabled:border-gray-300 disabled:bg-gray-300"
                    x-bind:disabled="!hasValidRestoreFile || isRestoreSubmitting"
                    x-on:click.prevent="$dispatch('open-modal', 'restore-database-confirm')">
                    Jalankan Restore
                </button>
            </form>
        </div>
    </div>

    <?php if (isset($component)) { $__componentOriginal7762953202be6518eecd1cfbd075bf2f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7762953202be6518eecd1cfbd075bf2f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.modal','data' => ['name' => 'backup-database-confirm','title' => 'Konfirmasi Backup Database','maxWidth' => 'md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'backup-database-confirm','title' => 'Konfirmasi Backup Database','maxWidth' => 'md']); ?>
        <div class="p-6">
            <div class="flex items-start gap-4">
                <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100">
                    <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 7h16M4 12h16M4 17h16M9 7v10M15 7v10" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900">Buat backup database sekarang?</p>
                    <p class="mt-1 text-sm text-gray-600">
                        Sistem akan men-generate file SQL backup terbaru dan menyimpannya pada daftar backup.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close-modal', 'backup-database-confirm')"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                    Batal
                </button>

                <form action="<?php echo e(route('operator.settings.backup-db')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                        class="inline-flex items-center rounded-lg border border-primary-600 bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                        Ya, Buat Backup
                    </button>
                </form>
            </div>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7762953202be6518eecd1cfbd075bf2f)): ?>
<?php $attributes = $__attributesOriginal7762953202be6518eecd1cfbd075bf2f; ?>
<?php unset($__attributesOriginal7762953202be6518eecd1cfbd075bf2f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7762953202be6518eecd1cfbd075bf2f)): ?>
<?php $component = $__componentOriginal7762953202be6518eecd1cfbd075bf2f; ?>
<?php unset($__componentOriginal7762953202be6518eecd1cfbd075bf2f); ?>
<?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal7762953202be6518eecd1cfbd075bf2f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7762953202be6518eecd1cfbd075bf2f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.modal','data' => ['name' => 'restore-database-confirm','title' => 'Konfirmasi Restore Database','maxWidth' => 'md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'restore-database-confirm','title' => 'Konfirmasi Restore Database','maxWidth' => 'md']); ?>
        <div class="p-6">
            <div class="flex items-start gap-4">
                <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100">
                    <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900">Yakin jalankan restore database?</p>
                    <p class="mt-1 text-sm text-gray-600">
                        Proses restore akan menimpa data aktif. Pastikan Anda sudah membuat backup terbaru sebelum
                        melanjutkan.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close-modal', 'restore-database-confirm')"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                    Batal
                </button>

                <button type="submit" form="restore-db-form"
                    class="inline-flex items-center rounded-lg border border-red-600 bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                    Ya, Jalankan Restore
                </button>
            </div>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7762953202be6518eecd1cfbd075bf2f)): ?>
<?php $attributes = $__attributesOriginal7762953202be6518eecd1cfbd075bf2f; ?>
<?php unset($__attributesOriginal7762953202be6518eecd1cfbd075bf2f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7762953202be6518eecd1cfbd075bf2f)): ?>
<?php $component = $__componentOriginal7762953202be6518eecd1cfbd075bf2f; ?>
<?php unset($__componentOriginal7762953202be6518eecd1cfbd075bf2f); ?>
<?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal7762953202be6518eecd1cfbd075bf2f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7762953202be6518eecd1cfbd075bf2f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.modal','data' => ['name' => 'restore-database-progress','title' => 'Restore Database Berjalan','maxWidth' => 'md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'restore-database-progress','title' => 'Restore Database Berjalan','maxWidth' => 'md']); ?>
        <div class="p-6" x-data="{
            progress: 0,
            status: 'queued',
            message: 'Menunggu proses restore dimulai...',
            initialize() {
                window.addEventListener('restore-progress-update', (event) => {
                    const detail = event?.detail ?? {};
                    this.status = String(detail.status ?? this.status);
                    this.progress = Number(detail.progress ?? this.progress);
                    this.message = String(detail.message ?? this.message);
                });
            },
            isFinished() {
                return ['completed', 'failed'].includes(this.status);
            },
        }" x-init="initialize()">
            <div class="flex items-start gap-4">
                <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-100">
                    <svg class="h-5 w-5 animate-pulse text-primary-600" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                    </svg>
                </div>
                <div class="min-w-0 w-full">
                    <p class="text-sm font-semibold text-gray-900">Sedang memproses restore database...</p>
                    <p class="mt-1 text-sm text-gray-600" x-text="message"></p>

                    <div class="mt-4 h-2 w-full overflow-hidden rounded-full bg-gray-200">
                        <div class="h-full rounded-full bg-primary-600 transition-all duration-500"
                            x-bind:style="`width: ${progress}%`"></div>
                    </div>
                    <p class="mt-2 text-right text-xs font-medium text-gray-600" x-text="`Progress: ${progress}%`"></p>

                    <div class="mt-4 flex items-center justify-end gap-2" x-show="isFinished()" x-cloak>
                        <button type="button" x-on:click="window.location.reload()"
                            class="inline-flex items-center rounded-lg border border-primary-600 bg-primary-600 px-3 py-2 text-xs font-semibold text-white hover:bg-primary-700">
                            Muat Ulang Halaman
                        </button>
                    </div>
                </div>
            </div>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7762953202be6518eecd1cfbd075bf2f)): ?>
<?php $attributes = $__attributesOriginal7762953202be6518eecd1cfbd075bf2f; ?>
<?php unset($__attributesOriginal7762953202be6518eecd1cfbd075bf2f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7762953202be6518eecd1cfbd075bf2f)): ?>
<?php $component = $__componentOriginal7762953202be6518eecd1cfbd075bf2f; ?>
<?php unset($__componentOriginal7762953202be6518eecd1cfbd075bf2f); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/operator/settings/index.blade.php ENDPATH**/ ?>