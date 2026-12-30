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
