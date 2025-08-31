document.addEventListener('DOMContentLoaded', () => {
    const moreOptionsButton = document.querySelector('.more-options-toggle');
    const additionalFields = document.getElementById('additional-comment-fields');

    if (moreOptionsButton && additionalFields) {
        moreOptionsButton.addEventListener('click', () => {
            // Comprueba si está expandido usando el atributo ARIA
            const isExpanded = moreOptionsButton.getAttribute('aria-expanded') === 'true';

            // Invierte el estado
            moreOptionsButton.setAttribute('aria-expanded', !isExpanded);
            additionalFields.classList.toggle('is-hidden');

            // Cambia el texto del botón
            moreOptionsButton.textContent = isExpanded ? '+ Mostrar más opciones' : '- Ocultar opciones';
        });
    }
});