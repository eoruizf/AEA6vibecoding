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
            form.querySelector('[data-interaction-icon] path')?.setAttribute('fill', liked ? 'currentColor' : 'none');
            form.querySelector('[data-interaction-count]')?.replaceChildren(document.createTextNode(String(data.like_count)));
            button?.classList.toggle('is-active', liked);
        }

        if (interaction === 'favorite') {
            const favorited = Boolean(data.favorited);
            button?.setAttribute('aria-pressed', String(favorited));
            button?.setAttribute('aria-label', favorited ? 'Quitar de favoritos' : 'Guardar elemento');
            if (button) {
                button.dataset.favorited = String(favorited);
            }

            form.querySelector('[data-interaction-icon] path')?.setAttribute('fill', favorited ? 'currentColor' : 'none');
            button?.classList.toggle('is-active', favorited);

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
