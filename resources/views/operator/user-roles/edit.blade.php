@extends('layouts.app')

@section('content')
    <x-ui.page-header title="Atur Role Pengguna" description="Pilih satu atau lebih role untuk pengguna ini.">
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
                    <span class="ml-1 md:ml-2">Master</span>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <a href="{{ route('operator.user-roles.index') }}"
                        class="ml-1 transition-colors hover:text-primary-600 md:ml-2">Role Pengguna</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 font-medium text-gray-800 md:ml-2">Edit</span>
                </div>
            </li>
        </x-slot>

        <a href="{{ route('operator.user-roles.index') }}"
            class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
            <i class="fa-solid fa-arrow-left mr-2 text-[14px]"></i>
            Kembali
        </a>
    </x-ui.page-header>

    <x-ui.data-card title="Role: {{ $user->name }}" description="Email: {{ $user->email }}">
        <form method="POST" action="{{ route('operator.user-roles.update', $user) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @php
                $selectedRoleValues = old('roles');
                if (!is_array($selectedRoleValues)) {
                    $selectedRoleValues = $selectedRoles;
                }
            @endphp

            <div class="rounded-xl border border-primary-100 bg-primary-50/70 p-4 sm:p-5">
                <h3 class="text-sm font-semibold text-primary-900">Catatan</h3>
                <p class="mt-1 text-sm text-primary-800">
                    Jika role <span class="font-semibold">Reviewer</span> dipilih, role
                    <span class="font-semibold">Dosen</span> akan ditambahkan otomatis.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach ($roleOptions as $option)
                    @php
                        $checked = in_array($option['name'], $selectedRoleValues, true);
                        $checkedClass = match ($option['name']) {
                            'operator' => 'border-blue-500 bg-blue-50',
                            'dosen' => 'border-emerald-500 bg-emerald-50',
                            'reviewer' => 'border-amber-500 bg-amber-50',
                            'kepala_p3m' => 'border-purple-500 bg-purple-50',
                            default => 'border-primary-500 bg-primary-50',
                        };
                    @endphp
                    <label class="cursor-pointer" x-data="{ checked: {{ $checked ? 'true' : 'false' }} }">
                        <input type="checkbox" name="roles[]" value="{{ $option['name'] }}" class="sr-only"
                            x-model="checked" {{ $checked ? 'checked' : '' }}>
                        <div class="rounded-xl border-2 border-gray-200 p-4 transition-all duration-200"
                            :class="checked ? '{{ $checkedClass }}' : 'border-gray-200 bg-white'">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-gray-800">{{ $option['label'] }}</span>
                                <span
                                    class="inline-flex h-5 w-5 items-center justify-center rounded-full border-2 transition-all duration-200"
                                    :class="checked ? 'border-primary-600 bg-primary-600 text-white' : 'border-gray-300 text-transparent'">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>

            @error('roles')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
            @error('roles.*')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            <div class="flex justify-end gap-2 border-t border-gray-100 pt-4">
                <a href="{{ route('operator.user-roles.index') }}"
                    class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center rounded-lg border border-primary-600 bg-primary-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-primary-700">
                    Simpan Role
                </button>
            </div>
        </form>
    </x-ui.data-card>
@endsection
