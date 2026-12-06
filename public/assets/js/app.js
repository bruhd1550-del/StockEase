document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', () => sidebar.classList.toggle('is-open'));
    }

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    const saleRows = document.querySelectorAll('.sale-row');
    const totalDisplay = document.getElementById('saleTotal');
    const formatMoney = (value) => '$' + value.toFixed(2);
    const updateSaleTotal = () => {
        let total = 0;
        saleRows.forEach((row) => {
            const input = row.querySelector('.qty-input');
            const quantity = Math.max(0, Number.parseInt(input.value || '0', 10) || 0);
            const line = quantity * Number.parseFloat(row.dataset.price);
            total += line;
            row.querySelector('.line-total').textContent = formatMoney(line);
        });
        if (totalDisplay) totalDisplay.textContent = formatMoney(total);
    };
    document.querySelectorAll('.qty-input').forEach((input) => input.addEventListener('input', updateSaleTotal));
});
