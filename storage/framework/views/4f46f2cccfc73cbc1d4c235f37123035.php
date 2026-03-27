<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => 'per_page',
    'value' => '10',
    'options' => null,
    'model' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'id' => 'per_page',
    'value' => '10',
    'options' => null,
    'model' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $resolvedOptions = is_array($options) && $options !== []
        ? $options
        : [
            ['value' => '10', 'label' => '10'],
            ['value' => '20', 'label' => '20'],
            ['value' => '50', 'label' => '50'],
            ['value' => '100', 'label' => '100'],
        ];

    $modelBinding = trim((string) ($attributes->get('x-model') ?? $model ?? 'perPage'));
    $containerAttributes = $attributes->except(['x-model']);
?>

<div <?php echo e($containerAttributes->class('inline-flex items-center gap-3 px-0 py-0 text-sm text-gray-600')); ?>>
    <span class="font-medium whitespace-nowrap">Show</span>
    <div class="w-[112px] min-w-[112px]">
        <?php if (isset($component)) { $__componentOriginal231e2c645bf8af0c5c05a5dc5a94c862 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal231e2c645bf8af0c5c05a5dc5a94c862 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.select','data' => ['id' => $id,'options' => $resolvedOptions,'value' => (string) $value,'variant' => 'compact','searchable' => false,'truncate' => false,'showCheckIcon' => false,'xModel' => ''.e($modelBinding).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($id),'options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($resolvedOptions),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute((string) $value),'variant' => 'compact','searchable' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'truncate' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'showCheckIcon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'x-model' => ''.e($modelBinding).'']); ?>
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
    </div>
    <span class="font-medium whitespace-nowrap">entries</span>
</div>
<?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/components/ui/per-page-control.blade.php ENDPATH**/ ?>