document.addEventListener('DOMContentLoaded', () => {
    // User search functionality
    const searchInput = document.getElementById('userSearch');
    const userCards = document.querySelectorAll('.user-card');

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();

            userCards.forEach(card => {
                const email = card.querySelector('h3').textContent.toLowerCase();
                if (email.includes(searchTerm)) {
                    card.style.display = 'flex'; // It's a flex container
                } else {
                    card.style.display = 'none';
                }
            });

            // In a real application, you might want to trigger an AJAX call
            // if you have server-side pagination and want to search the entire database
            if (searchTerm.length > 2) {
                // TODO: database logic here to search users via AJAX
                console.log(`Searching database for: ${searchTerm}`);
            }
        });
    }

    // Export button (stub)
    const exportBtn = document.querySelector('header button');
    if (exportBtn) {
        exportBtn.addEventListener('click', () => {
            const originalText = exportBtn.innerHTML;
            exportBtn.innerHTML = '<svg class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Exporting...';
            exportBtn.disabled = true;

            // TODO: database logic here to generate and download CSV/Excel report

            setTimeout(() => {
                exportBtn.innerHTML = originalText;
                exportBtn.disabled = false;
                alert('Report downloaded successfully.');
            }, 1500);
        });
    }
});