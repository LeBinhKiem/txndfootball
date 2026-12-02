document.querySelectorAll('.admin-table-wrap [data-bs-toggle="dropdown"]').forEach((toggle) => {
    bootstrap.Dropdown.getOrCreateInstance(toggle, {
        popperConfig(defaults) {
            return { ...defaults, strategy: 'fixed' };
        },
    });
});

document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((trigger) => {
    bootstrap.Tooltip.getOrCreateInstance(trigger);
});

document.querySelectorAll('.admin-table-wrap').forEach((wrapper) => {
    const note = document.createElement('p');
    note.className = 'admin-table-hint';
    note.textContent = 'Cuộn ngang để xem thêm cột.';
    wrapper.before(note);

    const updateHint = () => {
        const overflows = wrapper.scrollWidth > wrapper.clientWidth;
        note.hidden = !overflows;
        wrapper.tabIndex = overflows ? 0 : -1;
    };

    const observer = new ResizeObserver(updateHint);
    observer.observe(wrapper);
    observer.observe(wrapper.querySelector('table'));
    updateHint();
});
