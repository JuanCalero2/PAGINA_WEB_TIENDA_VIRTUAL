document.addEventListener('DOMContentLoaded', function () {
    const refInput = document.getElementById('filter-reference');
    const nameInput = document.getElementById('filter-name');
    const categorySelect = document.getElementById('filter-category');
    const sizeInput = document.getElementById('filter-size');
    const rows = Array.from(document.querySelectorAll('.data-table tbody tr'));
    const noResults = document.getElementById('filter-no-results');

    function normalize(value) {
        return value.trim().toLowerCase();
    }

    function filterInventory() {
        const referenceText = normalize(refInput?.value || '');
        const productText = normalize(nameInput?.value || '');
        const categoryText = normalize(categorySelect?.value || 'all');
        const sizeText = normalize(sizeInput?.value || '');
        let visibleCount = 0;

        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            const rowName = normalize(cells[1]?.textContent || '');
            const rowReference = normalize(cells[2]?.textContent || '');
            const rowCategory = normalize(cells[3]?.textContent || '');
            const rowSize = normalize(cells[5]?.textContent || '');

            const matchesReference = !referenceText || rowReference.includes(referenceText);
            const matchesName = !productText || rowName.includes(productText);
            const matchesCategory = categoryText === 'all' || rowCategory === categoryText;
            const matchesSize = !sizeText || rowSize.includes(sizeText);

            const isVisible = matchesReference && matchesName && matchesCategory && matchesSize;
            row.style.display = isVisible ? '' : 'none';
            if (isVisible) {
                visibleCount += 1;
            }
        });

        if (noResults) {
            noResults.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    [refInput, nameInput, categorySelect, sizeInput].forEach(control => {
        if (!control) return;
        control.addEventListener('input', filterInventory);
        control.addEventListener('change', filterInventory);
    });

    const adminSizeInput = document.getElementById('size-input');
    const sizeQuantityList = document.getElementById('size-quantity-list');
    const sizeSelectedMessage = document.getElementById('size-selected-message');
    let currentSelectedSize = null;

    function parseSizeEntries(raw) {
        return (raw || '').split(',').map(item => item.trim()).filter(Boolean).map(item => {
            const parts = item.split(':').map(part => part.trim());
            const label = parts[0] || '';
            const quantity = parts[1] !== undefined && parts[1] !== '' && !isNaN(parts[1]) ? Number(parts[1]) : null;
            return { label, quantity };
        }).filter(entry => entry.label);
    }

    function buildSizeString(entries) {
        return entries.map(entry => {
            return entry.quantity !== null ? `${entry.label}:${entry.quantity}` : entry.label;
        }).join(',');
    }

    function renderSizeInventory() {
        if (!sizeQuantityList || !adminSizeInput) return;
        const entries = parseSizeEntries(adminSizeInput.value);
        sizeQuantityList.innerHTML = '';
        if (entries.length === 0) {
            sizeQuantityList.innerHTML = '<p class="size-empty">No hay tallas definidas todavía.</p>';
            currentSelectedSize = null;
            updateSelectedMessage();
            return;
        }

        entries.forEach(entry => {
            const row = document.createElement('div');
            row.className = 'size-row';

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'size-option';
            button.textContent = entry.label;
            button.dataset.size = entry.label;
            button.dataset.quantity = entry.quantity !== null ? String(entry.quantity) : '';
            if (currentSelectedSize === null) {
                currentSelectedSize = entry.label;
            }
            if (currentSelectedSize === entry.label) {
                button.classList.add('active');
            }
            button.addEventListener('click', () => {
                currentSelectedSize = entry.label;
                renderSizeInventory();
            });

            const qtyInput = document.createElement('input');
            qtyInput.type = 'number';
            qtyInput.min = '0';
            qtyInput.step = '1';
            qtyInput.className = 'size-quantity-input';
            qtyInput.value = entry.quantity !== null ? entry.quantity : '';
            qtyInput.placeholder = 'Cantidad';
            qtyInput.dataset.label = entry.label;
            qtyInput.addEventListener('input', () => {
                const updatedEntries = parseSizeEntries(adminSizeInput.value);
                const target = updatedEntries.find(item => item.label === qtyInput.dataset.label);
                if (target) {
                    target.quantity = qtyInput.value !== '' && !isNaN(qtyInput.value) ? Number(qtyInput.value) : null;
                    adminSizeInput.value = buildSizeString(updatedEntries);
                    if (currentSelectedSize === target.label) {
                        updateSelectedMessage();
                    }
                }
            });

            row.appendChild(button);
            row.appendChild(qtyInput);
            sizeQuantityList.appendChild(row);
        });
        updateSelectedMessage();
    }

    function updateSelectedMessage() {
        if (!sizeSelectedMessage || !adminSizeInput) return;
        const entries = parseSizeEntries(adminSizeInput.value);
        const selected = entries.find(entry => entry.label === currentSelectedSize) || entries[0];
        if (!selected) {
            sizeSelectedMessage.textContent = 'Selecciona una talla para ver disponibilidad.';
            return;
        }
        currentSelectedSize = selected.label;
        const quantity = selected.quantity;
        sizeSelectedMessage.textContent = quantity !== null
            ? `Disponible: ${quantity} unidades para la talla ${selected.label}.`
            : `Cantidad por talla no definida para ${selected.label}. Usa el campo de cantidad o deja stock general.`;
    }

    if (adminSizeInput) {
        adminSizeInput.addEventListener('input', () => {
            currentSelectedSize = null;
            renderSizeInventory();
        });
        renderSizeInventory();
    }
});
