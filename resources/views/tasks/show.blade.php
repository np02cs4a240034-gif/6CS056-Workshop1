<x-layouts.app title="Task Details">

    <x-page-header
        title="Task Details"
        description="View information about this task">
        @can('manage-task', $task)
            <a href="{{ route('tasks.edit', $task) }}"
                class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                Edit Task
            </a>
        @endcan
    </x-page-header>

    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

        <h2 class="mb-6 text-xl font-bold text-gray-900">{{ $task->title }}</h2>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <div class="mb-1 text-sm font-medium text-gray-500">Description</div>
                <div class="text-base text-gray-900">{{ $task->description ?? 'No description provided.' }}</div>
            </div>

            <div>
                <div class="mb-1 text-sm font-medium text-gray-500">Status</div>
                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $task->status === 'completed' ? 'bg-green-100 text-green-700' : ($task->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </span>
            </div>

            <div>
                <div class="mb-1 text-sm font-medium text-gray-500">Due Date</div>
                <div class="text-base font-medium text-gray-900">{{ $task->due_date?->format('M d, Y') ?? 'Not set' }}</div>
            </div>

            <div>
                <div class="mb-1 text-sm font-medium text-gray-500">Created At</div>
                <div class="text-base font-medium text-gray-900">{{ $task->created_at->format('M d, Y H:i') }}</div>
            </div>
        </div>

        <div class="mt-6">
        <a href="{{ route('tasks.index') }}"
            class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Back to Tasks
        </a>
        </div>

    </div>

</x-layouts.app>