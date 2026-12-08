(function () {
    const input = document.getElementById('candidate-photo');
    const urlInput = document.getElementById('candidate-photo-url');
    const preview = document.getElementById('photo-preview');
    const image = document.getElementById('candidate-photo-preview');
    const error = document.getElementById('photo-selection-error');
    let previewUrl = null;

    if (!input || !preview || !image || !error) {
        return;
    }

    input.addEventListener('change', function () {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
        preview.hidden = true;
        image.removeAttribute('src');
        input.setCustomValidity('');
        error.textContent = '';

        const file = input.files[0];
        if (urlInput) {
            urlInput.disabled = Boolean(file);
        }
        if (!file) {
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            const message = 'Choose a photo no larger than 2 MB.';
            input.setCustomValidity(message);
            error.textContent = message;
            return;
        }

        image.onload = function () {
            preview.hidden = false;
        };
        image.onerror = function () {
            const message = 'Choose a valid JPG, PNG, or WebP image.';
            input.setCustomValidity(message);
            error.textContent = message;
            preview.hidden = true;
        };
        previewUrl = URL.createObjectURL(file);
        image.src = previewUrl;
    });
})();
