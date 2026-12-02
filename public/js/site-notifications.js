(() => {
    const stack = document.querySelector('[data-notifications]');
    const template = stack.querySelector('[data-notification-template]');
    const kinds = JSON.parse(stack.querySelector('[data-notification-kinds]').textContent);
    const dialog = document.querySelector('[data-notification-dialog]');
    const confirmMessage = dialog.querySelector('#site-confirm-message');
    const confirmButton = dialog.querySelector('[data-notification-confirm]');
    const approvedForms = new WeakSet();
    let resolveConfirmation;

    const cards = () => [...stack.querySelectorAll('.site-toast')];
    const isUrgent = (type) => type === 'error' || type === 'warning';

    function announce(notices) {
        for (const [urgent, region] of [[false, 'status'], [true, 'alert']]) {
            const text = notices.filter((notice) => isUrgent(notice.dataset.noticeType) === urgent)
                .map((notice) => notice.querySelector('.site-toast__copy').innerText.trim()).join(' ');

            if (text) {
                const liveRegion = stack.querySelector(`[data-notification-${region}]`);
                liveRegion.replaceChildren(document.createTextNode(text));
            }
        }
    }

    function activate(card) {
        let timer;
        const closeButton = card.querySelector('[data-notification-close]');
        const dismiss = () => {
            window.clearTimeout(timer);
            card.remove();
        };

        closeButton.hidden = false;
        closeButton.addEventListener('click', dismiss);

        if (isUrgent(card.dataset.noticeType)) return;

        const pause = () => window.clearTimeout(timer);
        const delay = Math.min(15000, 6500 + card.textContent.trim().length * 30);
        const resume = () => {
            pause();
            if (!card.matches(':hover, :focus-within')) timer = window.setTimeout(dismiss, delay);
        };
        card.addEventListener('mouseenter', pause);
        card.addEventListener('mouseleave', resume);
        card.addEventListener('focusin', pause);
        card.addEventListener('focusout', () => queueMicrotask(resume));
        resume();
    }

    function show(type, message, title) {
        if (!Object.prototype.hasOwnProperty.call(kinds, type)) type = 'info';

        const [defaultTitle, icon] = kinds[type];
        const heading = title || defaultTitle;
        const text = String(message ?? '').trim();
        const duplicate = cards().some((card) => card.dataset.noticeType === type
            && card.querySelector('.site-toast__title').textContent === heading
            && card.querySelector('.site-toast__message').textContent === text);
        if (duplicate) return;

        const card = template.content.firstElementChild.cloneNode(true);
        card.dataset.noticeType = type;
        card.querySelector('.site-toast__icon i').classList.add(icon);
        card.querySelector('.site-toast__title').textContent = heading;
        card.querySelector('.site-toast__message').textContent = text;
        stack.prepend(card);
        activate(card);
        announce([card]);
    }

    function ask(message, action) {
        if (typeof dialog.showModal !== 'function') return Promise.resolve(window.confirm(message));
        if (dialog.open) return Promise.resolve(false);

        confirmMessage.textContent = message;
        confirmButton.textContent = action || confirmButton.dataset.defaultAction;
        dialog.showModal();
        return new Promise((resolve) => {
            resolveConfirmation = resolve;
        });
    }

    function finishConfirmation(confirmed) {
        const resolve = resolveConfirmation;
        resolveConfirmation = undefined;
        dialog.close();
        resolve?.(confirmed);
    }

    dialog.querySelector('form').addEventListener('submit', (event) => {
        event.preventDefault();
        finishConfirmation(event.submitter === confirmButton);
    });

    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        finishConfirmation(false);
    });

    document.addEventListener('submit', async (event) => {
        const form = event.target;
        const submitter = event.submitter;
        const message = submitter?.dataset.confirm || form.dataset.confirm;

        if (!message || approvedForms.has(form) || event.defaultPrevented) return;

        event.preventDefault();
        const action = submitter?.dataset.confirmAction || form.dataset.confirmAction;
        if (!await ask(message, action)) return;

        approvedForms.add(form);
        try {
            form.requestSubmit(submitter || undefined);
        } finally {
            approvedForms.delete(form);
        }
    });

    const existing = cards();
    existing.forEach(activate);
    if (existing.length) requestAnimationFrame(() => announce(existing));
    window.siteNotifications = { show, ask };
})();
