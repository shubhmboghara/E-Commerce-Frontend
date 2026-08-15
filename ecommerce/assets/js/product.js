document.addEventListener('DOMContentLoaded', () => {
    // Quantity Selector
    const decreaseQty = document.getElementById('decreaseQty');
    const increaseQty = document.getElementById('increaseQty');
    const qtyInput = document.getElementById('qtyInput');

    if (decreaseQty && increaseQty && qtyInput) {
        decreaseQty.addEventListener('click', () => {
            let currentValue = parseInt(qtyInput.value);
            if (currentValue > 1) {
                qtyInput.value = currentValue - 1;
            }
        });

        increaseQty.addEventListener('click', () => {
            let currentValue = parseInt(qtyInput.value);
            let max = parseInt(qtyInput.getAttribute('max'));
            if (currentValue < max) {
                qtyInput.value = currentValue + 1;
            }
        });
    }

    // Add to Cart
    const addToCartBtn = document.getElementById('addToCartBtn');
    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', () => {
            const qty = qtyInput ? qtyInput.value : 1;
            // TODO: database logic here to add product to cart via AJAX/form submit
            console.log(`Adding ${qty} item(s) to cart`);

            // Visual feedback
            const originalText = addToCartBtn.innerHTML;
            addToCartBtn.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Adding...';
            addToCartBtn.disabled = true;

            setTimeout(() => {
                addToCartBtn.innerHTML = '<svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Added!';
                addToCartBtn.classList.remove('text-indigo-600', 'border-indigo-600');
                addToCartBtn.classList.add('text-green-600', 'border-green-600');

                setTimeout(() => {
                    addToCartBtn.innerHTML = originalText;
                    addToCartBtn.disabled = false;
                    addToCartBtn.classList.remove('text-green-600', 'border-green-600');
                    addToCartBtn.classList.add('text-indigo-600', 'border-indigo-600');
                }, 2000);
            }, 800);
        });
    }

    // Buy Now
    const buyNowBtn = document.getElementById('buyNowBtn');
    if (buyNowBtn) {
        buyNowBtn.addEventListener('click', () => {
            // In a real app, this might get ID from URL or data attribute
            window.location.href = 'checkout.php?buy_now=1';
        });
    }
});

// Global function for image thumbnail clicking
window.changeImage = function(src, btn) {
    // Update main image
    document.getElementById('mainImage').src = src;

    // Update active state of thumbnails
    const thumbnails = document.querySelectorAll('.thumbnail-btn');
    thumbnails.forEach(t => {
        t.classList.remove('border-indigo-600');
        t.classList.add('border-transparent');
    });

    btn.classList.remove('border-transparent');
    btn.classList.add('border-indigo-600');
};