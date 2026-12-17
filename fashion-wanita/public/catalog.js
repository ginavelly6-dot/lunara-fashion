const variantList = document.querySelector('#variantList');
const addVariantButton = document.querySelector('#addVariant');
const variantTemplate = document.querySelector('#variantTemplate');

if (variantList && addVariantButton && variantTemplate) {
    addVariantButton.addEventListener('click', () => {
        const index = variantList.querySelectorAll('.variant-row').length;
        const row = variantTemplate.content.cloneNode(true);

        row.querySelectorAll('[name]').forEach((input) => {
            input.name = input.name.replaceAll('__INDEX__', String(index));
        });

        variantList.append(row);
    });

    variantList.addEventListener('click', (event) => {
        const removeButton = event.target.closest('.variant-remove');

        if (removeButton && variantList.querySelectorAll('.variant-row').length > 1) {
            removeButton.closest('.variant-row').remove();
        }
    });
}

const imageInput = document.querySelector('#productImage');
const imagePreview = document.querySelector('#imagePreview');
const imagePlaceholder = document.querySelector('#imagePlaceholder');

if (imageInput && imagePreview) {
    imageInput.addEventListener('change', () => {
        const [file] = imageInput.files;

        if (!file) return;

        imagePreview.src = URL.createObjectURL(file);
        imagePreview.hidden = false;

        if (imagePlaceholder) imagePlaceholder.hidden = true;
    });
}

document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-confirm]');

    if (form && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});
