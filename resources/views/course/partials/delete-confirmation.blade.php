<form id="delete-confirmation" method="POST" data-mode="delete">
    @csrf
    @method('DELETE')

    <p>Are you sure you want to delete this course?</p>

    <div class="detail-label">Course</div>

    <div class="detail-value">
        <strong>{{ $course->title }}</strong>
    </div>

    <p>This action cannot be undone.</p>

    <div class="flex flex-wrap gap-3 mt-4">
        <button id="delete-button" class="btn-danger"
                data-id="{{ $course->id }}"
                type="button"
                onclick="confirmDelete(this)">
            Yes, Delete
        </button>

        <button type="button" class="btn-secondary" data-modal-close>
            Cancel
        </button>
    </div>
</form>