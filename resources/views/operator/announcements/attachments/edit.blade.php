@extends('layouts.app')

@section('content')
    <x-ui.page-header title="Edit Lampiran"
        description="Perbarui data lampiran untuk pengumuman: {{ $announcement->title }}">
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
                    <a href="{{ route('operator.announcements.attachments.index', $announcement) }}"
                        class="ml-1 transition-colors hover:text-primary-600 md:ml-2">Lampiran</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 md:ml-2 font-medium text-gray-800">Edit</span>
                </div>
            </li>
        </x-slot>

        <a href="{{ route('operator.announcements.attachments.index', $announcement) }}"
            class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
            <i class="fa-solid fa-arrow-left mr-2 text-[14px]"></i>
            Kembali
        </a>
    </x-ui.page-header>

    <x-ui.data-card title="Edit Lampiran"
        description="Perbarui Nama Lampiran, File Dokumen (opsional), dan Publikasi Lampiran.">
        <form method="POST" action="{{ route('operator.announcements.attachments.update', [$announcement, $attachment]) }}"
            enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lampiran <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $attachment->name) }}"
                        placeholder="Nama Lampiran" required
                        class="mt-1.5 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="document" class="block text-sm font-medium text-gray-700">File Dokumen (Opsional)</label>
                    <input type="file" id="document" name="document"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.zip,.rar"
                        class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm file:mr-3 file:rounded-md file:border-0 file:bg-primary-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary-700 hover:file:bg-primary-100 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                    <p class="mt-1 text-xs text-gray-500">
                        File saat ini: <span class="font-medium text-gray-700">{{ $attachment->file_name }}</span>
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        Maksimal 5 MB. Format: pdf, doc, docx, xls, xlsx, ppt, pptx, jpg, jpeg, png, zip, rar.
                    </p>
                    @error('document')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="mb-3 block text-sm font-medium text-gray-700">Publikasi Lampiran</label>
                @php
                    $attachmentActive = old('is_active', $attachment->is_active ? '1' : '0');
                @endphp
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="is_active" value="1" class="peer sr-only"
                            {{ $attachmentActive === '1' ? 'checked' : '' }}>
                        <div
                            class="flex items-center rounded-lg border-2 border-gray-200 p-3 transition-all duration-200 peer-checked:border-primary-500 peer-checked:bg-primary-50">
                            <div class="flex h-5 w-5 items-center justify-center rounded-full border-2 border-gray-300 transition-all duration-200 peer-checked:border-primary-600 peer-checked:bg-primary-600">
                                <div class="h-2.5 w-2.5 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                            </div>
                            <div class="ml-3">
                                <span class="block text-sm font-medium text-gray-700 peer-checked:text-primary-900">Publish</span>
                                <span class="block text-xs text-gray-500 peer-checked:text-primary-700">Lampiran akan ditampilkan.</span>
                            </div>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="is_active" value="0" class="peer sr-only"
                            {{ $attachmentActive === '0' ? 'checked' : '' }}>
                        <div
                            class="flex items-center rounded-lg border-2 border-gray-200 p-3 transition-all duration-200 peer-checked:border-red-500 peer-checked:bg-red-50">
                            <div class="flex h-5 w-5 items-center justify-center rounded-full border-2 border-gray-300 transition-all duration-200 peer-checked:border-red-600 peer-checked:bg-red-600">
                                <div class="h-2.5 w-2.5 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                            </div>
                            <div class="ml-3">
                                <span class="block text-sm font-medium text-gray-700 peer-checked:text-red-900">Unpublish</span>
                                <span class="block text-xs text-gray-500 peer-checked:text-red-700">Lampiran tidak ditampilkan.</span>
                            </div>
                        </div>
                    </label>
                </div>
                @error('is_active')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-2 sm:flex-row">
                <a href="{{ route('operator.announcements.attachments.index', $announcement) }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg border border-transparent bg-primary-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-600 focus:ring-offset-2">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </x-ui.data-card>
@endsection
