
@props(['id', 'placeholder' => 'Search...'])

<div class="w-full sm:max-w-sm">
    <input
        type="search"
        id="{{ $id }}"
        placeholder="{{ $placeholder }}"
        aria-label="{{ $placeholder }}"
        autocomplete="off"
        class="w-full rounded-lg border border-gray-300
               bg-white px-4 py-2.5 text-sm
               focus:border-blue-500 focus:ring-2
               focus:ring-blue-200 focus:outline-none"
    >
</div>
