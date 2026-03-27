@php
    $tbodyClasses = collect([
        'bg-white',
        $tbodySizeClass,
        '[&>tr>td]:align-middle [&>tr>td]:text-gray-600 [&>tr>td]:border-b [&>tr>td]:border-gray-100 [&>tr:last-child>td]:border-b-0',
        $striped ? '[&>tr:nth-child(even)]:bg-gray-50/40' : null,
        $hoverable ? '[&>tr]:transition-colors [&>tr]:duration-200' : null,
        $hoverable ? $tbodyHoverClass : null,
    ])
        ->filter()
        ->implode(' ');
@endphp

@php
    $tbodyClasses = collect([
        'bg-white',
        $tbodySizeClass,
        '[&>tr>td]:align-middle [&>tr>td]:text-gray-600 [&>tr>td]:border-b [&>tr>td]:border-gray-100 [&>tr:last-child>td]:border-b-0',
        $striped ? '[&>tr:nth-child(even)]:bg-gray-50/40' : null,
        $hoverable ? '[&>tr]:transition-colors [&>tr]:duration-200' : null,
        $hoverable ? $tbodyHoverClass : null,
    ])
        ->filter()
        ->implode(' ');
@endphp

<div class="relative overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    @if (isset($perPage) || isset($search) || isset($action))
        <div class="flex flex-col gap-4 border-b border-gray-100 px-6 py-4 md:flex-row md:items-center md:justify-between">
            @if (isset($perPage))
                {{ $perPage }}
            @endif

            @if (isset($search) || isset($action))
                <div class="flex w-full flex-col gap-3 sm:flex-row md:w-auto">
                    @if (isset($search))
                        <div class="w-full sm:w-80">
                            {{ $search }}
                        </div>
                    @endif

                    @if (isset($action))
                        <div class="shrink-0 flex gap-2 items-center">
                            {{ $action }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse">
            <thead class="{{ $theadClass }} {{ $bordered ? 'border-b-2' : '' }}">
                <tr class="{{ $theadSizeClass }} {{ $theadTextClass }} font-semibold text-gray-900 tracking-wide [&>th]:align-middle [&>th]:whitespace-nowrap [&>th]:border-b [&>th]:border-gray-200">
                    {{ $thead }}
                </tr>
            </thead>
            <tbody class="{{ $tbodyClasses }}">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if ($paginator)
        <x-ui.pagination :paginator="$paginator" />
    @endif
</div>
