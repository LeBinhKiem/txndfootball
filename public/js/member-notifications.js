(() => {
    const dropdown = document.querySelector('[data-member-notifications]');
    if (!dropdown) return;

    const bell = dropdown.querySelector('summary');
    const badge = bell.querySelector('.site-member-bell__count');
    const baseLabel = bell.getAttribute('aria-label');
    const body = dropdown.querySelector('[data-member-notification-body]');
    const loading = body.querySelector('[data-member-notification-loading]');
    const results = body.querySelector('[data-member-notification-results]');
    let countPending = false;
    let recentPending = false;

    async function refreshUnread() {
        if (document.hidden || countPending) return;

        countPending = true;
        try {
            const response = await fetch(dropdown.dataset.unreadUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok || response.redirected) return;

            const { count } = await response.json();
            badge.textContent = count > 99 ? '99+' : count;
            badge.hidden = !count;
            bell.setAttribute('aria-label', count
                ? baseLabel + ' · ' + dropdown.dataset.unreadLabel.replace(':count', count)
                : baseLabel);
        } catch {
            // The inbox remains accessible while the unread count is unavailable.
        } finally {
            countPending = false;
        }
    }

    async function refreshRecent() {
        if (recentPending) return;

        recentPending = true;
        loading.hidden = results.children.length > 0;
        body.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(dropdown.dataset.recentUrl);
            if (!response.ok || response.redirected) throw new Error();

            results.innerHTML = await response.text();
        } catch {
            const message = document.createElement('p');
            message.className = 'site-member-notification-message';
            message.setAttribute('role', 'status');
            message.textContent = dropdown.dataset.loadError;
            results.replaceChildren(message);
        } finally {
            loading.hidden = true;
            body.removeAttribute('aria-busy');
            recentPending = false;
        }
    }

    dropdown.addEventListener('toggle', () => {
        if (dropdown.open) {
            refreshRecent();
            refreshUnread();
        }
    });

    dropdown.addEventListener('focusout', (event) => {
        if (event.relatedTarget && !dropdown.contains(event.relatedTarget)) dropdown.open = false;
    });

    document.addEventListener('click', (event) => {
        if (!dropdown.contains(event.target)) dropdown.open = false;
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && dropdown.open) {
            event.preventDefault();
            dropdown.open = false;
            bell.focus();
        }
    });

    refreshUnread();
    window.setInterval(refreshUnread, 60000);
    document.addEventListener('visibilitychange', refreshUnread);
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            dropdown.open = false;
            refreshUnread();
        }
    });
})();

(() => {
    const inbox = document.querySelector('[data-member-inbox]');
    const master = inbox?.querySelector('[data-inbox-select-all]');
    if (!master) return;

    const items = Array.from(inbox.querySelectorAll('[data-inbox-item]'));
    const commands = inbox.querySelectorAll('[data-inbox-command]');
    const count = inbox.querySelector('[data-inbox-selection]');

    function updateSelection() {
        const selected = items.filter((item) => item.checked).length;
        const label = count.dataset.label.replace(':count', selected);

        master.checked = items.length > 0 && selected === items.length;
        master.indeterminate = selected > 0 && selected < items.length;
        commands.forEach((command) => { command.disabled = selected === 0; });
        if (count.textContent !== label) count.textContent = label;
    }

    master.addEventListener('change', () => {
        items.forEach((item) => { item.checked = master.checked; });
        updateSelection();
    });

    items.forEach((item) => item.addEventListener('change', updateSelection));
    inbox.querySelector('[data-inbox-select-all-control]').hidden = false;
    count.hidden = false;
    updateSelection();
    window.addEventListener('pageshow', updateSelection);
})();
