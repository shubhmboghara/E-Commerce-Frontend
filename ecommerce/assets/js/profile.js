document.addEventListener('DOMContentLoaded', () => {
    // Interactivity for profile page (e.g. tabs, loading more orders)

    // Smooth scrolling for sidebar links
    const sidebarLinks = document.querySelectorAll('.profile-sidebar a[href^="#"]');

    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Edit profile button (stub)
    const editBtn = document.querySelector('button.bg-white.text-gray-700');
    if (editBtn) {
        editBtn.addEventListener('click', () => {
            // TODO: logic to open edit modal or redirect to edit profile page
            alert('Edit profile functionality will be implemented here.');
        });
    }

    // Load more orders button (stub)
    const loadMoreBtn = document.querySelector('#orders button.text-indigo-600');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            const originalText = this.innerText;
            this.innerHTML = '<svg class="w-4 h-4 animate-spin inline mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Loading...';
            this.disabled = true;

            // TODO: database logic here to fetch more orders via AJAX

            setTimeout(() => {
                this.innerText = originalText;
                this.disabled = false;
                alert('No more orders to load.');
            }, 1000);
        });
    }
});