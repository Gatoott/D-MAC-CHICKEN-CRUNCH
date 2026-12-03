window.kasirPos = function (categories, products, storageBaseUrl) {
    const CART_KEY = 'dmac_kasir_cart';

    function loadCart() {
        try {
            const raw = localStorage.getItem(CART_KEY);
            if (!raw) return {};
            const parsed = JSON.parse(raw);
            return parsed && typeof parsed === 'object' ? parsed : {};
        } catch (e) {
            return {};
        }
    }

    return {
        categories: categories || [],
        products: products || [],
        storageBaseUrl: (storageBaseUrl || '').replace(/\/+$/, ''),
        selectedCategory: null,
        search: '',
        cart: loadCart(),
        errorMessage: '',
        isProcessing: false,

        saveCart() {
            try {
                if (Object.keys(this.cart).length === 0) {
                    localStorage.removeItem(CART_KEY);
                } else {
                    localStorage.setItem(CART_KEY, JSON.stringify(this.cart));
                }
            } catch (e) {
                // Ignore storage quota errors
            }
        },

        filterKategori(categoryId = null) {
            this.selectedCategory = categoryId;
        },

        get filteredProducts() {
            const q = this.search.trim().toLowerCase();
            return this.products.filter((p) => {
                const matchCat = this.selectedCategory === null || Number(p.category_id) === Number(this.selectedCategory);
                const matchSearch = !q || p.name.toLowerCase().includes(q);
                return matchCat && matchSearch;
            });
        },

        get cartItems() {
            return Object.values(this.cart);
        },

        get isCartEmpty() {
            return Object.keys(this.cart).length === 0;
        },

        get subtotal() {
            return this.cartItems.reduce((sum, item) => sum + (Number(item.price) * Number(item.qty)), 0);
        },

        get pajak() {
            return this.subtotal * 0.10;
        },

        get totalAkhir() {
            return this.subtotal + this.pajak;
        },

        formatRupiah(value) {
            return 'Rp ' + Math.round(Number(value || 0)).toLocaleString('id-ID');
        },

        photoUrl(photo) {
            if (!photo) return '';
            return `${this.storageBaseUrl}/${String(photo).replace(/^\/+/, '')}`;
        },

        addToCart(product) {
            this.errorMessage = '';
            const key = String(product.id);
            if (this.cart[key]) {
                this.cart[key] = {
                    ...this.cart[key],
                    qty: Number(this.cart[key].qty) + 1,
                };
            } else {
                this.cart[key] = {
                    id: product.id,
                    name: product.name,
                    qty: 1,
                    price: Number(product.price),
                };
            }
            this.saveCart();
        },

        increaseQty(id) {
            const key = String(id);
            if (!this.cart[key]) return;
            this.cart[key] = {
                ...this.cart[key],
                qty: Number(this.cart[key].qty) + 1,
            };
            this.saveCart();
        },

        decreaseQty(id) {
            const key = String(id);
            if (!this.cart[key]) return;
            if (Number(this.cart[key].qty) > 1) {
                this.cart[key] = {
                    ...this.cart[key],
                    qty: Number(this.cart[key].qty) - 1,
                };
            } else {
                delete this.cart[key];
                this.cart = { ...this.cart };
            }
            this.saveCart();
        },

        removeItem(id) {
            const key = String(id);
            if (!this.cart[key]) return;
            delete this.cart[key];
            this.cart = { ...this.cart };
            this.saveCart();
        },

        async checkoutMidtrans() {
            if (this.isProcessing) return;
            this.errorMessage = '';

            if (this.isCartEmpty) {
                this.errorMessage = 'Keranjang belanja masih kosong!';
                return;
            }

            this.isProcessing = true;
            try {
                const payload = {};
                for (const item of this.cartItems) {
                    payload[item.id] = { qty: Number(item.qty) };
                }

                const result = await this.$wire.checkoutMidtrans(payload);
                if (!result || !result.ok) {
                    this.errorMessage = (result && result.message) ? result.message : 'Gagal memproses transaksi.';
                    return;
                }

                this.cart = {};
                this.saveCart();

                if (window.snap) {
                    window.snap.pay(result.snap_token, {
                        onSuccess: function () {
                            window.location.href = result.receipt_url;
                        },
                        onPending: function () {
                            window.location.href = result.receipt_url;
                        },
                        onError: function () {
                            alert('Pembayaran Gagal / Dibatalkan!');
                        },
                        onClose: function () {
                            // User menutup popup tanpa menyelesaikan
                        },
                    });
                } else {
                    alert('SDK Midtrans Snap belum termuat. Pastikan MIDTRANS_CLIENT_KEY telah dikonfigurasi di file .env');
                }
            } catch (e) {
                this.errorMessage = 'Gagal menghubungi server: ' + (e && e.message ? e.message : 'Terjadi kesalahan.');
            } finally {
                this.isProcessing = false;
            }
        },
    };
};
