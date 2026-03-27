<div x-data="{
    perPage: <?php if ((object) ('perPage') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('perPage'->value()); ?>')<?php echo e('perPage'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('perPage'); ?>')<?php endif; ?>.live,
    search: <?php if ((object) ('search') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('search'->value()); ?>')<?php echo e('search'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('search'); ?>')<?php endif; ?>.live
}">
    <?php if (isset($component)) { $__componentOriginalf0f1fec06bd7947ac47849c1a70666a4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf0f1fec06bd7947ac47849c1a70666a4 = $attributes; } ?>
<?php $component = App\View\Components\Ui\DataCard::resolve(['title' => 'Data Role Pengguna'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\DataCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
         <?php $__env->slot('search', null, []); ?> 
            <div class="relative w-full sm:max-w-sm">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m1.35-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input x-model.debounce.500ms="search" type="text" placeholder="Cari pengguna..."
                    class="h-10 w-full rounded-lg border border-gray-300 bg-white py-2 pl-9 pr-9 text-sm text-gray-700 placeholder-gray-400 shadow-sm transition focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                <button type="button" @click="search = ''" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'absolute inset-y-0 right-0 inline-flex items-center pr-3 text-gray-400 transition-colors hover:text-gray-600',
                    'hidden' => $search === '',
                ]); ?>">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
         <?php $__env->endSlot(); ?>

         <?php $__env->slot('perPage', null, []); ?> 
            <?php if (isset($component)) { $__componentOriginal6788ca31a8f8a07a66c38dbd67647a2b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6788ca31a8f8a07a66c38dbd67647a2b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.per-page-control','data' => ['xModel' => 'perPage','value' => $perPage]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.per-page-control'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-model' => 'perPage','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($perPage)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6788ca31a8f8a07a66c38dbd67647a2b)): ?>
<?php $attributes = $__attributesOriginal6788ca31a8f8a07a66c38dbd67647a2b; ?>
<?php unset($__attributesOriginal6788ca31a8f8a07a66c38dbd67647a2b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6788ca31a8f8a07a66c38dbd67647a2b)): ?>
<?php $component = $__componentOriginal6788ca31a8f8a07a66c38dbd67647a2b; ?>
<?php unset($__componentOriginal6788ca31a8f8a07a66c38dbd67647a2b); ?>
<?php endif; ?>
         <?php $__env->endSlot(); ?>

        <div wire:loading.flex
            class="mb-3 items-center gap-2 rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-sm text-blue-700">
            <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9" />
            </svg>
            Memuat data...
        </div>

        <?php if (isset($component)) { $__componentOriginala2ee78a01d5a73c7f553f55acdbac725 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2ee78a01d5a73c7f553f55acdbac725 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Table::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Table::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
             <?php $__env->slot('thead', null, []); ?> 
                <th scope="col"
                    class="w-16 px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">ID
                </th>
                <th scope="col"
                    class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Pengguna</th>
                <th scope="col"
                    class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">Role
                </th>
                <th scope="col"
                    class="w-32 px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Status</th>
                <th scope="col"
                    class="w-28 px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    #Aksi</th>
             <?php $__env->endSlot(); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group transition-all duration-200 hover:bg-blue-50/60">
                    <td class="whitespace-nowrap px-6 py-5 text-sm text-gray-500">
                        <?php echo e(($users->firstItem() ?? 0) + $index); ?>

                    </td>
                    <td class="px-6 py-5">
                        <div class="font-bold text-gray-900"><?php echo e($item->name); ?></div>
                        <div class="mt-0.5 text-xs text-gray-500"><?php echo e($item->email); ?></div>
                        <div class="mt-0.5 text-xs font-medium text-gray-500"><?php echo e($item->username ?: '-'); ?></div>
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex flex-wrap gap-1.5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $item->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <?php
                                    $roleClass = match ($role->name) {
                                        'operator' => 'border-blue-200 bg-blue-50 text-blue-700',
                                        'dosen' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                        'reviewer' => 'border-amber-200 bg-amber-50 text-amber-700',
                                        'kepala_p3m' => 'border-purple-200 bg-purple-50 text-purple-700',
                                        default => 'border-gray-200 bg-gray-50 text-gray-700',
                                    };
                                    $roleLabel = $role->display_name ?: str($role->name)->replace('_', ' ')->title();
                                ?>
                                <span
                                    class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold <?php echo e($roleClass); ?>">
                                    <?php echo e($roleLabel); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <span class="text-sm text-gray-400">Belum ada role</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-center">
                        <?php if (isset($component)) { $__componentOriginal9bc26d0f4e1ed70511585c487de0fc6b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9bc26d0f4e1ed70511585c487de0fc6b = $attributes; } ?>
<?php $component = App\View\Components\Ui\StatusBadge::resolve(['active' => $item->is_active] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\StatusBadge::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9bc26d0f4e1ed70511585c487de0fc6b)): ?>
<?php $attributes = $__attributesOriginal9bc26d0f4e1ed70511585c487de0fc6b; ?>
<?php unset($__attributesOriginal9bc26d0f4e1ed70511585c487de0fc6b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9bc26d0f4e1ed70511585c487de0fc6b)): ?>
<?php $component = $__componentOriginal9bc26d0f4e1ed70511585c487de0fc6b; ?>
<?php unset($__componentOriginal9bc26d0f4e1ed70511585c487de0fc6b); ?>
<?php endif; ?>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-center text-sm font-medium">
                        <a href="<?php echo e(route('operator.user-roles.edit', $item)); ?>"
                            class="inline-flex rounded-lg border border-gray-200 bg-gray-50 px-2 py-1.5 text-gray-400 shadow-sm transition-all hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600"
                            title="Atur Role">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 4h2m-1 0v16m8-8H4" />
                            </svg>
                        </a>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                        Belum ada data pengguna.
                    </td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala2ee78a01d5a73c7f553f55acdbac725)): ?>
<?php $attributes = $__attributesOriginala2ee78a01d5a73c7f553f55acdbac725; ?>
<?php unset($__attributesOriginala2ee78a01d5a73c7f553f55acdbac725); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala2ee78a01d5a73c7f553f55acdbac725)): ?>
<?php $component = $__componentOriginala2ee78a01d5a73c7f553f55acdbac725; ?>
<?php unset($__componentOriginala2ee78a01d5a73c7f553f55acdbac725); ?>
<?php endif; ?>

        <div class="w-full border-t border-gray-200 bg-white px-6 py-4">
            <div class="flex w-full flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-600">
                    Showing <span class="font-semibold text-gray-800"><?php echo e($users->firstItem() ?? 0); ?></span>
                    to <span class="font-semibold text-gray-800"><?php echo e($users->lastItem() ?? 0); ?></span>
                    of <span class="font-semibold text-gray-800"><?php echo e($users->total()); ?></span> entries
                </p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($users->hasPages()): ?>
                    <div class="flex items-center justify-start sm:justify-end">
                        <?php echo e($users->onEachSide(1)->links()); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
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
</div>
<?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/livewire/operator/user-roles-table.blade.php ENDPATH**/ ?>