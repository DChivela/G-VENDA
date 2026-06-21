(() => {
    const sidebar = document.querySelector('#sidebar');
    document.querySelectorAll('[data-menu-toggle]').forEach((button) => {
        button.addEventListener('click', () => document.body.classList.toggle('menu-open'));
    });

    document.querySelectorAll('[data-alert] button').forEach((button) => {
        button.addEventListener('click', () => button.closest('[data-alert]').remove());
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm || 'Tem a certeza?')) event.preventDefault();
        });
    });

    const passwordToggle = document.querySelector('[data-password-toggle]');
    if (passwordToggle) {
        passwordToggle.addEventListener('click', () => {
            const field = document.querySelector('#password');
            field.type = field.type === 'password' ? 'text' : 'password';
            passwordToggle.textContent = field.type === 'password' ? 'Ver' : 'Ocultar';
        });
    }

    const builder = document.querySelector('[data-sale-builder]');
    if (!builder) return;

    const itemsContainer = builder.querySelector('[data-sale-items]');
    const template = builder.querySelector('[data-item-template]');
    const formatMoney = (value) => `${new Intl.NumberFormat('pt-PT', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(value)} Kz`;
    const number = (value) => Number.parseFloat(value) || 0;

    const calculate = () => {
        let subtotal = 0;
        let discountTotal = 0;
        let taxTotal = 0;
        let total = 0;

        itemsContainer.querySelectorAll('[data-sale-item]').forEach((row, index) => {
            row.querySelector('.item-number').textContent = String(index + 1);
            const select = row.querySelector('select[name="product_id[]"]');
            const option = select.options[select.selectedIndex];
            const price = number(option?.dataset.price);
            const taxRate = number(option?.dataset.tax);
            const stock = number(option?.dataset.stock);
            const quantity = Math.max(0, number(row.querySelector('input[name="quantity[]"]').value));
            const discountRate = Math.min(100, Math.max(0, number(row.querySelector('input[name="discount_percent[]"]').value)));
            const lineSubtotal = price * quantity;
            const lineDiscount = lineSubtotal * discountRate / 100;
            const taxable = lineSubtotal - lineDiscount;
            const lineTax = taxable * taxRate / 100;
            const lineTotal = taxable + lineTax;

            subtotal += lineSubtotal;
            discountTotal += lineDiscount;
            taxTotal += lineTax;
            total += lineTotal;

            row.querySelector('[data-line-total]').textContent = formatMoney(lineTotal);
            row.querySelector('[data-line-meta]').textContent = `${taxRate.toLocaleString('pt-PT')}% IVA incluído`;
            const stockLabel = row.querySelector('[data-stock-label]');
            if (select.value) {
                stockLabel.textContent = `Disponível: ${stock.toLocaleString('pt-PT')} un.`;
                stockLabel.classList.toggle('stock-warning', quantity > stock);
            } else {
                stockLabel.textContent = 'Selecione para ver o stock';
                stockLabel.classList.remove('stock-warning');
            }
        });

        builder.querySelector('[data-subtotal]').textContent = formatMoney(subtotal);
        builder.querySelector('[data-discount]').textContent = `− ${formatMoney(discountTotal)}`;
        builder.querySelector('[data-tax]').textContent = formatMoney(taxTotal);
        builder.querySelector('[data-grand-total]').textContent = formatMoney(total);
    };

    const bindRow = (row) => {
        row.querySelectorAll('select, input').forEach((field) => {
            field.addEventListener('input', calculate);
            field.addEventListener('change', calculate);
        });
        row.querySelector('[data-remove-item]').addEventListener('click', () => {
            const rows = itemsContainer.querySelectorAll('[data-sale-item]');
            if (rows.length === 1) {
                row.querySelector('select').value = '';
                row.querySelector('input[name="quantity[]"]').value = '1';
                row.querySelector('input[name="discount_percent[]"]').value = '0';
            } else {
                row.remove();
            }
            calculate();
        });
    };

    itemsContainer.querySelectorAll('[data-sale-item]').forEach(bindRow);
    builder.querySelector('[data-add-item]').addEventListener('click', () => {
        const fragment = template.content.cloneNode(true);
        const row = fragment.querySelector('[data-sale-item]');
        bindRow(row);
        itemsContainer.appendChild(fragment);
        calculate();
        row.querySelector('select').focus();
    });

    calculate();
})();

