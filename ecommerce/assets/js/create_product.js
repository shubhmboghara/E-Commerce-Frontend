document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('createProductForm');
    const submitBtn = document.getElementById('submitBtn');
    const formFeedback = document.getElementById('formFeedback');

    // Image Upload Preview Logic
    const imageInput = document.getElementById('image');
    const dropZone = document.getElementById('dropZone');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const removeImageBtn = document.getElementById('removeImageBtn');

    if (imageInput && dropZone) {
        // Handle file selection
        imageInput.addEventListener('change', function() {
            handleFiles(this.files);
        });

        // Handle drag and drop
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-indigo-500', 'bg-indigo-50');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('border-indigo-500', 'bg-indigo-50');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-indigo-500', 'bg-indigo-50');

            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                imageInput.files = e.dataTransfer.files;
                handleFiles(e.dataTransfer.files);
            }
        });

        // Handle remove button
        if (removeImageBtn) {
            removeImageBtn.addEventListener('click', () => {
                imageInput.value = '';
                imagePreviewContainer.classList.add('hidden');
                dropZone.classList.remove('hidden');
            });
        }
    }

    function handleFiles(files) {
        if (files && files[0]) {
            const file = files[0];

            // Validate it's an image
            if (!file.type.match('image.*')) {
                showFeedback('Please upload an image file.', 'error');
                return;
            }

            // Show preview
            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreview.src = e.target.result;
                imagePreviewContainer.classList.remove('hidden');
                dropZone.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    // Form Submission
    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            // Basic validation
            const price = parseFloat(document.getElementById('price').value);
            if (price <= 0) {
                showFeedback('Enter a valid price greater than 0', 'error');
                return;
            }

            const discount = document.getElementById('discount').value;
            if (discount !== '' && (parseFloat(discount) < 0 || parseFloat(discount) > 100)) {
                showFeedback('Discount must be between 0 and 100', 'error');
                return;
            }

            // Hide feedback if valid
            if(formFeedback) formFeedback.classList.add('hidden');

            // Visual feedback
            const originalText = submitBtn.innerText;
            submitBtn.innerHTML = '<svg class="w-5 h-5 animate-spin mr-2 inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Creating...';
            submitBtn.disabled = true;

            // TODO: database logic here to submit form via AJAX (FormData)

            // Simulated delay
            setTimeout(() => {
                showFeedback('Product created successfully! Redirecting...', 'success');
                submitBtn.classList.replace('bg-indigo-600', 'bg-green-600');
                submitBtn.classList.replace('hover:bg-indigo-700', 'hover:bg-green-700');

                setTimeout(() => {
                    window.location.href = 'index.php'; // Or admin dashboard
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