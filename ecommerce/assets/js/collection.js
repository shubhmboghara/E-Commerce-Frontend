document.addEventListener('DOMContentLoaded', () => {
    const clearBtn = document.getElementById('clearCollectionBtn');

    // Clear all logic
    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            if(confirm('Are you sure you want to clear your entire collection?')) {
                const items = document.querySelectorAll('.collection-item');

                items.forEach(item => {
                    item.style.transform = 'scale(0.95)';
                    item.style.opacity = '0';
                    item.style.transition = 'all 0.3s ease';
                });

                // TODO: database logic here to clear collection via AJAX

                setTimeout(() => {
                    items.forEach(item => item.remove());
                    updateCollectionState();
                }, 300);
            }
        });
    }

    // Initialize state
    updateCollectionState();
});

// Global function for inline handler
window.removeCollectionItem = function(btn) {
    const itemCard = btn.closest('.collection-item');

    itemCard.style.transform = 'scale(0.95)';
    itemCard.style.opacity = '0';
    itemCard.style.transition = 'all 0.3s ease';

    // TODO: database logic here to remove specific item from collection via AJAX

    setTimeout(() => {
        itemCard.remove();
        updateCollectionState();
    }, 300);
};

// Helper to update count and empty state
function updateCollectionState() {
    const items = document.querySelectorAll('.collection-item');
    const countEl = document.getElementById('collectionCount');
    const clearBtn = document.getElementById('clearCollectionBtn');
    const emptyState = document.getElementById('emptyState');
    const grid = document.getElementById('collectionGrid');

    if (countEl) countEl.textContent = `${items.length} items`;

    if (items.length === 0) {
        if (clearBtn) clearBtn.disabled = true;
        if (clearBtn) clearBtn.classList.add('opacity-50', 'cursor-not-allowed');
        if (grid) grid.style.display = 'none';
        if (emptyState) emptyState.classList.remove('hidden');
    } else {
        if (clearBtn) clearBtn.disabled = false;
        if (clearBtn) clearBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        if (grid) grid.style.display = 'grid';
        if (emptyState) emptyState.classList.add('hidden');
    }
}