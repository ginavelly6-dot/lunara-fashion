(() => {
    const form = document.querySelector('[data-po-form]');
    if (!form) return;

    const list = form.querySelector('[data-po-items]');
    const template = document.querySelector('[data-po-item-template]');
    const total = form.querySelector('[data-po-total]');
    const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

    const refresh = () => {
        const rows = [...list.querySelectorAll('[data-po-item]')];
        let sum = 0;
        rows.forEach((row) => {
            const quantity = Number(row.querySelector('[data-quantity]').value) || 0;
            const cost = Number(row.querySelector('[data-unit-cost]').value) || 0;
            sum += quantity * cost;
            row.querySelector('[data-remove-po-item]').disabled = rows.length === 1;
        });
        total.textContent = formatter.format(sum);
    };

    form.addEventListener('click', (event) => {
        if (event.target.closest('[data-add-po-item]')) {
            const row = template.content.firstElementChild.cloneNode(true);
            const index = list.querySelectorAll('[data-po-item]').length;
            row.querySelectorAll('[data-name]').forEach((input) => {
                input.name = `items[${index}][${input.dataset.name}]`;
            });
            list.appendChild(row);
            refresh();
            return;
        }

        const remove = event.target.closest('[data-remove-po-item]');
        if (remove && list.querySelectorAll('[data-po-item]').length > 1) {
            remove.closest('[data-po-item]').remove();
            refresh();
        }
    });

    form.addEventListener('input', refresh);
    form.addEventListener('change', (event) => {
        const select = event.target.closest('[data-variant-select]');
        if (select) {
            const option = select.selectedOptions[0];
            const cost = select.closest('[data-po-item]').querySelector('[data-unit-cost]');
            if (option && option.dataset.cost) cost.value = option.dataset.cost;
        }
        refresh();
    });

    refresh();
})();
