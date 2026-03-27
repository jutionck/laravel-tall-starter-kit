<div x-data="{
    perPage: <?php if ((object) ('perPage') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('perPage'->value()); ?>')<?php echo e('perPage'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('perPage'); ?>')<?php endif; ?>.live,
    search: <?php if ((object) ('search') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('search'->value()); ?>')<?php echo e('search'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('search'); ?>')<?php endif; ?>.live,
}">
    <?php if (isset($component)) { $__componentOriginalf0f1fec06bd7947ac47849c1a70666a4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf0f1fec06bd7947ac47849c1a70666a4 = $attributes; } ?>
<?php $component = App\View\Components\Ui\DataCard::resolve(['title' => 'Daftar Role'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                <input x-model.debounce.500ms="search" type="text" placeholder="Cari role..."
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

         <?php $__env->slot('action', null, []); ?> 
            <a href="<?php echo e(route('operator.roles.create')); ?>"
                class="inline-flex items-center rounded-lg border border-primary-600 bg-primary-600 px-3 py-2 text-sm font-medium text-white transition-colors hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-200">
                <svg class="mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah
            </a>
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
                    class="w-16 px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    No
                </th>
                <th scope="col"
                    class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Role
                </th>
                <th scope="col"
                    class="px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Total Users
                </th>
                <th scope="col"
                    class="px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Total Permissions
                </th>
                <th scope="col"
                    class="w-32 px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Aksi
                </th>
             <?php $__env->endSlot(); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group transition-all duration-200 hover:bg-blue-50/60" wire:key="role-<?php echo e($item->id); ?>">
                    <td class="whitespace-nowrap px-6 py-5 text-center text-sm text-gray-500">
                        <?php echo e(($roles->firstItem() ?? 0) + $index); ?>

                    </td>
                    <td class="px-6 py-5">
                        <div class="font-bold text-gray-900"><?php echo e($item->name); ?></div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-center text-sm text-gray-700">
                        <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold border-blue-200 bg-blue-50 text-blue-700">
                            <?php echo e($item->users_count); ?>

                        </span>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-center text-sm text-gray-700">
                        <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold border-emerald-200 bg-emerald-50 text-emerald-700">
                            <?php echo e($item->permissions_count); ?>

                        </span>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-center text-sm font-medium">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="<?php echo e(route('operator.roles.edit', $item)); ?>"
                                class="rounded-lg border border-gray-200 bg-gray-50 px-2 py-1.5 text-gray-400 shadow-sm transition-all hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600"
                                title="Edit">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->name !== 'operator' && $item->users_count === 0): ?>
                                <form action="<?php echo e(route('operator.roles.destroy', $item)); ?>" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus role ini?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                        class="rounded-lg border border-gray-200 bg-gray-50 px-2 py-1.5 text-gray-400 shadow-sm transition-all hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                                        title="Hapus">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                        Belum ada role di database.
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
                    Showing <span class="font-semibold text-gray-800"><?php echo e($roles->firstItem() ?? 0); ?></span>
                    to <span class="font-semibold text-gray-800"><?php echo e($roles->lastItem() ?? 0); ?></span>
                    of <span class="font-semibold text-gray-800"><?php echo e($roles->total()); ?></span> entries
                </p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($roles->hasPages()): ?>
                    <div class="flex items-center justify-start sm:justify-end">
                        <?php echo e($roles->onEachSide(1)->links()); ?>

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
<?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/livewire/operator/roles-table.blade.php ENDPATH**/ ?>