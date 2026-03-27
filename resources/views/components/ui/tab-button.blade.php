@props([
    'id' => 'tab-1',
    'label' => 'Tab',
    'icon' => null,
])

@php
    $buttonId = 'tab-' . $id;
    $panelId = 'panel-' . $id;
@endphp

<button
    type="button"
    data-tab-id="{{ $id }}"
    x-data
    @click="$dispatch('tab-change', '{{ $id }}')"
    :class="{
        'border-primary-600 text-primary-600': $el.__x.$parent.activeTab === '{{ $id }}',
        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': $el.__x.$parent.activeTab !== '{{ $id }}'
    }"
    class="group relative min-w-[120px] flex items-center justify-center px-4 sm:px-6 py-3 sm:py-4 text-sm font-medium border-b-2 transition-colors focus:outline-none focus:text-primary-800 focus:border-primary-800 whitespace-nowrap"
    :aria-selected="$el.__x.$parent.activeTab === '{{ $id }}'"
    :tabindex="$el.__x.$parent.activeTab === '{{ $id }}' ? '0' : '-1'"
    role="tab"
    aria-controls="{{ $panelId }}"
    id="{{ $buttonId }}"
>
    @if($icon)
        <i class="{{ $icon }} w-5 h-5 sm:mr-2 flex-shrink-0" aria-hidden="true"></i>
    @endif
    <span>{{ $label }}</span>
</button>
