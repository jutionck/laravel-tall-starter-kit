@props([
    'id' => 'tab-1',
])

<div
    data-tab-content="{{ $id }}"
    x-show="$el.closest('[data-active-tab]').dataset.activeTab === '{{ $id }}'"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-y-1"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-1"
    class="p-6 bg-white"
    role="tabpanel"
    id="panel-{{ $id }}"
    aria-labelledby="tab-{{ $id }}"
    tabindex="0"
    {{ $attributes->merge(['class' => 'tab-panel']) }}
>
    {{ $slot }}
</div>
