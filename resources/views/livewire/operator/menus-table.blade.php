<div x-data="{
    perPage: @entangle('perPage').live,
    search: @entangle('search').live,
}">
    <x-ui.data-card title="Struktur Menu">
        <x-slot name="search">
            <div class="relative w-full sm:max-w-sm">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m1.35-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input x-model.debounce.500ms="search" type="text" placeholder="Cari nama atau rute menu..."
                    class="h-10 w-full rounded-lg border border-gray-300 bg-white py-2 pl-9 pr-9 text-sm text-gray-700 placeholder-gray-400 shadow-sm transition focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                <button type="button" @click="search = ''" @class([
                    'absolute inset-y-0 right-0 inline-flex items-center pr-3 text-gray-400 transition-colors hover:text-gray-600',
                    'hidden' => $search === '',
                ])>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </x-slot>

        <x-slot name="perPage">
            <x-ui.per-page-control x-model="perPage" :value="$perPage" />
        </x-slot>

        <x-slot name="action">
            <a href="{{ route('operator.menus.create') }}"
                class="inline-flex items-center rounded-lg border border-primary-600 bg-primary-600 px-3 py-2 text-sm font-medium text-white transition-colors hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-200">
                <svg class="mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah
            </a>
        </x-slot>

        <div wire:loading.flex
            class="mb-3 items-center gap-2 rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-sm text-blue-700">
            <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9" />
            </svg>
            Memuat data...
        </div>

        <x-ui.table>
            <x-slot name="thead">
                <th scope="col"
                    class="w-16 px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Order
                </th>
                <th scope="col"
                    class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Parent Level
                </th>
                <th scope="col"
                    class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Detail Menu
                </th>
                <th scope="col"
                    class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Permission
                </th>
                <th scope="col"
                    class="w-28 px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Status
                </th>
                <th scope="col"
                    class="w-32 px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Aksi
                </th>
            </x-slot>

            @forelse ($menus as $item)
                <tr class="group transition-all duration-200 hover:bg-blue-50/60" wire:key="menu-{{ $item->id }}">
                    <td class="whitespace-nowrap px-6 py-5 text-center text-sm font-mono text-gray-600">
                        {{ $item->order }}
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-sm text-gray-700">
                        @if($item->parent)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-mono font-medium border border-gray-200 bg-gray-100/50 text-gray-600">
                                {{ $item->parent->name }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-mono font-medium border border-primary-200 bg-primary-50 text-primary-700">
                                Menu Utama
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded shrink-0 bg-gray-50 border border-gray-200 flex items-center justify-center text-gray-500 [&>svg]:w-5 [&>svg]:h-5">
                                {!! $item->icon ? rtrim(str_replace('<svg', '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor"', $item->icon)) : '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>' !!}
                            </div>
                            <div>
                                <div class="font-bold text-gray-900 {{ $item->parent_id ? 'text-sm' : 'text-base' }}">{{ $item->name }}</div>
                                <div class="mt-0.5 text-xs font-mono text-gray-500">{{ $item->route ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-sm text-gray-700">
                        @if($item->permission_name)
                            <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold border-amber-200 bg-amber-50 text-amber-700">
                                {{ $item->permission_name }}
                            </span>
                        @else
                            <span class="text-xs text-gray-400 italic font-medium">Internal</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-center">
                        <x-ui.status-badge :active="$item->is_active" />
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-center text-sm font-medium">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('operator.menus.edit', $item) }}"
                                class="rounded-lg border border-gray-200 bg-gray-50 px-2 py-1.5 text-gray-400 shadow-sm transition-all hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600"
                                title="Edit">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </a>
                            <form action="{{ route('operator.menus.destroy', $item) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="rounded-lg border border-gray-200 bg-gray-50 px-2 py-1.5 text-gray-400 shadow-sm transition-all hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                                    title="Hapus">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                        Belum ada menu di database.
                    </td>
                </tr>
            @endforelse
        </x-ui.table>

        <div class="w-full border-t border-gray-200 bg-white px-6 py-4">
            <div class="flex w-full flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-600">
                    Showing <span class="font-semibold text-gray-800">{{ $menus->firstItem() ?? 0 }}</span>
                    to <span class="font-semibold text-gray-800">{{ $menus->lastItem() ?? 0 }}</span>
                    of <span class="font-semibold text-gray-800">{{ $menus->total() }}</span> entries
                </p>
                @if ($menus->hasPages())
                    <div class="flex items-center justify-start sm:justify-end">
                        {{ $menus->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </div>
    </x-ui.data-card>
</div>
