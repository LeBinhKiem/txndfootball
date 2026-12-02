const cartPage = document.querySelector('[data-cart]');

if (cartPage) {
    const selector = '[data-cart-item]';
    const list = cartPage.querySelector('[data-cart-items]');
    const content = cartPage.querySelector('[data-cart-content]');
    const empty = cartPage.querySelector('[data-cart-empty]');
    const checkout = cartPage.querySelector('[data-cart-checkout]');
    const review = cartPage.querySelector('[data-cart-review]');
    const alert = cartPage.querySelector('[data-cart-alert]');
    const total = cartPage.querySelector('[data-cart-total]');
    const count = cartPage.querySelector('[data-cart-count]');
    const continueShopping = cartPage.querySelector('[data-cart-continue]');
    const csrfToken = cartPage.querySelector('input[name="_token"]').value;
    const money = new Intl.NumberFormat(cartPage.dataset.locale);
    let pending = 0;

    function formatMoney(value) {
        return money.format(value) + ' ' + cartPage.dataset.currency;
    }

    function validQuantity(quantity, stock) {
        return Number.isInteger(quantity) && quantity >= 1 && quantity <= stock;
    }

    function syncSummary() {
        const items = Array.from(list.querySelectorAll(selector));
        const isEmpty = items.length === 0;
        const requiresReview = items.some((item) => !validQuantity(Number(item.dataset.quantity), Number(item.dataset.stock)));
        const amount = items.reduce((sum, item) => sum + Number(item.dataset.subtotal), 0);
        const formatted = formatMoney(amount);

        if (total.textContent !== formatted) total.textContent = formatted;
        count.textContent = items.length;
        content.hidden = isEmpty;
        empty.hidden = !isEmpty;
        continueShopping.hidden = isEmpty;
        review.hidden = !requiresReview;

        if (isEmpty || requiresReview || pending > 0) {
            checkout.removeAttribute('href');
            checkout.setAttribute('aria-disabled', 'true');
        } else {
            checkout.href = checkout.dataset.href;
            checkout.removeAttribute('aria-disabled');
        }
    }

    function syncItem(item, busy) {
        const input = item.querySelector('[data-cart-quantity]');
        item.querySelector('[data-cart-remove]').disabled = busy;
        item.toggleAttribute('data-cart-pending', busy);
        if (!input) return;

        const quantity = Number(item.dataset.quantity);
        const stock = Number(item.dataset.stock);
        input.readOnly = busy;
        item.querySelector('[data-cart-step="-1"]').disabled = busy || quantity <= 1;
        item.querySelector('[data-cart-step="1"]').disabled = busy || quantity >= stock;

        if (!busy) {
            input.value = quantity;
            const valid = validQuantity(quantity, stock);
            if (valid) input.removeAttribute('aria-invalid');
            else input.setAttribute('aria-invalid', 'true');
            item.querySelector('[data-cart-item-warning]').hidden = valid;
        }
    }

    function showError(message) {
        alert.parentElement.hidden = false;
        alert.textContent = message;
    }

    async function save(item, type, amount) {
        if (item.hasAttribute('data-cart-pending')) return;
        const focused = item.contains(document.activeElement) ? document.activeElement : null;
        let focusAfterRemoval = null;
        let failureMessage = cartPage.dataset.saveError;
        const form = new URLSearchParams({ _token: csrfToken, product_id: item.dataset.productId, type });
        if (type === 'update') form.set('amount', amount);

        pending += 1;
        alert.parentElement.hidden = true;
        alert.textContent = '';
        syncItem(item, true);
        syncSummary();

        try {
            const response = await fetch(cartPage.dataset.updateUrl, {
                method: 'POST',
                body: form,
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) throw new Error();
            const result = await response.json();
            if (result.status !== 1) {
                failureMessage = result.message || failureMessage;
                throw new Error();
            }

            if (type === 'remove') {
                const neighbor = item.nextElementSibling || item.previousElementSibling;
                focusAfterRemoval = neighbor?.querySelector('[data-cart-remove]') || empty.querySelector('h2');
                item.remove();
            } else {
                const subtotal = Number(item.dataset.unitPrice) * amount;
                item.dataset.quantity = amount;
                item.dataset.subtotal = subtotal;
                item.querySelector('[data-cart-line-total]').textContent = formatMoney(subtotal);
            }
        } catch {
            showError(failureMessage);
        } finally {
            pending -= 1;
            if (item.isConnected) syncItem(item, false);
            syncSummary();
            if (focused && (document.activeElement === document.body || document.activeElement === focused)) {
                const target = focusAfterRemoval || (focused.disabled ? item.querySelector('[data-cart-quantity]') : focused);
                target?.focus();
            }
        }
    }

    function updateQuantity(item, quantity) {
        if (item.hasAttribute('data-cart-pending')) return;
        const previous = Number(item.dataset.quantity);
        if (!validQuantity(quantity, Number(item.dataset.stock))) {
            item.querySelector('[data-cart-quantity]').value = previous;
            showError(cartPage.dataset.quantityError);
            return;
        }
        if (quantity !== previous) save(item, 'update', quantity);
    }

    list.addEventListener('click', async (event) => {
        const button = event.target.closest('button');
        if (!button || button.disabled) return;
        const item = button.closest(selector);

        if (button.hasAttribute('data-cart-remove')) {
            const message = cartPage.dataset.confirmMessage;
            const confirmed = window.siteNotifications
                ? await window.siteNotifications.ask(message, cartPage.dataset.confirmAction)
                : window.confirm(message);
            if (confirmed) save(item, 'remove');
        } else if (button.hasAttribute('data-cart-step')) {
            const next = Number(item.dataset.quantity) + Number(button.dataset.cartStep);
            updateQuantity(item, Math.max(1, Math.min(Number(item.dataset.stock), next)));
        }
    });

    list.addEventListener('change', (event) => {
        if (event.target.matches('[data-cart-quantity]')) {
            updateQuantity(event.target.closest(selector), event.target.valueAsNumber);
        }
    });

    list.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && event.target.matches('[data-cart-quantity]')) {
            event.target.blur();
        }
    });
}
