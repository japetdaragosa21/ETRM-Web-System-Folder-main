(() => {
    const search = document.getElementById('user-search');
    const roleFilter = document.getElementById('role-filter');
    const table = document.getElementById('users-table');
    const visibleCount = document.getElementById('visible-count');

    if (!search || !roleFilter || !table || !visibleCount) return;

    const rows = Array.from(table.querySelectorAll('[data-user-row]'));
    const noMatches = document.getElementById('no-matches');
    const total = rows.length;

    const filterUsers = () => {
        const query = search.value.trim().toLocaleLowerCase();
        const selectedRole = roleFilter.value;
        let visible = 0;

        rows.forEach((row) => {
            const matchesQuery = row.textContent.toLocaleLowerCase().includes(query);
            const matchesRole = !selectedRole || row.dataset.role === selectedRole;
            const matches = matchesQuery && matchesRole;
            row.hidden = !matches;
            if (matches) visible++;
        });

        if (noMatches) noMatches.hidden = visible !== 0;
        visibleCount.textContent = `Showing ${visible} of ${total} users`;
    };

    search.addEventListener('input', filterUsers);
    roleFilter.addEventListener('change', filterUsers);
})();
