<x-layouts.app title="Edit Task">

    <x-page-header
        title="Edit Task"
        description="Update the details of your task" />

    <div class="w-full rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

        <form action="{{ route('tasks.update', $task) }}"
            method="POST">

            @csrf
            @method('PUT')

            <x-form.input
                label="Task Title"
                name="title"
                :value="$task->title" />

            <div class="mb-5">

                <label class="mb-2 block text-sm font-semibold text-gray-700">Description</label>

                <textarea name="description"
                    class="block min-h-28 w-full resize-y rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">{{ old('description', $task->description) }}</textarea>

                @error('description')
                <div class="mt-1.5 text-sm text-red-600">{{ $message }}</div>
                @enderror

            </div>

            <div class="mb-5">

                <label class="mb-2 block text-sm font-semibold text-gray-700">Status</label>

                <select name="status" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">

                    @foreach([
                    'pending' => 'Pending',
                    'in_progress' => 'In Progress',
                    'completed' => 'Completed'
                    ] as $value => $label)

                    <option value="{{ $value }}"
                        @selected(old('status', $task->status) === $value)>
                        {{ $label }}
                    </option>

                    @endforeach

                </select>

                @error('status')
                <div class="mt-1.5 text-sm text-red-600">{{ $message }}</div>
                @enderror

            </div>

            <x-form.input
                label="Due Date"
                name="due_date"
                type="date"
                :value="$task->due_date?->format('Y-m-d') ?? ''" />

            <div class="flex flex-col gap-3 sm:flex-row">
                <x-button type="submit">Update Task</x-button>

            <a href="{{ route('tasks.index') }}"
                class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            </div>

        </form>

    </div>

</x-layouts.app>