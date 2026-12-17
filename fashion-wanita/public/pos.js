(() => {
    const form = document.querySelector('[data-pos-form]');
    if (!form) return;

    const cart = new Map();
    const products = [...form.querySelectorAll('[data-pos-product]')];
    const cartList = form.querySelector('[data-cart-items]');
    const cartInputs = form.querySelector('[data-cart-inputs]');
    const discountInput = form.querySelector('[data-pos-discount]');
    const paymentSelect = form.querySelector('[data-payment-method]');
    const cashField = form.querySelector('[data-cash-field]');
    const cashInput = form.querySelector('[data-cash-received]');
    const submitButton = form.querySelector('[data-pos-submit]');
    const currency = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
    const money = (value) => currency.format(value);

    const renderProducts = () => {
        const search = (form.querySelector('[data-pos-search]').value || '').trim().toLowerCase();
        const activeCategory = form.querySelector('[data-pos-category].is-active')?.dataset.posCategory || '';
        let visible = 0;

        products.forEach((card) => {
            const matchesSearch = card.dataset.search.includes(search);
            const matchesCategory = !activeCategory || card.dataset.categoryId === activeCategory;
            card.hidden = !matchesSearch || !matchesCategory;
            if (!card.hidden) visible += 1;
        });

        form.querySelector('[data-pos-no-products]').hidden = visible > 0;
    };

    const renderCart = () => {
        cartList.replaceChildren();
        cartInputs.replaceChildren();

        let subtotal = 0;
        let totalQuantity = 0;
        let index = 0;

        if (cart.size === 0) {
            const empty = document.createElement('div');
            empty.className = 'pos-cart-empty';
            empty.innerHTML = '<span class="empty-bag"><svg aria-hidden="true"><use href="#icon-bag"/></svg></span><strong>Keranjang masih kosong</strong><small>Pilih variasi dari katalog untuk memulai.</small>';
            cartList.appendChild(empty);
        }

        cart.forEach((item, id) => {
            const row = document.createElement('div');
            row.className = 'pos-cart-line';
            const details = document.createElement('div');
            const title = document.createElement('strong');
            title.textContent = item.product;
            const variant = document.createElement('small');
            variant.textContent = `${item.size} / ${item.color} · ${money(item.price)} per item`;
            details.append(title, variant);

            const lineTotal = document.createElement('strong');
            lineTotal.className = 'pos-cart-line-total';
            lineTotal.textContent = money(item.price * item.quantity);

            const controls = document.createElement('div');
            controls.className = 'pos-cart-line-controls';
            const decrease = document.createElement('button');
            decrease.type = 'button';
            decrease.textContent = '−';
            decrease.setAttribute('aria-label', `Kurangi ${item.product}`);
            decrease.addEventListener('click', () => {
                if (item.quantity <= 1) cart.delete(id);
                else item.quantity -= 1;
                renderCart();
            });
            const quantity = document.createElement('span');
            quantity.textContent = String(item.quantity);
            const increase = document.createElement('button');
            increase.type = 'button';
            increase.textContent = '+';
            increase.setAttribute('aria-label', `Tambah ${item.product}`);
            increase.disabled = item.quantity >= item.stock;
            increase.addEventListener('click', () => {
                if (item.quantity < item.stock) item.quantity += 1;
                renderCart();
            });
            controls.append(decrease, quantity, increase);

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'pos-cart-remove';
            remove.textContent = 'Hapus';
            remove.addEventListener('click', () => {
                cart.delete(id);
                renderCart();
            });
            row.append(details, lineTotal, controls, remove);
            cartList.appendChild(row);

            const variantInput = document.createElement('input');
            variantInput.type = 'hidden';
            variantInput.name = `items[${index}][variant_id]`;
            variantInput.value = String(item.id);
            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = `items[${index}][quantity]`;
            quantityInput.value = String(item.quantity);
            cartInputs.append(variantInput, quantityInput);
            index += 1;

            subtotal += item.price * item.quantity;
            totalQuantity += item.quantity;
        });

        const discount = Math.min(subtotal, Math.max(0, Number(discountInput.value) || 0));
        discountInput.max = subtotal.toFixed(2);
        if (Number(discountInput.value) > subtotal) discountInput.value = String(subtotal);
        const taxable = Math.max(0, subtotal - discount);
        const tax = taxable * (Number(form.dataset.taxRate) || 0) / 100;
        const total = taxable + tax;
        const received = Number(cashInput.value) || 0;
        const isCash = paymentSelect.value === 'cash';

        form.querySelector('[data-cart-count]').textContent = String(totalQuantity);
        form.querySelector('[data-pos-subtotal]').textContent = money(subtotal);
        form.querySelector('[data-pos-discount-total]').textContent = `− ${money(discount)}`;
        form.querySelector('[data-pos-tax]').textContent = money(tax);
        form.querySelector('[data-pos-total]').textContent = money(total);
        form.querySelector('[data-pos-change]').textContent = money(isCash ? Math.max(0, received - total) : 0);
        cashField.hidden = !isCash;
        cashInput.required = isCash;
        submitButton.disabled = cart.size === 0 || (isCash && received < total);
    };

    form.querySelector('[data-pos-search]').addEventListener('input', renderProducts);
    form.querySelectorAll('[data-pos-category]').forEach((button) => {
        button.addEventListener('click', () => {
            form.querySelectorAll('[data-pos-category]').forEach((item) => item.classList.remove('is-active'));
            button.classList.add('is-active');
            renderProducts();
        });
    });

    products.forEach((card) => {
        card.querySelector('[data-pos-add]').addEventListener('click', () => {
            const select = card.querySelector('[data-pos-variant]');
            const option = select.selectedOptions[0];
            if (!option || !option.value) {
                select.focus();
                return;
            }

            const id = option.value;
            const stock = Number(option.dataset.stock) || 0;
            const existing = cart.get(id);
            if (existing) {
                if (existing.quantity < stock) existing.quantity += 1;
            } else if (stock > 0) {
                cart.set(id, {
                    id,
                    product: option.dataset.product,
                    sku: option.dataset.sku,
                    size: option.dataset.size,
                    color: option.dataset.color,
                    price: Number(option.dataset.price) || 0,
                    stock,
                    quantity: 1,
                });
            }
            renderCart();
        });
    });

    discountInput.addEventListener('input', renderCart);
    cashInput.addEventListener('input', renderCart);
    paymentSelect.addEventListener('change', renderCart);
    form.addEventListener('submit', (event) => {
        if (cart.size === 0 || submitButton.disabled) {
            event.preventDefault();
            return;
        }
        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan transaksi...';
    });

    renderProducts();
    renderCart();
})();
