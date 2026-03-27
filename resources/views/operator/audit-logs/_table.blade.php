@forelse ($logs as $log)
    <tr class="hover:bg-gray-50/70 transition-colors">
        <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
            {{ optional($log->created_at)->format('d/m/Y H:i:s') ?? '-' }}
        </td>
        <td class="px-4 py-3 text-sm text-gray-800 font-medium whitespace-nowrap">
            {{ $log->action }}
        </td>
        <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
            {{ $log->user?->name ?? 'System' }}
        </td>
        <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
            {{ $log->entity_type ?? '-' }}
            @if (filled($log->entity_id))
                #{{ $log->entity_id }}
            @endif
        </td>
        <td class="px-4 py-3 text-sm text-gray-700">
            {{ $log->description ?? '-' }}
        </td>
        <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
            {{ $log->ip_address ?? '-' }}
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="px-4 py-10 text-sm text-gray-400 text-center">
            Belum ada data audit log untuk filter yang dipilih.
        </td>
    </tr>
@endforelse
