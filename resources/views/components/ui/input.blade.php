@props(['name', 'label', 'type' => 'text', 'value' => '', 'placeholder' => '', 'required' => false])

@php
    $hasError = $errors->has($name);
    $stateClasses = $hasError
        ? 'border-red-300 text-red-900 placeholder-red-300 focus:ring-red-500 focus:border-red-500'
        : 'border-gray-300 text-gray-700 placeholder-gray-400 focus:ring-primary-500 focus:border-primary-500';
@endphp

<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">
        {{ $label }}
        @if ($required)
            <span class="text-red-500">*</span>
        @endif
    </label>
    <div class="mt-1.5 relative rounded-lg" x-data="{ inputValue: @js(old($name, $value) ?? '') }">
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" x-model="inputValue"
            @input="inputValue = inputValue.toUpperCase()" {{ $required ? 'required' : '' }}
            class="{{ $stateClasses }} block w-full rounded-lg border bg-white px-3 py-2.5 text-sm shadow-sm transition duration-150 ease-in-out focus:ring-2 uppercase"
            placeholder="{{ $placeholder }}">

        @error($name)
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                        clip-rule="evenodd" />
                </svg>
            </div>
        @enderror
    </div>

    @error($name)
        <p class="mt-2 text-sm text-red-600" id="{{ $name }}-error">{{ $message }}</p>
    @enderror
</div>
