document.addEventListener('DOMContentLoaded', () => {
    const toggleEmailBtn = document.getElementById('toggleEmail');
    const toggleUsernameBtn = document.getElementById('toggleUsername');

    const emailField = document.getElementById('emailField');
    const usernameField = document.getElementById('usernameField');

    const emailInput = document.getElementById('email');
    const usernameInput = document.getElementById('username');

    let loginType = 'email';

    if (toggleEmailBtn && toggleUsernameBtn) {
        toggleEmailBtn.addEventListener('click', () => {
            loginType = 'email';

            // Update button styles
            toggleEmailBtn.classList.add('bg-white', 'text-gray-900', 'shadow');
            toggleEmailBtn.classList.remove('text-gray-700', 'hover:text-gray-900');

            toggleUsernameBtn.classList.remove('bg-white', 'text-gray-900', 'shadow');
            toggleUsernameBtn.classList.add('text-gray-700', 'hover:text-gray-900');

            // Update fields
            emailField.classList.remove('hidden');
            usernameField.classList.add('hidden');

            // Update requirements
            emailInput.setAttribute('required', 'required');
            usernameInput.removeAttribute('required');
            usernameInput.value = ''; // clear hidden field
        });

        toggleUsernameBtn.addEventListener('click', () => {
            loginType = 'username';

            // Update button styles
            toggleUsernameBtn.classList.add('bg-white', 'text-gray-900', 'shadow');
            toggleUsernameBtn.classList.remove('text-gray-700', 'hover:text-gray-900');

            toggleEmailBtn.classList.remove('bg-white', 'text-gray-900', 'shadow');
            toggleEmailBtn.classList.add('text-gray-700', 'hover:text-gray-900');

            // Update fields
            usernameField.classList.remove('hidden');
            emailField.classList.add('hidden');

            // Update requirements
            usernameInput.setAttribute('required', 'required');
            emailInput.removeAttribute('required');
            emailInput.value = ''; // clear hidden field
        });
    }

    const form = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');
    const errorMessage = document.getElementById('errorMessage');

    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            // Reset error
            errorMessage.classList.add('hidden');

            // Visual feedback
            const originalText = submitBtn.innerText;
            submitBtn.innerHTML = '<svg class="w-5 h-5 animate-spin mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Please wait...';
            submitBtn.disabled = true;

            // TODO: database logic here to handle AJAX login request
            console.log(`Attempting login with ${loginType}`);

            // Simulated delay for demo
            setTimeout(() => {
                // To simulate failure:
                // errorMessage.textContent = 'Invalid credentials. Please try again.';
                // errorMessage.classList.remove('hidden');
                // submitBtn.innerText = originalText;
                // submitBtn.disabled = false;

                // Simulated success: Redirect to home or admin dashboard
                window.location.href = 'index.php';
            }, 1000);
        });
    }
});