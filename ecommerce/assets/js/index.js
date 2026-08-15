document.addEventListener('DOMContentLoaded', () => {
    // Search functionality
    const searchBtn = document.getElementById('searchBtn');
    const searchInput = document.getElementById('searchInput');

    if (searchBtn && searchInput) {
        searchBtn.addEventListener('click', () => {
            const query = searchInput.value.trim();
            if (query) {
                // In a real app, this would trigger a backend search or URL change
                console.log(`Searching for: ${query}`);
                document.getElementById('sectionTitle').innerHTML = `Search results for "${query}" <span class="text-sm font-normal text-gray-500 ml-2">(12)</span>`;
            }
        });

        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                searchBtn.click();
            }
        });
    }

    // Category selection
    const categoryBtns = document.querySelectorAll('.category-btn');
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            // Remove active classes from all
            categoryBtns.forEach(b => {
                b.classList.remove('bg-indigo-600', 'text-white', 'border-indigo-600');
                b.classList.add('bg-white', 'text-gray-700', 'border-gray-300');
            });

            // Add active class to clicked
            const target = e.target;
            target.classList.remove('bg-white', 'text-gray-700', 'border-gray-300');
            target.classList.add('bg-indigo-600', 'text-white', 'border-indigo-600');

            // Update title
            document.getElementById('sectionTitle').innerHTML = `${target.textContent.trim()} <span class="text-sm font-normal text-gray-500 ml-2">(12)</span>`;
        });
    });
});

// Global functions for inline handlers
window.toggleWishlist = function(btn) {
    const svg = btn.querySelector('svg');
    const isFilled = svg.getAttribute('fill') === 'currentColor';

    if (isFilled) {
        svg.setAttribute('fill', 'none');
        btn.classList.remove('text-red-500');
        btn.classList.add('text-gray-400');
        // TODO: database logic here to remove from wishlist
        console.log('Removed from wishlist');
    } else {
        svg.setAttribute('fill', 'currentColor');
        btn.classList.remove('text-gray-400');
        btn.classList.add('text-red-500');
        // TODO: database logic here to add to wishlist
        console.log('Added to wishlist');
    }
};

window.addToCart = function(productId) {
    // TODO: database logic here to add product to cart
    console.log(`Added product ${productId} to cart`);
    alert('Product added to cart!');
};