document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('quantity');

    if (!input) {
        return;
    }

    const minimum = Number(input.min) || 1;
    const maximum = Number(input.max) || Number.MAX_SAFE_INTEGER;

    document.querySelector('.quantity-left-minus')?.addEventListener('click', () => {
        input.value = Math.max(minimum, (Number(input.value) || minimum) - 1);
    });

    document.querySelector('.quantity-right-plus')?.addEventListener('click', () => {
        input.value = Math.min(maximum, (Number(input.value) || minimum) + 1);
    });
});
