@props(['name', 'title' => '', 'maxWidth' => 'md'])

@php
    $maxWidthClass = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
    ][$maxWidth];
@endphp

<div x-data="{ show: false }" x-show="show"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"
    x-on:keydown.escape.window="show = false" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
    aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        {{-- Background Backdrop --}}
        <div x-show="show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity" aria-hidden="true"
            x-on:click="show = false"></div>

        {{-- Modal Panel --}}
        <div x-show="show" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="inline-block w-full my-8 overflow-visible rounded-2xl border border-gray-200/70 bg-white text-left shadow-[0_22px_48px_-26px_rgba(15,23,42,0.65)] transform transition-all {{ $maxWidthClass }}">
            <div
                class="-mx-px -mt-px flex items-center justify-between rounded-t-2xl border-b border-primary-700/70 bg-gradient-to-r from-primary-900 via-primary-800 to-primary-700 px-6 py-4">
                <h3 class="text-lg leading-6 font-bold text-white tracking-tight" id="modal-title">
                    {{ $title }}
                </h3>
                <button type="button" x-on:click="show = false"
                    class="text-primary-100 hover:text-white hover:bg-primary-600/50 rounded-lg p-1 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-300">
                    <span class="sr-only">Close panel</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="{{ $attributes->get('class') }}">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
