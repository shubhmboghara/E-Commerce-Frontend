document.addEventListener('DOMContentLoaded', () => {
    const quantityInput = document.getElementById('quantity');
    const unitPriceInput = document.getElementById('unitPrice');
    const discountInput = document.getElementById('discount');
    const totalPriceInput = document.getElementById('totalPrice');

    const form = document.getElementById('checkoutForm');
    const submitBtn = document.getElementById('submitBtn');
    const formMessage = document.getElementById('formMessage');
    const addressInput = document.getElementById('address');
    const phoneInput = document.getElementById('phone');
    const paymentSelect = document.getElementById('payment');

    // Calculate totals when quantity changes
    if (quantityInput && unitPriceInput && discountInput && totalPriceInput) {
        const unitPrice = parseFloat(unitPriceInput.dataset.price);
        const discountPercent = parseFloat(discountInput.dataset.discountPercent) / 100;

        quantityInput.addEventListener('input', () => {
            let qty = parseInt(quantityInput.value);
            if (isNaN(qty) || qty < 1) {
                qty = 1;
                quantityInput.value = 1;
            }

            const totalDiscount = unitPrice * qty * discountPercent;
            const totalPrice = Math.max((unitPrice * qty) - totalDiscount, 0);

            discountInput.value = `$${totalDiscount.toFixed(2)}`;
            totalPriceInput.value = `$${totalPrice.toFixed(2)}`;
        });
    }

    // Form validation state (enable/disable button)
    const checkFormValidity = () => {
        if (addressInput.value.trim() !== '' && phoneInput.value.trim() !== '' && paymentSelect.value !== '') {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    };

    if (addressInput) addressInput.addEventListener('input', checkFormValidity);
    if (phoneInput) phoneInput.addEventListener('input', checkFormValidity);
    if (paymentSelect) paymentSelect.addEventListener('change', checkFormValidity);

    // Initial check
    checkFormValidity();

    // Form submission
    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            // Basic HTML5 validation already handled by 'required' attributes, but double check
            if (!addressInput.value || !phoneInput.value || !paymentSelect.value) {
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<svg class="w-5 h-5 animate-spin mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Placing Order...';

            // TODO: database logic here to submit order via AJAX

            setTimeout(() => {
                formMessage.textContent = 'Order placed successfully. Redirecting...';
                formMessage.className = 'mt-4 text-sm text-center text-green-600 font-medium block';

                submitBtn.innerHTML = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Confirmed';
                submitBtn.classList.replace('bg-indigo-600', 'bg-green-600');
                submitBtn.classList.replace('hover:bg-indigo-700', 'hover:bg-green-700');

                setTimeout(() => {
                    window.location.href = 'index.php'; // Redirect home
                }, 1500);
            }, 1500);
        });
    }
});