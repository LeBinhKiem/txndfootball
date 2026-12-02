const productBuy = document.querySelector('[data-product-buy]');

if (productBuy) {
    const quantity = productBuy.elements.amount;
    const [decrease, increase] = productBuy.querySelectorAll('[data-product-step]');
    const min = Number(quantity.min);
    const max = Number(quantity.max);

    const updateButtons = () => {
        const value = quantity.valueAsNumber;
        decrease.disabled = !Number.isFinite(value) || value <= min;
        increase.disabled = value >= max;
    };

    decrease.addEventListener('click', () => {
        quantity.stepDown();
        updateButtons();
    });
    increase.addEventListener('click', () => {
        quantity.stepUp();
        updateButtons();
    });

    quantity.addEventListener('input', updateButtons);
    updateButtons();
}
