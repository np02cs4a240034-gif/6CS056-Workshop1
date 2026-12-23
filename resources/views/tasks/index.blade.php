<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        <a href="{{ route('tasks.create') }}"
            class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            + Create Task
        </a>
    </x-page-header>

    @if(session('success'))
    <x-alert>
        {{ session('success') }}
    </x-alert>
    @endif

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[600px] border-collapse">

                <thead>
                    <tr>
                        <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Task</th>
                        <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Status</th>
                        <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Due Date</th>
                        <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($tasks as $task)

                    <tr class="hover:bg-gray-50">
                        <td class="border-b border-gray-100 px-4 py-4 text-sm">
                            <strong class="whitespace-nowrap text-gray-900">{{ $task->title }}</strong>
                        </td>

                        <td class="border-b border-gray-100 px-4 py-4 text-sm">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $task->status === 'completed' ? 'bg-green-100 text-green-700' : ($task->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </td>

                        <td class="whitespace-nowrap border-b border-gray-100 px-4 py-4 text-sm text-gray-600">
                            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
                        </td>

                        <td class="border-b border-gray-100 px-4 py-4 text-sm">
                            <div class="flex flex-wrap gap-2 whitespace-nowrap">

                                <a href="{{ route('tasks.show', $task) }}"
                                    class="inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                    View
                                </a>

                                @can('manage-task', $task)
                                    <a href="{{ route('tasks.edit', $task) }}"
                                        class="inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                        Edit
                                    </a>

                                    <form action="{{ route('tasks.destroy', $task) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this task?')">

                                        @csrf
                                        @method('DELETE')

                                        <button                                         class="inline-flex cursor-pointer items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700">
                                            Delete
                                        </button>

                                    </form>
                                @endcan

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center">
                            <div class="text-gray-500">
                                <h3 class="text-base font-semibold text-gray-900">No tasks found</h3>
                                <p class="mt-1 text-sm">Create your first task to get started.</p>
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts.app>