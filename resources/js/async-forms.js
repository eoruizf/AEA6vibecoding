import { showNotification } from './notifications';

const inFlightForms = new WeakSet();

export function canUseAsyncForms() {
    return typeof window.fetch === 'function'
        && Boolean(window.FormData)
        && Boolean(document.querySelector('meta[name="csrf-token"]')?.content);
}

export async function sendAsyncForm(form) {
    if (inFlightForms.has(form)) {
        return null;
    }

    if (!canUseAsyncForms()) {
        return null;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    inFlightForms.add(form);
    clearFormErrors(form);
    setFormLoading(form, true);

    try {
        const response = await window.fetch(form.action, {
            method: form.method || 'POST',
            body: new FormData(form),
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken,
            },
        });
        const contentType = response.headers.get('content-type') || '';
        const payload = contentType.includes('application/json')
            ? await response.json()
            : null;

        if (!response.ok) {
            showFormErrors(form, payload?.errors || {});
            throw new Error(errorMessage(response.status, payload));
        }

        if (!payload?.success) {
            throw new Error(payload?.message || 'No se pudo completar la acción.');
        }

        return payload.data;
    } catch (error) {
        setFeedback(form, error.message || 'No se pudo conectar. Comprueba tu conexión e inténtalo de nuevo.', true);
        return null;
    } finally {
        inFlightForms.delete(form);
        setFormLoading(form, false);
    }
}

export function setFeedback(form, message, isError = false, notify = true) {
    const feedback = form.querySelector('[data-async-feedback]');
    if (feedback) {
        feedback.textContent = notify ? '' : message;
        feedback.classList.toggle('is-error', !notify && isError);
        feedback.classList.toggle('is-success', !notify && Boolean(message) && !isError);
    }

    if (notify && message) {
        showNotification(message, isError);
    }
}

function clearFormErrors(form) {
    form.querySelectorAll('[data-field-error]').forEach((error) => {
        error.textContent = '';
        delete error.dataset.errorValue;
    });
    form.querySelectorAll('[aria-invalid="true"]').forEach((field) => {
        field.removeAttribute('aria-invalid');
    });
}

function showFormErrors(form, errors) {
    Object.entries(errors).forEach(([name, messages]) => {
        const error = form.querySelector(`[data-field-error="${name}"]`);
        const field = form.querySelector(`[name="${name}"]`);

        if (error) {
            error.textContent = messages[0] || '';
            if (field) {
                error.dataset.errorValue = field.value;
            }
        }
        if (field) {
            field.setAttribute('aria-invalid', 'true');
        }
    });
}

function setFormLoading(form, isLoading) {
    form.setAttribute('aria-busy', String(isLoading));
    form.querySelectorAll('button[type="submit"]').forEach((button) => {
        button.disabled = isLoading;
    });
    form.querySelectorAll('[data-loading-indicator]').forEach((indicator) => {
        indicator.hidden = !isLoading;
    });

    if (isLoading) {
        setFeedback(form, 'Procesando…', false, false);
    } else {
        clearFeedback(form);
    }
}

function clearFeedback(form) {
    const feedback = form.querySelector('[data-async-feedback]');
    if (feedback) {
        feedback.textContent = '';
        feedback.classList.remove('is-error', 'is-success');
    }
}

function errorMessage(status, payload) {
    if (status === 401) {
        return 'Tu sesión ha caducado. Inicia sesión de nuevo.';
    }
    if (status === 403) {
        return 'No tienes permiso para realizar esta acción.';
    }
    if (status === 422) {
        return payload?.message || 'Revisa los campos indicados.';
    }

    return payload?.message || 'No se pudo completar la acción. Inténtalo de nuevo.';
}
