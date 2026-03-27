@extends('layouts.app')

@section('content')
    <x-ui.page-header title="Detail Pengumuman" description="Lihat detail informasi pengumuman terkini.">
        <x-slot name="breadcrumbs">
            <li class="inline-flex items-center">
                <a href="{{ route('operator.dashboard') }}"
                    class="inline-flex items-center transition-colors hover:text-primary-600">
                    <svg class="mr-2 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                        </path>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 md:ml-2">Informasi</span>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <a href="{{ route('operator.announcements.index') }}"
                        class="ml-1 transition-colors hover:text-primary-600 md:ml-2">Pengumuman Terkini</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 md:ml-2 font-medium text-gray-800">Detail</span>
                </div>
            </li>
        </x-slot>

        <div class="flex items-center gap-2">
            <a href="{{ route('operator.announcements.attachments.index', $announcement) }}"
                class="inline-flex items-center rounded-lg border border-primary-600 bg-primary-50 px-3 py-2 text-sm font-medium text-primary-700 transition-colors hover:bg-primary-100">
                Lampiran
            </a>
            <a href="{{ route('operator.announcements.index') }}"
                class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
                Kembali
            </a>
        </div>
    </x-ui.page-header>

    <x-ui.data-card title="{{ $announcement->title }}">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                <p class="text-xs uppercase tracking-wide text-gray-500">Jenis</p>
                <p class="mt-1 text-sm font-semibold text-gray-800">
                    {{ $announcement->type === 'PENGUMUMAN' ? 'Pengumuman' : $announcement->type }}
                </p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                <p class="text-xs uppercase tracking-wide text-gray-500">Nomor Surat</p>
                <p class="mt-1 text-sm font-semibold text-gray-800">{{ $announcement->letter_number }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                <p class="text-xs uppercase tracking-wide text-gray-500">Tanggal Create</p>
                <p class="mt-1 text-sm font-semibold text-gray-800">{{ $announcement->created_date?->format('d/m/Y') }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                <p class="text-xs uppercase tracking-wide text-gray-500">Tanggal Publish</p>
                <p class="mt-1 text-sm font-semibold text-gray-800">{{ $announcement->publish_date?->format('d/m/Y') }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                <p class="text-xs uppercase tracking-wide text-gray-500">Author</p>
                <p class="mt-1 text-sm font-semibold text-gray-800">{{ $announcement->author?->name ?? '-' }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                <p class="text-xs uppercase tracking-wide text-gray-500">Publish</p>
                <div class="mt-1">
                    <x-ui.status-badge :active="$announcement->is_active" activeText="Publish" inactiveText="Unpublish" />
                </div>
            </div>
        </div>

        <div class="mt-4 rounded-lg border border-gray-200 bg-white px-4 py-3">
            <p class="text-xs uppercase tracking-wide text-gray-500">Isi Informasi</p>
            <div class="mt-2 whitespace-pre-line text-sm text-gray-700">{{ $announcement->content }}</div>
        </div>
    </x-ui.data-card>

    <div class="mt-6">
        <x-ui.data-card title="Lampiran">
            <x-ui.table>
                <x-slot name="thead">
                    <th scope="col"
                        class="w-16 px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">No</th>
                    <th scope="col"
                        class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">Nama Lampiran</th>
                    <th scope="col"
                        class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-wide text-gray-700">File Dokumen</th>
                </x-slot>
                @forelse($announcement->attachments as $index => $attachment)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ $attachment->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            <a href="{{ route('operator.announcements.attachments.download', [$announcement, $attachment]) }}"
                                class="font-medium text-primary-700 hover:text-primary-800 hover:underline">
                                {{ $attachment->file_name }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-10 text-center text-sm text-gray-500">Belum ada lampiran.</td>
                    </tr>
                @endforelse
            </x-ui.table>
        </x-ui.data-card>
    </div>
@endsection

