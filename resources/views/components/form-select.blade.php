@props([
    'name',
    'label',
    'options' => [],
    'selected' => '',
])

<div>
    <label for="{{ $name }}" class="mb-2 block text-sm font-medium text-gray-700">{{ $label }}</label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500',
        ]) }}
    >
        @foreach($options as $value => $optionLabel)
            <option
                value="{{ $value }}"
                @selected((string) $selected === (string) $value)
            >
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
