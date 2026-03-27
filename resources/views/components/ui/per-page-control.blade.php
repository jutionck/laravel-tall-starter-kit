@props([
    'id' => 'per_page',
    'value' => '10',
    'options' => null,
    'model' => null,
])

@php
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
@endphp

<div {{ $containerAttributes->class('inline-flex items-center gap-3 px-0 py-0 text-sm text-gray-600') }}>
    <span class="font-medium whitespace-nowrap">Show</span>
    <div class="w-[112px] min-w-[112px]">
        <x-ui.select :id="$id" :options="$resolvedOptions" :value="(string) $value" variant="compact" :searchable="false"
            :truncate="false" :showCheckIcon="false" x-model="{{ $modelBinding }}" />
    </div>
    <span class="font-medium whitespace-nowrap">entries</span>
</div>
