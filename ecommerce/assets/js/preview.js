document.addEventListener('DOMContentLoaded', () => {
    // Admin Search logic
    const adminSearch = document.getElementById('adminSearch');
    const previewCards = document.querySelectorAll('.preview-card');

    if (adminSearch) {
        adminSearch.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();

            previewCards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const category = card.querySelector('.text-gray-800').textContent.toLowerCase();

                if (title.includes(searchTerm) || category.includes(searchTerm)) {
                    card.style.display = 'flex'; // It's a flex container
                } else {
                    card.style.display = 'none';
                }
            });

            // TODO: database logic here if implementing server-side search
        });
    }
});

// Global function for inline handlers
window.deleteProduct = function(productId) {
    if(confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
        // Find the button that called this
        const event = window.event;
        const btn = event.currentTarget || event.srcElement;
        const card = btn.closest('.preview-card');

        // Visual feedback
        btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';

        // TODO: database logic here to delete product via AJAX
        console.log(`Deleting product ${productId}`);

        setTimeout(() => {
            // Animate removal
            card.style.transform = 'scale(0.95)';
            card.style.opacity = '0';
            card.style.transition = 'all 0.3s ease';

            setTimeout(() => {
                card.remove();
            }, 300);
        }, 800);
    }
};