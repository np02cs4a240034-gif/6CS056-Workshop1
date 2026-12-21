<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        <a href="{{ route('tasks.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
            + Create Task
        </a>
    </x-page-header>

    @if(session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5">
        <div class="mb-5">
            <label for="task-search" class="sr-only">Search tasks</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400" aria-hidden="true">⌕</span>
                <input
                    id="task-search"
                    type="search"
                    placeholder="Search tasks..."
                    autocomplete="off"
                    class="w-full rounded-xl border border-slate-200 bg-white py-3 pr-4 pl-10 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">
            </div>
        </div>

        @if($tasks->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <div class="mx-auto flex size-12 items-center justify-center rounded-full bg-slate-100 text-xl text-slate-500">✓</div>
                <h2 class="mt-4 text-lg font-bold text-slate-900">No tasks found</h2>
                <p class="mt-1 text-sm text-slate-500">Create your first task to get started.</p>
            </div>
        @else
            <div id="task-grid" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach($tasks as $task)
                    <x-task-card :task="$task" />
                @endforeach
            </div>

            <div id="task-empty-search" class="hidden rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <h2 class="text-lg font-bold text-slate-900">No matching tasks</h2>
                <p class="mt-1 text-sm text-slate-500">Try a different title, description, status, or due date.</p>
            </div>
        @endif

        @if(method_exists($tasks, 'links'))
            <div class="mt-6">
                {{ $tasks->links() }}
            </div>
        @endif
    </div>

    <script src="{{ asset('js/tasks.js') }}" defer></script>
</x-layouts.app>