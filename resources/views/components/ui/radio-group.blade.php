@props(['name', 'label', 'value' => '1', 'options' => ['1' => 'Publish', '0' => 'Un Publish']])

<div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
        {{ $label }}
    </label>
    <div class="flex items-center space-x-4">
        @foreach($options as $val => $text)
            <label class="inline-flex items-center cursor-pointer group pb-1">
                <input type="radio" 
                       name="{{ $name }}" 
                       value="{{ $val }}" 
                       {{ old($name, (string)$value) === (string)$val ? 'checked' : '' }}
                       class="form-radio text-primary-600 border-gray-300 focus:ring-primary-500 h-4.5 w-4.5 transition duration-150 ease-in-out group-hover:border-primary-400">
                <span class="ml-2.5 text-sm {{ old($name, (string)$value) === (string)$val ? 'text-gray-900 font-medium' : 'text-gray-600 group-hover:text-gray-800' }}">
                    {{ $text }}
                </span>
            </label>
        @endforeach
    </div>
    @error($name)
        <p class="mt-2 text-sm text-red-600" id="{{ $name }}-error">{{ $message }}</p>
    @enderror
</div>
