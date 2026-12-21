<x-layouts.app title="Edit Task">

    <x-page-header
        title="Edit Task"
        description="Update the details of your task" />

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

        <form action="{{ route('tasks.update', $task) }}"
            method="POST">

            @csrf
            @method('PUT')

            <x-form.input
                label="Task Title"
                name="title"
                :value="$task->title" />

            <div class="mb-5">

                <label class="mb-2 block text-sm font-semibold text-slate-700">Description</label>

                <textarea name="description"
                    class="min-h-28 w-full resize-y rounded-lg border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">{{ old('description', $task->description) }}</textarea>

                @error('description')
                <div class="mt-1.5 text-sm text-red-600">{{ $message }}</div>
                @enderror

            </div>

            <div class="mb-5">

                <label class="mb-2 block text-sm font-semibold text-slate-700">Status</label>

                <select name="status" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">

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

            <x-button type="submit">
                Update Task
            </x-button>

            <a href="{{ route('tasks.index') }}"
                class="ml-2 inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Cancel
            </a>

        </form>

    </div>

</x-layouts.app>