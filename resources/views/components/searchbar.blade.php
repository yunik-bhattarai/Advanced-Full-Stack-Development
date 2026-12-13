@props(['id', 'placeholder' => 'Search...'])

<div class="searchbar">
    <label for="{{ $id }}" class="form-label">Search tasks</label>
    <input
        id="{{ $id }}"
        type="search"
        class="form-control"
        placeholder="{{ $placeholder }}"
        autocomplete="off">
</div>
