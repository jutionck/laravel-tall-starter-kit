@props([
    'paginator' => null,
    'showInfo' => true,
])

@if ($paginator)
    <div class="w-full border-t border-gray-200 bg-white px-6 py-4">
        <div class="flex w-full flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            @if ($showInfo)
                <p class="text-sm text-gray-600">
                    Showing <span class="font-semibold text-gray-800">{{ $paginator->firstItem() ?? 0 }}</span>
                    to <span class="font-semibold text-gray-800">{{ $paginator->lastItem() ?? 0 }}</span>
                    of <span class="font-semibold text-gray-800">{{ $paginator->total() }}</span> entries
                </p>
            @endif

            @if ($paginator->hasPages())
                <div class="flex items-center justify-start sm:justify-end">
                    <div class="inline-flex">
                        {{ $paginator->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endif
