@props(['title', 'description' => null, 'icon' => null])

<div class="mb-8">
    @if(isset($breadcrumbs))
        <nav class="flex mb-3" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm text-gray-500">
                {{ $breadcrumbs }}
            </ol>
        </nav>
    @endif

    <div class="md:flex md:items-center md:justify-between">
        <div class="flex-1 min-w-0">
            <div>
                <h2 class="flex items-center text-2xl font-bold leading-7 tracking-tight text-gray-900 sm:truncate sm:text-3xl">
                    {{ $title }}
                </h2>
                @if($description)
                    <p class="mt-1.5 max-w-3xl text-sm text-gray-500">
                        {{ $description }}
                    </p>
                @endif
            </div>
        </div>
        
        @if($slot->isNotEmpty())
            <div class="mt-4 flex md:mt-0 md:ml-4 space-x-3">
                {{ $slot }}
            </div>
        @endif
    </div>
</div>
