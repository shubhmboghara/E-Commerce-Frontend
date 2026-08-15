document.addEventListener('DOMContentLoaded', () => {

    // Function to calculate and update totals
    const updateTotals = () => {
        let subtotal = 0;
        let itemCount = 0;

        document.querySelectorAll('.cart-item').forEach(item => {
            const price = parseFloat(item.dataset.price);
            const qty = parseInt(item.querySelector('.qty-input').value);

            const itemTotal = price * qty;
            item.querySelector('.item-total').textContent = `$${itemTotal.toFixed(2)}`;

            subtotal += itemTotal;
            itemCount += qty;
        });

        // Update summary
        const shipping = subtotal > 150 ? 0 : (subtotal > 0 ? 15 : 0);
        const tax = subtotal * 0.08; // 8% tax
        const total = subtotal + shipping + tax;

        // Update DOM elements if they exist
        const subtotalEl = document.getElementById('subtotalValue');
        if (subtotalEl) subtotalEl.textContent = `$${subtotal.toFixed(2)}`;

        const shippingEl = document.getElementById('shippingValue');
        if (shippingEl) shippingEl.textContent = shipping === 0 ? (subtotal > 0 ? 'Free' : '$0.00') : `$${shipping.toFixed(2)}`;

        const taxEl = document.getElementById('taxValue');
        if (taxEl) taxEl.textContent = `$${tax.toFixed(2)}`;

        const totalEl = document.getElementById('totalValue');
        if (totalEl) totalEl.textContent = `$${total.toFixed(2)}`;

        // Handle empty cart state
        if (itemCount === 0) {
            const cartItemsContainer = document.getElementById('cartItems');
            const emptyCartMsg = document.getElementById('emptyCart');
            const checkoutBtn = document.getElementById('checkoutBtn');

            if (cartItemsContainer) cartItemsContainer.style.display = 'none';
            if (emptyCartMsg) emptyCartMsg.classList.remove('hidden');
            if (checkoutBtn) checkoutBtn.disabled = true;
            if (checkoutBtn) checkoutBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
    };

    // Quantity buttons
    document.querySelectorAll('.cart-item').forEach(item => {
        const decreaseBtn = item.querySelector('.decrease');
        const increaseBtn = item.querySelector('.increase');
        const qtyInput = item.querySelector('.qty-input');
        const removeBtn = item.querySelector('.remove-btn');
        const itemId = item.dataset.id;

        if (decreaseBtn && increaseBtn && qtyInput) {
            decreaseBtn.addEventListener('click', () => {
                let current = parseInt(qtyInput.value);
                if (current > 1) {
                    qtyInput.value = current - 1;
                    // TODO: database logic here to update cart quantity via AJAX
                    updateTotals();
                }
            });

            increaseBtn.addEventListener('click', () => {
                let current = parseInt(qtyInput.value);
                let max = parseInt(qtyInput.getAttribute('max')) || 10;
                if (current < max) {
                    qtyInput.value = current + 1;
                    // TODO: database logic here to update cart quantity via AJAX
                    updateTotals();
                }
            });
        }

        if (removeBtn) {
            removeBtn.addEventListener('click', () => {
                // TODO: database logic here to remove item from cart via AJAX
                item.style.opacity = '0';
                item.style.transform = 'scale(0.95)';
                item.style.transition = 'all 0.3s ease';

                setTimeout(() => {
                    item.remove();
                    updateTotals();
                }, 300);
            });
        }
    });

    // Checkout Button
    const checkoutBtn = document.getElementById('checkoutBtn');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', () => {
            const address = document.getElementById('address')?.value;
            const phone = document.getElementById('phone')?.value;
            const payment = document.getElementById('payment')?.value;

            if (!address || !phone || !payment) {
                alert('Please fill shipping address, contact number, and payment method.');
                return;
            }

            // TODO: database logic here to submit order via AJAX

            // Visual feedback
            const originalText = checkoutBtn.innerHTML;
            checkoutBtn.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...';
            checkoutBtn.disabled = true;

            setTimeout(() => {
                checkoutBtn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Order Placed!';
                checkoutBtn.classList.replace('bg-indigo-600', 'bg-green-600');
                checkoutBtn.classList.replace('hover:bg-indigo-700', 'hover:bg-green-700');

                // Redirect to orders or success page
                setTimeout(() => {
                    window.location.href = 'index.php'; // In real app, maybe redirect to order confirmation
                }, 1500);
            }, 1500);
        });
    }

    // Initialize totals on load
    updateTotals();
});