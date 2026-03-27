<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal91a231a9270579fa1ae9246bd51fb785 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91a231a9270579fa1ae9246bd51fb785 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.page-header','data' => ['title' => 'Atur Role Pengguna','description' => 'Pilih satu atau lebih role untuk pengguna ini.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Atur Role Pengguna','description' => 'Pilih satu atau lebih role untuk pengguna ini.']); ?>
         <?php $__env->slot('breadcrumbs', null, []); ?> 
            <li class="inline-flex items-center">
                <a href="<?php echo e(route('operator.dashboard')); ?>"
                    class="inline-flex items-center transition-colors hover:text-primary-600">
                    <svg class="mr-2 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                        </path>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 md:ml-2">Master</span>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <a href="<?php echo e(route('operator.user-roles.index')); ?>"
                        class="ml-1 transition-colors hover:text-primary-600 md:ml-2">Role Pengguna</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 font-medium text-gray-800 md:ml-2">Edit</span>
                </div>
            </li>
         <?php $__env->endSlot(); ?>

        <a href="<?php echo e(route('operator.user-roles.index')); ?>"
            class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
            <i class="fa-solid fa-arrow-left mr-2 text-[14px]"></i>
            Kembali
        </a>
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

    <?php if (isset($component)) { $__componentOriginalf0f1fec06bd7947ac47849c1a70666a4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf0f1fec06bd7947ac47849c1a70666a4 = $attributes; } ?>
<?php $component = App\View\Components\Ui\DataCard::resolve(['title' => 'Role: '.e($user->name).'','description' => 'Email: '.e($user->email).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\DataCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
        <form method="POST" action="<?php echo e(route('operator.user-roles.update', $user)); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <?php
                $selectedRoleValues = old('roles');
                if (!is_array($selectedRoleValues)) {
                    $selectedRoleValues = $selectedRoles;
                }
            ?>

            <div class="rounded-xl border border-primary-100 bg-primary-50/70 p-4 sm:p-5">
                <h3 class="text-sm font-semibold text-primary-900">Catatan</h3>
                <p class="mt-1 text-sm text-primary-800">
                    Jika role <span class="font-semibold">Reviewer</span> dipilih, role
                    <span class="font-semibold">Dosen</span> akan ditambahkan otomatis.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $roleOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $checked = in_array($option['name'], $selectedRoleValues, true);
                        $checkedClass = match ($option['name']) {
                            'operator' => 'border-blue-500 bg-blue-50',
                            'dosen' => 'border-emerald-500 bg-emerald-50',
                            'reviewer' => 'border-amber-500 bg-amber-50',
                            'kepala_p3m' => 'border-purple-500 bg-purple-50',
                            default => 'border-primary-500 bg-primary-50',
                        };
                    ?>
                    <label class="cursor-pointer" x-data="{ checked: <?php echo e($checked ? 'true' : 'false'); ?> }">
                        <input type="checkbox" name="roles[]" value="<?php echo e($option['name']); ?>" class="sr-only"
                            x-model="checked" <?php echo e($checked ? 'checked' : ''); ?>>
                        <div class="rounded-xl border-2 border-gray-200 p-4 transition-all duration-200"
                            :class="checked ? '<?php echo e($checkedClass); ?>' : 'border-gray-200 bg-white'">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-gray-800"><?php echo e($option['label']); ?></span>
                                <span
                                    class="inline-flex h-5 w-5 items-center justify-center rounded-full border-2 transition-all duration-200"
                                    :class="checked ? 'border-primary-600 bg-primary-600 text-white' : 'border-gray-300 text-transparent'">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['roles'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-sm text-red-600"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['roles.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-sm text-red-600"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="flex justify-end gap-2 border-t border-gray-100 pt-4">
                <a href="<?php echo e(route('operator.user-roles.index')); ?>"
                    class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center rounded-lg border border-primary-600 bg-primary-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-primary-700">
                    Simpan Role
                </button>
            </div>
        </form>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf0f1fec06bd7947ac47849c1a70666a4)): ?>
<?php $attributes = $__attributesOriginalf0f1fec06bd7947ac47849c1a70666a4; ?>
<?php unset($__attributesOriginalf0f1fec06bd7947ac47849c1a70666a4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf0f1fec06bd7947ac47849c1a70666a4)): ?>
<?php $component = $__componentOriginalf0f1fec06bd7947ac47849c1a70666a4; ?>
<?php unset($__componentOriginalf0f1fec06bd7947ac47849c1a70666a4); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/operator/user-roles/edit.blade.php ENDPATH**/ ?>