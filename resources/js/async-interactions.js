import { canUseAsyncForms, sendAsyncForm, setFeedback } from './async-forms';

export function initializeAsyncInteractions() {
    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-async-type="interaction"]');
        if (!form || event.defaultPrevented) {
            return;
        }

        if (!canUseAsyncForms()) {
            return;
        }

        event.preventDefault();
        const data = await sendAsyncForm(form);
        if (!data) {
            return;
        }

        setFeedback(form, data.message || 'Cambios guardados.');
        const interaction = form.dataset.interaction;
        const button = form.querySelector('[data-interaction-button]');

        if (interaction === 'like') {
            const liked = Boolean(data.liked);
            button?.setAttribute('aria-pressed', String(liked));
            button?.setAttribute('aria-label', `${liked ? 'Quitar me gusta' : 'Marcar me gusta'} · ${data.like_count}`);
            if (button) {
                button.dataset.liked = String(liked);
            }
            form.querySelector('[data-interaction-icon]')?.replaceChildren(document.createTextNode(liked ? '❤️' : '🤍'));
            form.querySelector('[data-interaction-count]')?.replaceChildren(document.createTextNode(String(data.like_count)));
            button?.classList.toggle('btn-outline', !liked);
        }

        if (interaction === 'favorite') {
            const favorited = Boolean(data.favorited);
            button?.setAttribute('aria-pressed', String(favorited));
            button?.setAttribute('aria-label', favorited ? 'Quitar de favoritos' : 'Añadir a favoritos');
            if (button) {
                button.dataset.favorited = String(favorited);
            }

            const icon = form.querySelector('[data-interaction-icon]');
            if (icon) {
                icon.textContent = favorited ? '⭐' : '☆';
            }

            const label = form.querySelector('[data-interaction-label]');
            if (label) {
                label.textContent = favorited ? 'Guardado' : 'Guardar';
            }
            if (button) {
                button.classList.toggle('btn-outline', !favorited);
            }

            const row = form.closest('[data-favorite-row]');
            if (row && !favorited) {
                row.remove();
                const hasRows = document.querySelector('[data-favorites-list] [data-favorite-row]') !== null;
                document.querySelector('[data-favorites-table]')?.toggleAttribute('hidden', !hasRows);
                document.querySelector('[data-favorites-empty]')?.toggleAttribute('hidden', hasRows);
                return;
            }
        }

    });
}
