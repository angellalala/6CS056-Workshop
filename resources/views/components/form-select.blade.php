@props(['name', 'label', 'options' => [], 'value' => ''])

<div>
    <label for="{{ $name }}"
           class="block mb-2 text-sm font-medium text-gray-700">
        {{ $label }}
    </label>

    <select id="{{ $name }}"
            name="{{ $name }}"
            {{ $attributes->merge(['class' => 'w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none']) }}>

        @foreach ($options as $key => $text)
            <option value="{{ $key }}"
                @selected((string) old($name, $value) === (string) $key)>
                {{ $text }}
            </option>
        @endforeach

    </select>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
