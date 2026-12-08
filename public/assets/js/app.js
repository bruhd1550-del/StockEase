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
    const saleSelectedCount = document.getElementById('saleSelectedCount');
    const saleProductSearch = document.getElementById('saleProductSearch');
    const saleNoResults = document.getElementById('saleNoResults');
    const formatMoney = (value) => '$' + value.toFixed(2);
    const updateSaleTotal = () => {
        let total = 0;
        let selected = 0;
        saleRows.forEach((row) => {
            const input = row.querySelector('.qty-input');
            if (!input) return;
            const maximum = Number.parseInt(input.max || '0', 10) || 0;
            let quantity = Number.parseInt(input.value || '0', 10) || 0;
            quantity = Math.max(0, Math.min(quantity, maximum));
            if (input.value !== String(quantity) && input.value !== '') input.value = String(quantity);
            const line = quantity * Number.parseFloat(row.dataset.price);
            total += line;
            if (quantity > 0) selected += 1;
            const lineDisplay = row.querySelector('.line-total');
            if (lineDisplay) lineDisplay.textContent = formatMoney(line);
            row.classList.toggle('sale-row-selected', quantity > 0);
        });
        if (totalDisplay) totalDisplay.textContent = formatMoney(total);
        if (saleSelectedCount) saleSelectedCount.textContent = String(selected);
    };
    document.querySelectorAll('.qty-input').forEach((input) => {
        input.addEventListener('input', updateSaleTotal);
        input.addEventListener('change', updateSaleTotal);
    });
    updateSaleTotal();

    if (saleProductSearch) {
        const filterSaleProducts = () => {
            const term = saleProductSearch.value.trim().toLowerCase();
            let visible = 0;
            saleRows.forEach((row) => {
                const matches = !term || (row.dataset.search || '').includes(term);
                row.hidden = !matches;
                if (matches) visible += 1;
            });
            if (saleNoResults) saleNoResults.hidden = visible !== 0;
        };
        saleProductSearch.addEventListener('input', filterSaleProducts);
    }

    const supplierSearch = document.getElementById('supplierSearch');
    const supplierRows = document.querySelectorAll('.supplier-row');
    const supplierVisibleCount = document.getElementById('supplierVisibleCount');
    const supplierNoResults = document.getElementById('supplierNoResults');
    if (supplierSearch) {
        const filterSuppliers = () => {
            const term = supplierSearch.value.trim().toLowerCase();
            let visible = 0;
            supplierRows.forEach((row) => {
                const matches = !term || (row.dataset.search || '').includes(term);
                row.hidden = !matches;
                if (matches) visible += 1;
            });
            if (supplierVisibleCount) supplierVisibleCount.textContent = String(visible);
            if (supplierNoResults) supplierNoResults.hidden = visible !== 0;
        };
        supplierSearch.addEventListener('input', filterSuppliers);
    }

    const inventorySearch = document.getElementById('inventorySearch');
    const inventoryTypeFilter = document.getElementById('inventoryTypeFilter');
    const inventoryRows = document.querySelectorAll('.inventory-row');
    const inventoryNoResults = document.getElementById('inventoryNoResults');
    if (inventorySearch || inventoryTypeFilter) {
        const filterInventory = () => {
            const term = (inventorySearch?.value || '').trim().toLowerCase();
            const group = inventoryTypeFilter?.value || 'all';
            let visible = 0;
            inventoryRows.forEach((row) => {
                const matchesSearch = !term || (row.dataset.search || '').includes(term);
                const matchesType = group === 'all' || row.dataset.group === group;
                const matches = matchesSearch && matchesType;
                row.hidden = !matches;
                if (matches) visible += 1;
            });
            if (inventoryNoResults) inventoryNoResults.hidden = visible !== 0;
        };
        inventorySearch?.addEventListener('input', filterInventory);
        inventoryTypeFilter?.addEventListener('change', filterInventory);
    }
});
