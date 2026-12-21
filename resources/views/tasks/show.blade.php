<x-layouts.app title="Task Details">

    <x-page-header
        title="Task Details"
        description="View information about this task">
        @can('manage-task', $task)
            <a href="{{ route('tasks.edit', $task) }}"
                class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-600">
                Edit Task
            </a>
        @endcan
    </x-page-header>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

        <h2 class="mb-6 text-xl font-bold text-slate-950">{{ $task->title }}</h2>

        <div class="mb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Description</div>

        <div class="mb-6 whitespace-pre-line text-sm leading-6 text-slate-700">
            {{ $task->description ?? 'No description provided.' }}
        </div>

        <div class="mb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Status</div>

        <div class="mb-6">
            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ match ($task->status) {
                'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                'in_progress' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                default => 'bg-slate-100 text-slate-700 ring-slate-500/20',
            } }}">
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
        </div>

        <div class="mb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Due Date</div>

        <div class="mb-6 text-sm font-medium text-slate-700">
            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
        </div>

        <div class="mb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Created At</div>

        <div class="mb-6 text-sm font-medium text-slate-700">
            {{ $task->created_at->format('M d, Y H:i') }}
        </div>

        <a href="{{ route('tasks.index') }}"
            class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            Back to Tasks
        </a>

    </div>

</x-layouts.app>