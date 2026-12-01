import { canUseAsyncForms, sendAsyncForm, setFeedback } from './async-forms';

export function initializeAsyncComments() {
    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-async-type="comment"], form[data-async-type="comment-delete"]');
        if (!form || event.defaultPrevented || !canUseAsyncForms()) {
            return;
        }

        event.preventDefault();
        const data = await sendAsyncForm(form);
        if (!data) {
            return;
        }

        if (form.dataset.asyncType === 'comment') {
            const appended = appendComment(form, data);
            setFeedback(form, appended
                ? data.message || 'Comentario publicado.'
                : 'Comentario publicado. Actualiza la página para verlo.');
            form.querySelector('textarea[name="body"]').value = '';
            form.querySelector('[data-field-error="body"]')?.replaceChildren();
            return;
        }

        setFeedback(form, data.message || 'Comentario eliminado.');
        const comment = form.closest('[data-comment-id]');
        const list = comment?.closest('[data-comment-list]');
        comment?.remove();
        updateCommentCount(list?.dataset.commentList, data.comment_count);
        list?.querySelector('[data-comments-empty]')?.toggleAttribute('hidden',
            list.querySelector('[data-comment-id]') !== null);
    });
}

function appendComment(form, data) {
    const list = document.getElementById(form.dataset.commentListId);

    if (!list || typeof data.comment_html !== 'string') {
        return false;
    }

    const template = document.createElement('template');
    template.innerHTML = data.comment_html;
    const comment = template.content.firstElementChild;
    if (comment) {
        list.prepend(comment);
        list.querySelector('[data-comments-empty]')?.setAttribute('hidden', '');
    }

    updateCommentCount(list.dataset.commentList, data.comment_count);

    return Boolean(comment);
}

function updateCommentCount(key, count) {
    if (!key) {
        return;
    }

    document.querySelectorAll('[data-comment-count]').forEach((counter) => {
        if (counter.dataset.commentCount !== key) {
            return;
        }

        const total = Number(count);
        counter.textContent = `${total} ${total === 1 ? 'comentario' : 'comentarios'}`;
    });
}
