<div x-data="{
    perPage: @entangle('perPage').live,
    search: @entangle('search').live,
    deleteId: null,
    deleteName: '',
    openDeleteModal(item) {
        this.deleteId = item.id;
        this.deleteName = item.name || '';
        $dispatch('open-modal', 'delete-account');
    }
}">
    <x-ui.data-card title="Data Akun Pengguna">
        <x-slot name="search">
            <div class="relative w-full sm:max-w-sm">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m1.35-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input x-model.debounce.500ms="search" type="text" placeholder="Cari akun..."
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
            <a href="{{ route('operator.accounts.create') }}"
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
                    class="w-16 px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">ID
                </th>
                <th scope="col"
                    class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">Akun
                </th>
                <th scope="col"
                    class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">Role
                </th>
                <th scope="col"
                    class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Kontak</th>
                <th scope="col"
                    class="w-28 px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    Status</th>
                <th scope="col"
                    class="w-32 px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-wide text-gray-700">
                    #Aksi</th>
            </x-slot>

            @forelse ($accounts as $index => $item)
                <tr class="group transition-all duration-200 hover:bg-blue-50/60">
                    <td class="whitespace-nowrap px-6 py-5 text-sm text-gray-500">
                        {{ ($accounts->firstItem() ?? 0) + $index }}
                    </td>
                    <td class="px-6 py-5">
                        <div class="font-bold text-gray-900">{{ $item->name }}</div>
                        <div class="mt-0.5 text-xs font-medium text-gray-500">{{ $item->username ?: '-' }}</div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-sm text-gray-700">
                        @php
                            $roleName = $item->roles->pluck('name')->first();
                            $roleLabel = match ($roleName) {
                                'operator' => 'Operator',
                                'kepala_p3m' => 'Kepala P3M',
                                default => 'Belum diatur',
                            };
                            $roleClass = match ($roleName) {
                                'operator' => 'border-blue-200 bg-blue-50 text-blue-700',
                                'kepala_p3m' => 'border-purple-200 bg-purple-50 text-purple-700',
                                default => 'border-gray-200 bg-gray-50 text-gray-600',
                            };
                        @endphp
                        <span
                            class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold {{ $roleClass }}">
                            {{ $roleLabel }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-sm text-gray-700">
                        <div><span class="font-semibold text-gray-800">Email:</span> {{ $item->email }}</div>
                        <div class="mt-0.5"><span class="font-semibold text-gray-800">No.HP:</span>
                            {{ $item->phone ?: '-' }}</div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-center">
                        <x-ui.status-badge :active="$item->is_active" />
                    </td>
                    <td class="whitespace-nowrap px-6 py-5 text-center text-sm font-medium">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('operator.accounts.edit', $item) }}"
                                class="rounded-lg border border-gray-200 bg-gray-50 px-2 py-1.5 text-gray-400 shadow-sm transition-all hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600"
                                title="Edit">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </a>
                            <button type="button"
                                x-on:click="openDeleteModal({{ json_encode(['id' => $item->id, 'name' => $item->name]) }})"
                                class="rounded-lg border border-gray-200 bg-gray-50 px-2 py-1.5 text-gray-400 shadow-sm transition-all hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                                title="Hapus">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                        Belum ada akun pengguna.
                    </td>
                </tr>
            @endforelse
        </x-ui.table>

        <div class="w-full border-t border-gray-200 bg-white px-6 py-4">
            <div class="flex w-full flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-600">
                    Showing <span class="font-semibold text-gray-800">{{ $accounts->firstItem() ?? 0 }}</span>
                    to <span class="font-semibold text-gray-800">{{ $accounts->lastItem() ?? 0 }}</span>
                    of <span class="font-semibold text-gray-800">{{ $accounts->total() }}</span> entries
                </p>
                @if ($accounts->hasPages())
                    <div class="flex items-center justify-start sm:justify-end">
                        {{ $accounts->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </div>
    </x-ui.data-card>

    <x-ui.modal name="delete-account" title="Hapus Akun Pengguna" maxWidth="md">
        <div class="space-y-4 p-6">
            <p class="text-sm text-gray-600">
                Akun <span class="font-semibold text-gray-900" x-text="deleteName || '-'"></span> akan dihapus
                permanen.
                Lanjutkan?
            </p>
            <div class="flex justify-end gap-2 border-t border-gray-100 pt-4">
                <button type="button" x-on:click="$dispatch('close-modal', 'delete-account')"
                    class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
                    Batal
                </button>
                <form method="POST" :action="deleteId ? `{{ route('operator.accounts.index') }}/${deleteId}` : '#'"
                    class="inline-flex">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center rounded-lg border border-red-600 bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </x-ui.modal>
</div>
