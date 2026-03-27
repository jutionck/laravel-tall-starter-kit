@php
    $maxWidthClass = match ($maxWidth) {
        'xs' => 'max-w-xs',
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        '3xl' => 'max-w-3xl',
        '4xl' => 'max-w-4xl',
        '5xl' => 'max-w-5xl',
        '6xl' => 'max-w-6xl',
        '7xl' => 'max-w-7xl',
        'full' => 'max-w-full',
        default => '',
    };
@endphp

<div x-data="{ collapsed: false }"
    class="relative overflow-visible rounded-xl border {{ $bordered ? 'border-2' : 'border' }} {{ $borderClass }} bg-card shadow-sm {{ $maxWidthClass }} {{ $collapsible ? 'group' : '' }}">

    <div class="border-b border-gray-200/80 px-6 py-4 {{ $headerClass }}">
        <div class="flex items-center justify-between gap-3">
            <div class="flex min-w-0 flex-1 items-center space-x-3">
                @if ($icon)
                    <div
                        class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl {{ $iconBgClass }} {{ $iconTextClass }} shadow-sm">
                        {!! $icon !!}
                    </div>
                @endif
                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-semibold {{ $titleClass }}">{{ $title }}</h3>
                    @if ($description)
                        <p class="mt-0.5 text-sm text-gray-500">{{ $description }}</p>
                    @endif
                </div>
            </div>

            @if (isset($refreshUrl) || $collapsible)
                <div class="ml-0 flex items-center gap-2">
                    @if (isset($refreshUrl))
                        <a href="{{ $refreshUrl }}"
                            class="rounded-lg p-2 text-gray-400 transition-colors hover:bg-white/80 hover:text-gray-600"
                            title="Refresh">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </a>
                    @endif

                    @if ($collapsible)
                        <button type="button" @click="collapsed = !collapsed"
                            class="rounded-lg p-2 text-gray-400 transition-colors sm:opacity-0 sm:group-hover:opacity-100 hover:bg-white/80 hover:text-gray-600"
                            :aria-expanded="(!collapsed).toString()">
                            <svg class="h-5 w-5 transform transition-transform duration-200"
                                :class="{ 'rotate-180': collapsed }" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    @endif
                </div>
            @endif
        </div>

        @if (isset($perPage) || isset($search) || isset($action))
            <div class="mt-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                @if (isset($perPage))
                    {{ $perPage }}
                @endif

                @if (isset($search) || isset($action))
                    <div class="flex w-full flex-col gap-2 sm:flex-row sm:items-center md:w-auto">
                        @if (isset($search))
                            <div class="w-full sm:w-auto sm:min-w-[20rem]">
                                {{ $search }}
                            </div>
                        @endif

                        @if (isset($action))
                            <div class="shrink-0">
                                {{ $action }}
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>

    <div x-show="!collapsed" x-transition.opacity.duration.150ms {{ $attributes->merge(['class' => 'p-6']) }}>
        {{ $slot }}
    </div>

    @if ($footer)
        <div class="border-t border-gray-200/80 bg-gray-50/70 px-6 py-4">
            {{ $footer }}
        </div>
    @endif
</div>
