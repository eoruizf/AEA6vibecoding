const DISMISS_AFTER_MS = 4500;
const EXIT_TRANSITION_MS = 180;

let activeToast = null;
let dismissTimer = null;
let removalTimer = null;

export function showNotification(message, isError = false) {
    const container = document.getElementById('toast-container');
    if (!container || !message) {
        return;
    }

    clearTimeout(dismissTimer);
    clearTimeout(removalTimer);
    activeToast?.remove();

    const toast = document.createElement('div');
    toast.className = `toast-notification ${isError ? 'toast-notification--error' : 'toast-notification--success'}`;
    toast.setAttribute('role', isError ? 'alert' : 'status');
    toast.setAttribute('aria-atomic', 'true');

    const messageElement = document.createElement('p');
    messageElement.className = 'toast-notification__message';
    messageElement.textContent = message;

    const closeButton = document.createElement('button');
    closeButton.className = 'toast-notification__close';
    closeButton.type = 'button';
    closeButton.setAttribute('aria-label', 'Cerrar notificación');
    closeButton.textContent = '×';
    closeButton.addEventListener('click', () => dismissNotification(toast));

    toast.append(messageElement, closeButton);
    container.append(toast);
    activeToast = toast;

    window.requestAnimationFrame(() => toast.classList.add('is-visible'));
    dismissTimer = window.setTimeout(() => dismissNotification(toast), DISMISS_AFTER_MS);
}

export function initializeAsyncForms() {
    document.addEventListener('input', clearCorrectedFieldError);
    document.addEventListener('change', clearCorrectedFieldError);
}

function dismissNotification(toast) {
    if (activeToast !== toast || toast.classList.contains('is-leaving')) {
        return;
    }

    clearTimeout(dismissTimer);
    toast.classList.remove('is-visible');
    toast.classList.add('is-leaving');

    removalTimer = window.setTimeout(() => {
        toast.remove();
        if (activeToast === toast) {
            activeToast = null;
        }
    }, EXIT_TRANSITION_MS);
}

function clearCorrectedFieldError(event) {
    const field = event.target;
    if (!(field instanceof HTMLInputElement || field instanceof HTMLSelectElement || field instanceof HTMLTextAreaElement)) {
        return;
    }

    const form = field.closest('form[data-async-type]');
    if (!form || !field.checkValidity()) {
        return;
    }

    const error = Array.from(form.querySelectorAll('[data-field-error]'))
        .find((element) => element.dataset.fieldError === field.name);

    if (error && field.value !== error.dataset.errorValue) {
        error.textContent = '';
        delete error.dataset.errorValue;
        field.removeAttribute('aria-invalid');
    }
}
