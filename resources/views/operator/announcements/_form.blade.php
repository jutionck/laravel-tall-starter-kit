@php
    $announcement = $announcement ?? null;
    $isEdit = isset($announcement);
    $action = $isEdit ? route('operator.announcements.update', $announcement) : route('operator.announcements.store');
    $submitLabel = $isEdit ? 'Simpan Perubahan' : 'Simpan Data Informasi';
    $activeValue = old('is_active', $isEdit ? ($announcement->is_active ? '1' : '0') : '1');
    $toDisplayDate = static function ($value): string {
        if (! filled($value)) {
            return '';
        }

        $value = trim((string) $value);

        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $value) === 1) {
            return $value;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1) {
            try {
                return \Carbon\Carbon::createFromFormat('Y-m-d', $value)->format('d/m/Y');
            } catch (\Throwable) {
                return $value;
            }
        }

        return $value;
    };
    $createdDateValue = $toDisplayDate(old('created_date', $announcement?->created_date?->format('Y-m-d') ?? now()->format('Y-m-d')));
    $publishDateValue = $toDisplayDate(old('publish_date', $announcement?->publish_date?->format('Y-m-d') ?? now()->format('Y-m-d')));

    $inputBaseClass =
        'mt-1.5 block w-full rounded-lg border sm:text-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2';
    $inputStateClass = fn(string $field) => $errors->has($field)
        ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-500/30'
        : 'border-gray-300 placeholder-gray-400 focus:border-primary-500 focus:ring-primary-500/20';
@endphp

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <section class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="title" class="block text-sm font-medium text-gray-700">Judul Informasi <span
                        class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $announcement->title ?? '') }}"
                    placeholder="Judul Informasi" required class="{{ $inputBaseClass }} {{ $inputStateClass('title') }}">
                @error('title')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="content" class="block text-sm font-medium text-gray-700">Isi Informasi <span
                        class="text-red-500">*</span></label>
                <textarea id="content" name="content" rows="5" placeholder="Isi Informasi" required
                    class="{{ $inputBaseClass }} {{ $inputStateClass('content') }}">{{ old('content', $announcement->content ?? '') }}</textarea>
                @error('content')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <x-ui.select id="type" name="type" label="Jenis" :options="$typeOptions" placeholder="Pilih jenis"
                    :value="old('type', $announcement->type ?? 'PENGUMUMAN')" variant="form" :required="true"
                    :searchable="false" />
            </div>

            <div>
                <label for="letter_number" class="block text-sm font-medium text-gray-700">Nomor Surat <span
                        class="text-red-500">*</span></label>
                <input type="text" id="letter_number" name="letter_number"
                    value="{{ old('letter_number', $announcement->letter_number ?? '') }}" placeholder="Nomor Surat"
                    required class="{{ $inputBaseClass }} {{ $inputStateClass('letter_number') }}">
                @error('letter_number')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="created_date" class="block text-sm font-medium text-gray-700">Tanggal Create <span
                        class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="text" id="created_date" name="created_date" value="{{ $createdDateValue }}"
                        placeholder="dd/mm/yyyy" autocomplete="off" data-flatpickr readonly required
                        class="{{ $inputBaseClass }} {{ $inputStateClass('created_date') }} pr-10 cursor-pointer">
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v11a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                @error('created_date')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="publish_date" class="block text-sm font-medium text-gray-700">Tanggal Publish <span
                        class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="text" id="publish_date" name="publish_date" value="{{ $publishDateValue }}"
                        placeholder="dd/mm/yyyy" autocomplete="off" data-flatpickr readonly required
                        class="{{ $inputBaseClass }} {{ $inputStateClass('publish_date') }} pr-10 cursor-pointer">
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v11a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                @error('publish_date')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="author_name" class="block text-sm font-medium text-gray-700">Author <span
                        class="text-red-500">*</span></label>
                <input type="text" id="author_name" value="{{ $authorName }}" readonly
                    class="{{ $inputBaseClass }} border-gray-200 bg-gray-50 text-gray-700 focus:border-gray-200 focus:ring-0">
                <input type="hidden" name="author_id" value="{{ old('author_id', $authorId) }}">
                @error('author_id')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5">
        <div class="mb-4">
            <h3 class="text-base font-semibold text-gray-900">Publikasi Data</h3>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <label class="cursor-pointer">
                <input type="radio" name="is_active" value="1" class="peer sr-only"
                    {{ $activeValue === '1' ? 'checked' : '' }}>
                <div
                    class="flex items-center rounded-lg border-2 border-gray-200 p-3 transition-all duration-200 peer-checked:border-primary-500 peer-checked:bg-primary-50">
                    <div class="flex h-5 w-5 items-center justify-center rounded-full border-2 border-gray-300 transition-all duration-200 peer-checked:border-primary-600 peer-checked:bg-primary-600">
                        <div class="h-2.5 w-2.5 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                    </div>
                    <div class="ml-3">
                        <span class="block text-sm font-medium text-gray-700 peer-checked:text-primary-900">Publish</span>
                        <span class="block text-xs text-gray-500 peer-checked:text-primary-700">Data akan ditampilkan.</span>
                    </div>
                </div>
            </label>

            <label class="cursor-pointer">
                <input type="radio" name="is_active" value="0" class="peer sr-only"
                    {{ $activeValue === '0' ? 'checked' : '' }}>
                <div
                    class="flex items-center rounded-lg border-2 border-gray-200 p-3 transition-all duration-200 peer-checked:border-red-500 peer-checked:bg-red-50">
                    <div class="flex h-5 w-5 items-center justify-center rounded-full border-2 border-gray-300 transition-all duration-200 peer-checked:border-red-600 peer-checked:bg-red-600">
                        <div class="h-2.5 w-2.5 rounded-full bg-white opacity-0 peer-checked:opacity-100"></div>
                    </div>
                    <div class="ml-3">
                        <span class="block text-sm font-medium text-gray-700 peer-checked:text-red-900">Unpublish</span>
                        <span class="block text-xs text-gray-500 peer-checked:text-red-700">Data tidak ditampilkan.</span>
                    </div>
                </div>
            </label>
        </div>
        @error('is_active')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </section>

    <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-2 sm:flex-row">
        <a href="{{ route('operator.announcements.index') }}"
            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
            Batal
        </a>

        <button type="submit"
            class="inline-flex items-center justify-center rounded-lg border border-transparent bg-primary-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-600 focus:ring-offset-2">
            {{ $submitLabel }}
        </button>
    </div>
</form>

