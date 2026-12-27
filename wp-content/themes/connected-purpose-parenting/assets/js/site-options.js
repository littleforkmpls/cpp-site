(function () {
    // Image fields on Site Options: pick, replace, or remove an image with the
    // WordPress media picker. The hidden input stores the attachment ID.
    const fields = document.querySelectorAll('[data-cpp-image-field]');

    fields.forEach((field) => {
        const input = field.querySelector('input[type="hidden"]');
        const preview = field.querySelector('[data-cpp-image-preview]');
        const selectBtn = field.querySelector('[data-cpp-image-select]');
        const removeBtn = field.querySelector('[data-cpp-image-remove]');

        if (!input || !preview || !selectBtn || !removeBtn || !window.wp || !wp.media) {
            return;
        }

        let frame;

        const show = (url) => {
            const img = document.createElement('img');

            img.src = url;
            img.alt = '';
            img.style.cssText = 'display: block; max-width: 300px; height: auto; margin-bottom: 8px;';

            preview.replaceChildren(img);
            selectBtn.textContent = 'Replace image';
            removeBtn.hidden = false;
        };

        selectBtn.addEventListener('click', () => {
            if (!frame) {
                frame = wp.media({
                    title: 'Select image',
                    button: { text: 'Use this image' },
                    library: { type: 'image' },
                    multiple: false,
                });

                frame.on('select', () => {
                    const image = frame.state().get('selection').first().toJSON();
                    const medium = image.sizes && image.sizes.medium;

                    input.value = image.id;
                    show(medium ? medium.url : image.url);
                });
            }

            frame.open();
        });

        removeBtn.addEventListener('click', () => {
            input.value = '';
            preview.replaceChildren();
            selectBtn.textContent = 'Select image';
            removeBtn.hidden = true;
        });
    });
})();
