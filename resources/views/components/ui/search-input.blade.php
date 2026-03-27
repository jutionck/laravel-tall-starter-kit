@props(['action' => '', 'placeholder' => 'Cari data...', 'name' => 'search'])

<form action="{{ $action }}" method="GET" class="relative w-full sm:max-w-sm">
    @foreach (request()->except($name, 'page') as $queryKey => $queryValue)
        @if (is_array($queryValue))
            @foreach ($queryValue as $nestedValue)
                <input type="hidden" name="{{ $queryKey }}[]" value="{{ $nestedValue }}">
            @endforeach
        @else
            <input type="hidden" name="{{ $queryKey }}" value="{{ $queryValue }}">
        @endif
    @endforeach

    <label for="search" class="sr-only">Search</label>
    <div
        class="relative rounded-lg border border-gray-300 bg-white transition-all duration-200 focus-within:border-primary-400 focus-within:ring-2 focus-within:ring-primary-100">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-4 w-4 text-gray-400 transition-colors" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <input type="text" name="{{ $name }}" id="search" value="{{ request($name) }}"
            class="block w-full rounded-lg border-0 bg-transparent py-2.5 pl-9 pr-9 text-sm text-gray-700 placeholder-gray-400 focus:ring-0"
            placeholder="{{ $placeholder }}">

        @if (request($name))
            <a href="{{ request()->fullUrlWithQuery([$name => null, 'page' => null]) }}"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition-colors"
                title="Reset pencarian">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        @endif
    </div>
</form>
