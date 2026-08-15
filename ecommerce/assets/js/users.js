document.addEventListener('DOMContentLoaded', () => {
    // User search functionality
    const userSearch = document.getElementById('userSearch');
    const userCards = document.querySelectorAll('.user-card');

    if (userSearch) {
        userSearch.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();

            userCards.forEach(card => {
                const name = card.querySelector('h2').textContent.toLowerCase();
                const email = card.querySelector('span.truncate').textContent.toLowerCase();

                if (name.includes(searchTerm) || email.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });

            // TODO: database logic here if implementing server-side search for all users
        });
    }
});

// Global function for inline handlers
window.deleteUser = function(btn) {
    if(confirm('Are you sure you want to ban this user? They will no longer be able to log in.')) {
        const card = btn.closest('.user-card');

        // Visual feedback
        btn.innerHTML = 'Processing...';
        btn.disabled = true;

        // TODO: database logic here to ban/delete user via AJAX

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