
@props(['task'])

@php
    $statusClasses = match ($task->status) {
        'pending' => 'bg-yellow-100 text-yellow-800',
        'in_progress' => 'bg-blue-100 text-blue-800',
        'completed' => 'bg-green-100 text-green-800',
        default => 'bg-gray-100 text-gray-800',
    };
@endphp

<article class="task-card bg-white border border-gray-200 rounded-lg shadow-sm p-5 flex flex-col gap-4">

    <h3 class="text-lg font-semibold text-gray-900">
        {{ $task->title }}
    </h3>

    <p class="text-sm text-gray-600 line-clamp-3">
        {{ $task->description ?? 'No description provided.' }}
    </p>

    <div>
        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $statusClasses }}">
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>
    </div>

    <div class="text-sm text-gray-500">
        Due Date: {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
    </div>

    <div class="flex flex-wrap gap-4 border-t border-gray-200 pt-4 mt-auto">

        <a href="{{ route('tasks.show', $task) }}"
           class="text-sm font-medium text-blue-600 hover:underline">
            View
        </a>

        <a href="{{ route('tasks.edit', $task) }}"
           class="text-sm font-medium text-gray-700 hover:underline">
            Edit
        </a>

        <button data-id="{{ $task->id }}"
                onclick="openDeleteConfirmation(this)"
                class="text-sm font-medium text-red-600 hover:underline">
            Delete
        </button>

    </div>

</article>
