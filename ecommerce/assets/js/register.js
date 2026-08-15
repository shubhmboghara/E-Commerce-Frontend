document.addEventListener('DOMContentLoaded', () => {
    const roleSelect = document.getElementById('role');
    const adminSecretGroup = document.getElementById('adminSecretGroup');
    const adminSecretInput = document.getElementById('adminSecret');
    const form = document.getElementById('registerForm');
    const submitBtn = document.getElementById('submitBtn');
    const formFeedback = document.getElementById('formFeedback');

    // Handle role toggle for admin secret
    if (roleSelect && adminSecretGroup && adminSecretInput) {
        roleSelect.addEventListener('change', (e) => {
            if (e.target.value === 'admin') {
                adminSecretGroup.classList.remove('hidden');
                adminSecretInput.setAttribute('required', 'required');
            } else {
                adminSecretGroup.classList.add('hidden');
                adminSecretInput.removeAttribute('required');
                adminSecretInput.value = '';
            }
        });
    }

    // Image preview (optional enhancement)
    const imageInput = document.getElementById('userimage');
    if (imageInput) {
        imageInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                // In a real app, you might want to show a preview here
                console.log(`Selected file: ${file.name}`);
            }
        });
    }

    // Form submission
    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            // Basic validation is handled by HTML5, but we can do extra checks
            const password = document.getElementById('password').value;
            if (password.length < 6) {
                showFeedback('Password must be at least 6 characters', 'error');
                return;
            }

            // Visual feedback
            const originalText = submitBtn.innerText;
            submitBtn.innerHTML = '<svg class="w-5 h-5 animate-spin mr-2 inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Creating Account...';
            submitBtn.disabled = true;

            // TODO: database logic here to submit registration via AJAX (FormData)

            // Simulated delay for demo
            setTimeout(() => {
                showFeedback('Account created! Redirecting...', 'success');
                submitBtn.classList.replace('bg-indigo-600', 'bg-green-600');
                submitBtn.classList.replace('hover:bg-indigo-700', 'hover:bg-green-700');

                setTimeout(() => {
                    // Redirect based on role
                    const role = roleSelect.value;
                    window.location.href = role === 'admin' ? 'orders.php' : 'index.php';
                }, 1500);
            }, 1500);
        });
    }

    function showFeedback(message, type) {
        if (!formFeedback) return;

        formFeedback.textContent = message;
        formFeedback.classList.remove('hidden', 'bg-red-50', 'text-red-700', 'bg-green-50', 'text-green-700');

        if (type === 'error') {
            formFeedback.classList.add('bg-red-50', 'text-red-700');
        } else {
            formFeedback.classList.add('bg-green-50', 'text-green-700');
        }
    }
});