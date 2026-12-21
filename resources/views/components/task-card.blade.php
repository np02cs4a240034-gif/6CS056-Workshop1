@props(['task'])

@php
    $statusStyles = [
        'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'in_progress' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
        'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
    ];

    $statusStyle = $statusStyles[$task->status] ?? 'bg-slate-100 text-slate-700 ring-slate-500/20';
@endphp

<article
    class="task-card flex min-h-64 flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-lg"
    data-search="{{ strtolower($task->title.' '.$task->description.' '.$task->status.' '.($task->due_date?->format('M d, Y') ?? '')) }}">
    <div class="flex items-start justify-between gap-3">
        <h2 class="line-clamp-2 text-lg font-bold leading-snug text-slate-950">{{ $task->title }}</h2>
        <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusStyle }}">
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>
    </div>

    <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-500">
        {{ $task->description ?: 'No description provided.' }}
    </p>

    <div class="mt-auto pt-5">
        <div class="flex items-center gap-2 border-t border-slate-100 pt-4 text-xs text-slate-500">
            <span class="font-medium text-slate-400">Due</span>
            <time class="font-semibold text-slate-700" datetime="{{ $task->due_date?->toDateString() }}">
                {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
            </time>
        </div>

        <div class="mt-4 flex items-center gap-2">
            <a href="{{ route('tasks.show', $task) }}"
                class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-brand-500 hover:text-brand-600">
                View
            </a>

            @can('manage-task', $task)
                <a href="{{ route('tasks.edit', $task) }}"
                    class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-brand-600">
                    Edit
                </a>

                <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                    class="ml-auto"
                    onsubmit="return confirm('Delete this task?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                        Delete
                    </button>
                </form>
            @endcan
        </div>
    </div>
</article>
