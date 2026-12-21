document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('task-search');
    const taskGrid = document.getElementById('task-grid');
    const searchEmptyState = document.getElementById('task-empty-search');

    if (!searchInput || !taskGrid) {
        return;
    }

    searchInput.addEventListener('input', () => {
        const query = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        taskGrid.querySelectorAll('.task-card').forEach((card) => {
            const isVisible = card.dataset.search.includes(query);
            card.hidden = !isVisible;
            visibleCount += isVisible ? 1 : 0;
        });

        if (searchEmptyState) {
            searchEmptyState.classList.toggle('hidden', visibleCount !== 0);
        }
    });
});
