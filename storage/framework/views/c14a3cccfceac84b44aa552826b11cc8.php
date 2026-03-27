<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr class="hover:bg-gray-50/70 transition-colors">
        <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
            <?php echo e(optional($log->created_at)->format('d/m/Y H:i:s') ?? '-'); ?>

        </td>
        <td class="px-4 py-3 text-sm text-gray-800 font-medium whitespace-nowrap">
            <?php echo e($log->action); ?>

        </td>
        <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
            <?php echo e($log->user?->name ?? 'System'); ?>

        </td>
        <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
            <?php echo e($log->entity_type ?? '-'); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($log->entity_id)): ?>
                #<?php echo e($log->entity_id); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </td>
        <td class="px-4 py-3 text-sm text-gray-700">
            <?php echo e($log->description ?? '-'); ?>

        </td>
        <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
            <?php echo e($log->ip_address ?? '-'); ?>

        </td>
    </tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr>
        <td colspan="6" class="px-4 py-10 text-sm text-gray-400 text-center">
            Belum ada data audit log untuk filter yang dipilih.
        </td>
    </tr>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/operator/audit-logs/_table.blade.php ENDPATH**/ ?>