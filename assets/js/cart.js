// Prevent cart.js from running more than once
if (!window.__cartJSInitialized) {
    window.__cartJSInitialized = true;

    /* LOGOUT CONFIRMATION */
    window.confirmLogout = function () {
        return confirm("Are you sure you want to logout?");
    };

    document.addEventListener('DOMContentLoaded', function () {

        /* ADD TO CART */
        document.body.addEventListener('click', function (e) {
            const btn = e.target.closest('.add-to-cart');
            if (!btn) return;

            e.preventDefault();
            e.stopPropagation();

            if (btn.dataset.loading === "true") return;
            btn.dataset.loading = "true";

            if (!confirm("Add this item to cart?")) {
                btn.dataset.loading = "false";
                return;
            }

            fetch('add_to_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'menu_id=' + encodeURIComponent(btn.dataset.id)
            })
                .then(res => res.json())
                .then(data => alert(data.message))
                .catch(() => alert('Something went wrong.'))
                .finally(() => btn.dataset.loading = "false");
        });

        /* QUANTITY BUTTONS */
        document.querySelectorAll('.qty-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const menuId = this.dataset.id;
                const action = this.dataset.action;
                const qtyEl = document.getElementById('qty-' + menuId);
                const subtotalEl = document.getElementById('subtotal-' + menuId);
                const price = parseFloat(subtotalEl.dataset.price);

                fetch('update_cart.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'menu_id=' + menuId + '&action=' + action
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            qtyEl.textContent = data.quantity;
                            subtotalEl.textContent = (data.quantity * price).toFixed(2);
                            recalcTotal();
                        }
                    });
            });
        });

        /* CHECKBOX */
        document.getElementById('select-all')?.addEventListener('change', function () {
            document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = this.checked);
            recalcTotal();
        });

        document.body.addEventListener('change', function (e) {
            if (e.target.classList.contains('item-checkbox')) {
                recalcTotal();
            }
        });

        /* PREVENT SUBMIT IF NO ITEM SELECTED */
        const cartForm = document.getElementById('cart-form');
        if (cartForm) {
            cartForm.addEventListener('submit', function (e) {
                const checkedItems = document.querySelectorAll('.item-checkbox:checked');
                if (checkedItems.length === 0) {
                    e.preventDefault();
                    alert('Please select at least one item to proceed.');
                }
            });
        }

        /* RECALCULATE TOTAL */
        function recalcTotal() {
            let total = 0;
            document.querySelectorAll('tbody tr').forEach(row => {
                const cb = row.querySelector('.item-checkbox');
                if (cb && cb.checked) {
                    total += parseFloat(row.querySelector('.subtotal').textContent);
                }
            });
            const totalEl = document.getElementById('cart-total');
            if (totalEl) totalEl.textContent = 'Total: Rs. ' + total.toFixed(2);
        }

        recalcTotal();

    });
}
