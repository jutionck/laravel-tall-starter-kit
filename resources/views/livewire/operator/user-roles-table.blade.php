<div x-data="{
    perPage: @entangle('perPage').live,
    search: @entangle('search').live
}">
    <x-ui.data-card title="Data Role Pengguna">
        <x-slot name="search">
            <div class="relative w-full sm:max-w-sm">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m1.35-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input x-model.debounce.500ms="search" type="text" placeholder="Cari pengguna..."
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
                    class="w-16 px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">ID
                </th>
                <th scope="col"
                    class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Pengguna</th>
                <th scope="col"
                    class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">Role
                </th>
                <th scope="col"
                    class="w-32 px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Status</th>
                <th scope="col"
                    class="w-28 px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    #Aksi</th>
            </x-slot>

            @forelse ($users as $index => $item)
                <tr class="group transition-all duration-200 hover:bg-blue-50/60">
                    <td class="whitespace-nowrap px-6 py-5 text-sm text-gray-500">
                        {{ ($users->firstItem() ?? 0) + $index }}
                    </td>
                    <td class="px-6 py-5">
                        <div class="font-bold text-gray-900">{{ $item->name }}</div>
                        <div class="mt-0.5 text-xs text-gray-500">{{ $item->email }}</div>
                        <div class="mt-0.5 text-xs font-medium text-gray-500">{{ $item->username ?: '-' }}</div>
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex flex-wrap gap-1.5">
                            @forelse ($item->roles as $role)
                                @php
                                    $roleClass = match ($role->name) {
                                        'operator' => 'border-blue-200 bg-blue-50 text-blue-700',
                                        'dosen' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                        'reviewer' => 'border-amber-200 bg-amber-50 text-amber-700',
                                        'kepala_p3m' => 'border-purple-200 bg-purple-50 text-purple-700',
                                        default => 'border-gray-200 bg-gray-50 text-gray-700',
                                    };
                                    $roleLabel = $role->display_name ?: str($role->name)->replace('_', ' ')->title();
                                @endphp
                                <span
                                    class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold {{ $roleClass }}">
                                    {{ $roleLabel }}
                                </span>
                            @empty
                                <span class="text-sm text-gray-400">Belum ada role</span>
                            @endforelse
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-center">
                        <x-ui.status-badge :active="$item->is_active" />
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-center text-sm font-medium">
                        <a href="{{ route('operator.user-roles.edit', $item) }}"
                            class="inline-flex rounded-lg border border-gray-200 bg-gray-50 px-2 py-1.5 text-gray-400 shadow-sm transition-all hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600"
                            title="Atur Role">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 4h2m-1 0v16m8-8H4" />
                            </svg>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                        Belum ada data pengguna.
                    </td>
                </tr>
            @endforelse
        </x-ui.table>

        <div class="w-full border-t border-gray-200 bg-white px-6 py-4">
            <div class="flex w-full flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-600">
                    Showing <span class="font-semibold text-gray-800">{{ $users->firstItem() ?? 0 }}</span>
                    to <span class="font-semibold text-gray-800">{{ $users->lastItem() ?? 0 }}</span>
                    of <span class="font-semibold text-gray-800">{{ $users->total() }}</span> entries
                </p>
                @if ($users->hasPages())
                    <div class="flex items-center justify-start sm:justify-end">
                        {{ $users->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </div>
    </x-ui.data-card>
</div>
