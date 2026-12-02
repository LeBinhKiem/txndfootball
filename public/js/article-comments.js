(() => {
    let region = document.querySelector('[data-comments]');
    if (!region || !window.fetch) return;

    const imageTypes = 'image/jpeg,image/png,image/webp,image/gif';
    let pending = false;

    function resize(textarea) {
        if (!textarea || !textarea.getClientRects().length) return;
        textarea.style.height = 'auto';
        textarea.style.height = `${textarea.scrollHeight}px`;
    }

    function showStatus(message, form) {
        const status = form?.querySelector('.article-comment-form__error') || region.querySelector('[data-comments-status]');
        status.textContent = message;
        status.hidden = !message;
        if (form?.elements.comment) {
            if (message) form.elements.comment.setAttribute('aria-invalid', 'true');
            else form.elements.comment.removeAttribute('aria-invalid');
        }
        if (message && !form?.elements.comment) window.siteNotifications?.show('error', message);
    }

    function updatePreview(form) {
        const preview = form.querySelector('[data-comment-preview]');
        if (!preview) return;
        const file = form.elements.attachment.files[0];
        const sticker = form.querySelector(`[data-sticker="${CSS.escape(form.elements.sticker.value)}"]`);
        preview.querySelector('[data-comment-preview-label]').textContent = file?.name || sticker?.textContent || '';
        preview.hidden = !file && !sticker;
    }

    function enableControls() {
        region.querySelectorAll('[data-enhance-comment]').forEach((control) => { control.hidden = false; });
        region.querySelectorAll('textarea[name="comment"]').forEach(resize);
        region.querySelectorAll('[data-edit-seconds]').forEach((form) => {
            form.dataset.editUntil = Date.now() + Number(form.dataset.editSeconds) * 1000;
        });
    }

    function closeEditor(form) {
        const menu = form.closest('.article-comment').querySelector('.article-comment-menu');
        form.hidden = true;
        menu.querySelector('summary').focus();
    }

    function expireEditors() {
        region.querySelectorAll('[data-edit-until]').forEach((form) => {
            if (Date.now() < Number(form.dataset.editUntil)) return;
            const editLink = form.closest('.article-comment').querySelector('[data-edit-comment]');
            if (form.contains(document.activeElement) || editLink === document.activeElement) closeEditor(form);
            editLink.remove();
            form.remove();
        });
    }

    function chooseReply(form, button) {
        form.closest('.article-comment-branch').hidden = false;
        form.hidden = false;
        form.elements.parent_id.value = button.dataset.replyTo;
        form.elements.comment.placeholder = button.dataset.replyLabel;
        form.querySelector('label').textContent = button.dataset.replyLabel;
        resize(form.elements.comment);
    }

    function preserveDrafts(submitted) {
        return [...region.querySelectorAll('.article-comment-form')]
            .filter((form) => form !== submitted && !form.hidden)
            .map((form) => ({
                key: form.dataset.commentForm,
                comment: form.elements.comment.value,
                parent: form.elements.parent_id?.value,
                sticker: form.elements.sticker?.value,
                files: form.elements.attachment?.files,
                openEditor: form.hasAttribute('data-edit-form'),
            }));
    }

    function restoreDrafts(drafts) {
        drafts.forEach(({ key, comment, parent, sticker, files, openEditor }) => {
            const form = region.querySelector(`[data-comment-form="${CSS.escape(key)}"]`);
            if (!form) return;
            if (openEditor) form.hidden = false;
            if (parent) {
                const reply = form.closest('[data-comment-thread]').querySelector(`[data-reply-to="${CSS.escape(parent)}"]`);
                if (reply) chooseReply(form, reply);
            }
            form.elements.comment.value = comment;
            if (files?.length) form.elements.attachment.files = files;
            if (sticker) form.elements.sticker.value = sticker;
            updatePreview(form);
            resize(form.elements.comment);
        });
    }

    async function refreshComments(url, form) {
        const response = await fetch(url, { headers: { 'X-Article-Comments': '1' } });
        if (!response.ok) throw new Error();
        const next = new DOMParser().parseFromString(await response.text(), 'text/html').querySelector('[data-comments]');
        if (!next) throw new Error();

        const drafts = preserveDrafts(form);
        region.replaceWith(next);
        region = next;
        enableControls();
        restoreDrafts(drafts);
        const articleCount = document.querySelector('[data-article-comment-count]');
        if (articleCount) articleCount.textContent = region.dataset.count;

        const destination = new URL(url, window.location.href);
        window.history.replaceState(window.history.state, '', destination);
        const target = region.querySelector(destination.hash === '#comments' ? 'textarea' : destination.hash);
        target?.focus({ preventScroll: true });
        target?.scrollIntoView({ block: 'nearest' });
    }

    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (event.defaultPrevented || !region.contains(form) || !form.matches('[data-comment-form]')) return;
        event.preventDefault();
        if (pending) return;

        const submitter = event.submitter;
        const data = new FormData(form);
        if (submitter?.name) data.set(submitter.name, submitter.value);
        const isReaction = form.hasAttribute('data-reaction-form');
        let saved = false;
        pending = true;
        form.setAttribute('aria-busy', 'true');
        showStatus('', form);

        try {
            const response = await fetch(form.action, { method: 'POST', body: data, headers: { Accept: 'application/json' } });
            if (response.redirected) {
                window.location.assign(response.url);
                return;
            }
            if (!response.ok) {
                const payload = await response.json().catch(() => ({}));
                const error = response.status === 429 ? region.dataset.rateError :
                    Object.values(payload.errors || {}).flat()[0] || (response.status === 403 && payload.message) || region.dataset.requestError;
                showStatus(error, form);
                return;
            }

            saved = true;
            const payload = await response.json();
            if (isReaction) {
                const next = new DOMParser().parseFromString(payload.html, 'text/html').querySelector('[data-comment-reactions]');
                if (!next) throw new Error();
                const refocus = form.contains(document.activeElement);
                form.closest('[data-comment-reactions]').replaceWith(next);
                if (refocus) next.querySelector('button').focus({ preventScroll: true });
            } else {
                await refreshComments(payload.url, form);
            }
        } catch {
            if (saved) {
                form.reset();
                updatePreview(form);
                showStatus(region.dataset.refreshError, form);
            } else {
                showStatus(region.dataset.requestError, form);
            }
        } finally {
            pending = false;
            form.removeAttribute('aria-busy');
        }
    });

    document.addEventListener('click', (event) => {
        const target = event.target;
        region.querySelectorAll('[data-comment-popover][open]').forEach((popover) => {
            if (!popover.contains(target)) popover.open = false;
        });
        if (!region.contains(target)) return;

        const reply = target.closest('[data-reply-to]');
        if (reply && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
            event.preventDefault();
            const form = reply.closest('[data-comment-thread]').querySelector('[data-reply-form]');
            chooseReply(form, reply);
            form.elements.comment.focus();
            return;
        }

        const edit = target.closest('[data-edit-comment]');
        if (edit && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
            event.preventDefault();
            edit.closest('details').open = false;
            const form = edit.closest('.article-comment').querySelector('[data-edit-form]');
            form.hidden = false;
            resize(form.elements.comment);
            form.elements.comment.focus();
            return;
        }

        const form = target.closest('.article-comment-form');
        if (!form) return;
        const textarea = form.elements.comment;
        const emoji = target.closest('[data-emoji]');
        const sticker = target.closest('[data-sticker]');
        if (emoji) {
            const text = emoji.dataset.emoji;
            if (textarea.value.length - (textarea.selectionEnd - textarea.selectionStart) + text.length <= textarea.maxLength) {
                textarea.setRangeText(text, textarea.selectionStart, textarea.selectionEnd, 'end');
            }
            emoji.closest('details').open = false;
            resize(textarea);
            textarea.focus();
        } else if (sticker) {
            form.elements.attachment.value = '';
            form.elements.sticker.value = sticker.dataset.sticker;
            sticker.closest('details').open = false;
            updatePreview(form);
            showStatus('', form);
            textarea.focus();
        } else if (target.closest('[data-remove-attachment]')) {
            form.elements.attachment.value = '';
            form.elements.sticker.value = '';
            updatePreview(form);
            textarea.focus();
        } else if (target.closest('[data-comment-gif]')) {
            form.elements.attachment.accept = 'image/gif';
            form.elements.attachment.click();
        } else if (target.closest('[data-comment-photo]') || target === form.elements.attachment) {
            if (target !== form.elements.attachment) form.elements.attachment.accept = imageTypes;
        } else if (target.closest('[data-cancel-edit]')) {
            form.reset();
            showStatus('', form);
            closeEditor(form);
        }
    });

    document.addEventListener('change', (event) => {
        const input = event.target;
        if (!region.contains(input) || !input.matches('input[name="attachment"]')) return;
        const file = input.files[0];
        if (file && file.size > 4 * 1024 * 1024) {
            input.value = '';
            showStatus(region.dataset.imageLimit, input.form);
        } else if (file && file.type && !imageTypes.split(',').includes(file.type)) {
            input.value = '';
            showStatus(region.dataset.imageType, input.form);
        } else if (file) {
            input.form.elements.sticker.value = '';
            showStatus('', input.form);
        }
        updatePreview(input.form);
    });

    document.addEventListener('input', (event) => {
        if (region.contains(event.target) && event.target.matches('textarea[name="comment"]')) resize(event.target);
    });

    document.addEventListener('keydown', (event) => {
        if (!region.contains(event.target)) return;
        if (event.key === 'Escape') {
            const popover = event.target.closest('[data-comment-popover][open]');
            if (popover) {
                popover.open = false;
                popover.querySelector('summary').focus();
            }
        } else if (event.key === 'Enter' && !event.shiftKey && !event.isComposing && event.target.matches('textarea[name="comment"]')) {
            event.preventDefault();
            event.target.form.requestSubmit();
        }
    });

    enableControls();
    window.setInterval(expireEditors, 1000);
})();
