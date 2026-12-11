@props(['id', 'placeholder' => 'Search...'])

<div style="margin-bottom: 15px;">
    <input
        type="search"
        id="{{ $id }}"
        placeholder="{{ $placeholder }}"
        autocomplete="off"
    >
</div>