(() => {
    const cartKey = 'lunara-shopping-list-v1';
    const toast = document.querySelector('[data-store-toast]');
    let toastTimer;

    function showNotice(message, isError = false) {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.toggle('is-error', isError);
        toast.hidden = false;
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => {
            toast.hidden = true;
        }, 3600);
    }

    function readCart() {
        try {
            const stored = JSON.parse(window.localStorage.getItem(cartKey) || '[]');
            if (!Array.isArray(stored)) throw new Error('Invalid shopping list format');

            return stored.filter((item) =>
                item
                && Number.isInteger(Number(item.variantId))
                && Number.isInteger(Number(item.quantity))
                && Number(item.quantity) > 0
                && Number.isFinite(Number(item.price))
                && Number.isInteger(Number(item.stock))
            );
        } catch (error) {
            showNotice('Daftar pilihan tidak dapat dibaca. Coba muat ulang halaman.', true);
            return [];
        }
    }

    let cart = readCart();

    function saveCart(nextCart) {
        try {
            window.localStorage.setItem(cartKey, JSON.stringify(nextCart));
            cart = nextCart;
            renderCart();
            return true;
        } catch (error) {
            showNotice('Peramban tidak dapat menyimpan pilihan ini. Periksa pengaturan penyimpanan.', true);
            return false;
        }
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, (character) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        })[character]);
    }

    function formatCurrency(amount) {
        return `Rp ${new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(amount)}`;
    }

    function renderCart() {
        const count = cart.reduce((total, item) => total + Number(item.quantity), 0);
        document.querySelectorAll('[data-cart-count]').forEach((badge) => {
            badge.textContent = count > 99 ? '99+' : String(count);
        });

        const lines = document.querySelector('[data-cart-lines]');
        if (!lines) return;

        const emptyState = document.querySelector('[data-cart-empty]');
        const clearButton = document.querySelector('[data-cart-clear]');
        const totalElement = document.querySelector('[data-cart-total]');
        const copyButton = document.querySelector('[data-cart-copy]');
        const total = cart.reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0);

        lines.innerHTML = cart.map((item) => `
            <article class="store-cart-line">
                <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" onerror="this.onerror=null;this.src='/images/product-placeholder.svg'">
                <div class="store-cart-item-copy">
                    <small>${escapeHtml(item.category || 'Koleksi LUNARA')}</small>
                    <strong>${escapeHtml(item.name)}</strong>
                    <span>${escapeHtml(item.size)} · ${escapeHtml(item.color)}</span>
                    <b>${formatCurrency(Number(item.price))}</b>
                </div>
                <div class="store-cart-line-actions">
                    <div class="cart-qty-control" aria-label="Jumlah ${escapeHtml(item.name)}">
                        <button type="button" data-cart-action="decrease" data-variant-id="${escapeHtml(item.variantId)}" aria-label="Kurangi jumlah">−</button>
                        <span>${Number(item.quantity)}</span>
                        <button type="button" data-cart-action="increase" data-variant-id="${escapeHtml(item.variantId)}" aria-label="Tambah jumlah" ${Number(item.quantity) >= Number(item.stock) ? 'disabled' : ''}>+</button>
                    </div>
                    <button class="cart-remove-button" type="button" data-cart-action="remove" data-variant-id="${escapeHtml(item.variantId)}" aria-label="Hapus ${escapeHtml(item.name)}">×</button>
                </div>
            </article>
        `).join('');

        if (emptyState) emptyState.hidden = cart.length > 0;
        if (clearButton) clearButton.hidden = cart.length === 0;
        if (totalElement) totalElement.textContent = formatCurrency(total);
        if (copyButton) copyButton.disabled = cart.length === 0;
    }

    function addSelectedProduct(button) {
        const selector = document.querySelector('#detailVariant');
        const option = selector?.selectedOptions[0];
        if (!option || !option.value) {
            showNotice('Pilih ukuran dan warna terlebih dahulu.', true);
            selector?.focus();
            return;
        }

        const stock = Number(option.dataset.stock);
        const variantId = String(option.value);
        const product = {
            variantId,
            productId: Number(button.dataset.productId),
            name: button.dataset.productName,
            price: Number(button.dataset.productPrice),
            image: button.dataset.productImage,
            size: option.dataset.size,
            color: option.dataset.color,
            stock,
            quantity: 1,
        };
        const existing = cart.find((item) => String(item.variantId) === variantId);

        if (existing && Number(existing.quantity) >= stock) {
            showNotice('Jumlah pilihan sudah mencapai stok yang ditampilkan.', true);
            return;
        }

        const nextCart = existing
            ? cart.map((item) => String(item.variantId) === variantId ? { ...item, quantity: Number(item.quantity) + 1 } : item)
            : [...cart, product];

        if (saveCart(nextCart)) showNotice('Produk ditambahkan ke daftar pilihan Anda.');
    }

    document.querySelector('[data-add-product]')?.addEventListener('click', (event) => {
        addSelectedProduct(event.currentTarget);
    });

    document.querySelector('[data-cart-lines]')?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-cart-action]');
        if (!button) return;

        const variantId = button.dataset.variantId;
        const item = cart.find((entry) => String(entry.variantId) === variantId);
        if (!item) return;

        if (button.dataset.cartAction === 'remove') {
            saveCart(cart.filter((entry) => String(entry.variantId) !== variantId));
        } else if (button.dataset.cartAction === 'decrease') {
            const nextCart = Number(item.quantity) <= 1
                ? cart.filter((entry) => String(entry.variantId) !== variantId)
                : cart.map((entry) => String(entry.variantId) === variantId ? { ...entry, quantity: Number(entry.quantity) - 1 } : entry);
            saveCart(nextCart);
        } else if (button.dataset.cartAction === 'increase') {
            if (Number(item.quantity) >= Number(item.stock)) {
                showNotice('Jumlah pilihan sudah mencapai stok yang ditampilkan.', true);
                return;
            }
            saveCart(cart.map((entry) => String(entry.variantId) === variantId ? { ...entry, quantity: Number(entry.quantity) + 1 } : entry));
        }
    });

    document.querySelector('[data-cart-clear]')?.addEventListener('click', () => {
        if (saveCart([])) showNotice('Daftar pilihan sudah dikosongkan.');
    });

    document.querySelector('[data-cart-copy]')?.addEventListener('click', async () => {
        const summary = [
            'Daftar pilihan LUNARA (belum menjadi pesanan):',
            ...cart.map((item) => `- ${item.name} (${item.size}, ${item.color}) x${item.quantity} — ${formatCurrency(Number(item.price) * Number(item.quantity))}`),
            `Perkiraan total: ${formatCurrency(cart.reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0))}`,
            'Stok dan transaksi akan dikonfirmasi di kasir butik.',
        ].join('\n');

        try {
            await navigator.clipboard.writeText(summary);
            showNotice('Daftar pilihan berhasil disalin. Tunjukkan kepada staf LUNARA.');
        } catch (error) {
            showNotice('Tidak dapat menyalin daftar pilihan. Coba gunakan browser yang mengizinkan clipboard.', true);
        }
    });

    renderCart();
})();
