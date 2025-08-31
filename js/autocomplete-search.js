document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('Telefono');
    const searchForm = document.getElementById('searchform_telefonico_frontal');

    if (!searchInput || !searchForm || typeof datosDelFormulario === 'undefined' || !datosDelFormulario.mapaPrefijos) {
        return; // Salir si falta algo esencial
    }

    let suggestionsContainer = document.createElement('div');
    suggestionsContainer.id = 'suggestions-container';
    // Insertar el contenedor después del input, dentro del formulario
    searchInput.parentNode.insertBefore(suggestionsContainer, searchInput.nextSibling);
    
    // Añadir atributos ARIA para accesibilidad
    searchInput.setAttribute('role', 'combobox');
    searchInput.setAttribute('aria-autocomplete', 'list');
    searchInput.setAttribute('aria-expanded', 'false');

    const updateSuggestions = () => {
        const query = searchInput.value.trim();
        suggestionsContainer.innerHTML = '';
        searchInput.setAttribute('aria-expanded', 'false');

        if (query.length < 2) {
            return;
        }

        const suggestions = Object.keys(datosDelFormulario.mapaPrefijos).filter(provincia =>
            provincia.toLowerCase().includes(query.toLowerCase())
        );

        if (suggestions.length > 0) {
            const suggestionsList = document.createElement('ul');
            suggestionsList.className = 'suggestions-list';
            suggestionsList.setAttribute('role', 'listbox');
            suggestions.forEach(provincia => {
                const listItem = document.createElement('li');
                listItem.textContent = provincia;
                listItem.setAttribute('role', 'option');
                listItem.tabIndex = -1; // Para que sea enfocable con JS
                
                listItem.addEventListener('click', () => {
                    searchInput.value = datosDelFormulario.mapaPrefijos[provincia];
                    suggestionsContainer.innerHTML = '';
                    searchInput.setAttribute('aria-expanded', 'false');
                    searchInput.focus();
                });
                suggestionsList.appendChild(listItem);
            });
            suggestionsContainer.appendChild(suggestionsList);
            searchInput.setAttribute('aria-expanded', 'true');
        }
    };

    searchInput.addEventListener('input', updateSuggestions);

    searchInput.addEventListener('keydown', (e) => {
        const list = suggestionsContainer.querySelector('.suggestions-list');
        if (!list) return;

        const items = Array.from(list.getElementsByTagName('li'));
        const currentActive = list.querySelector('.active-suggestion');
        let activeIndex = currentActive ? items.indexOf(currentActive) : -1;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (currentActive) currentActive.classList.remove('active-suggestion');
            activeIndex = (activeIndex + 1) % items.length;
            items[activeIndex].classList.add('active-suggestion');
            items[activeIndex].focus();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (currentActive) currentActive.classList.remove('active-suggestion');
            activeIndex = (activeIndex - 1 + items.length) % items.length;
            items[activeIndex].classList.add('active-suggestion');
            items[activeIndex].focus();
        } else if (e.key === 'Enter') {
            if (currentActive) {
                e.preventDefault(); // Prevenir envío del formulario si se selecciona una opción
                currentActive.click();
            }
        } else if (e.key === 'Escape') {
            suggestionsContainer.innerHTML = '';
            searchInput.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('click', (event) => {
        if (!searchForm.contains(event.target)) {
            suggestionsContainer.innerHTML = '';
            searchInput.setAttribute('aria-expanded', 'false');
        }
    });
});