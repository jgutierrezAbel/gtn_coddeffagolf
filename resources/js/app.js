import '../css/app.css';
import 'bootstrap';

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-toggle-password]');
    if (! button) {
        return;
    }

    const field = button.closest('.password-field');
    const input = field?.querySelector('input');
    if (! input) {
        return;
    }

    const isVisible = input.type === 'text';
    input.type = isVisible ? 'password' : 'text';
    field.classList.toggle('is-visible', ! isVisible);
    button.setAttribute('aria-label', isVisible ? 'Mostrar contraseña' : 'Ocultar contraseña');
    button.setAttribute('title', isVisible ? 'Mostrar contraseña' : 'Ocultar contraseña');
});

document.addEventListener('click', (event) => {
    const agregar = event.target.closest('#agregar-colaborador');
    if (agregar) {
        const list = document.getElementById('colaboradores-list');
        const template = document.getElementById('colaborador-template');

        if (list && template) {
            const index = Number(list.dataset.nextIndex ?? 0);
            const row = template.content.cloneNode(true);
            row.querySelectorAll('[name]').forEach((element) => {
                element.setAttribute('name', element.getAttribute('name').replace('__INDEX__', String(index)));
            });
            list.appendChild(row);
            list.dataset.nextIndex = String(index + 1);
        }

        return;
    }

    if (event.target.closest('[data-remove-colaborador]')) {
        event.target.closest('.colaborador-row')?.remove();
    }
});

document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-confirm]');
    if (form && ! window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});
