import { canUseAsyncForms, sendAsyncForm, setFeedback } from './async-forms';

export function initializeAsyncRatings() {
    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-async-type="rating"], form[data-async-type="rating-delete"]');
        if (!form || event.defaultPrevented || !canUseAsyncForms()) {
            return;
        }

        event.preventDefault();
        const data = await sendAsyncForm(form);
        if (!data) {
            return;
        }

        const section = form.closest('[data-rating-section]');
        if (!section) {
            setFeedback(form, 'Valoración actualizada. Recarga la página para ver el resumen.');
            return;
        }

        setFeedback(form, data.message || 'Valoración guardada.');
        applyRating(section, form, data);
    });
}

function applyRating(section, form, data) {
    updateSummary(section, data.average, data.rating_count);
    const ratingForm = section.querySelector('form[data-async-type="rating"]');
    const deleteForm = section.querySelector('[data-rating-delete-form]');
    const rating = data.rating;

    if (rating) {
        updateReviewList(section, rating);
        if (ratingForm) {
            ratingForm.action = rating.update_url;
            ensureMethodField(ratingForm, 'PATCH');
            const select = ratingForm.querySelector('[name="score"]');
            const comment = ratingForm.querySelector('[name="comment"]');
            if (select) {
                select.value = String(rating.score);
            }
            if (comment) {
                comment.value = rating.comment || '';
            }
            const title = section.querySelector('[data-rating-form-title]');
            if (title) {
                title.textContent = 'Edita tu valoración';
            }
            const submitLabel = ratingForm.querySelector('[data-submit-label]');
            if (submitLabel) {
                submitLabel.textContent = 'Actualizar valoración';
            }
        }
        if (deleteForm) {
            deleteForm.action = rating.destroy_url;
            ensureMethodField(deleteForm, 'DELETE');
            deleteForm.hidden = false;
        }
    } else {
        section.querySelector(`[data-rating-id="${data.deleted_rating_id}"]`)?.remove();
        section.querySelector('[data-ratings-empty]')?.toggleAttribute('hidden',
            section.querySelector('[data-rating-id]') !== null);
        section.querySelector('[data-ratings-limit]')?.toggleAttribute('hidden', true);

        if (ratingForm) {
            ratingForm.action = ratingForm.dataset.createUrl;
            ratingForm.querySelector('input[name="_method"]')?.remove();
            const select = ratingForm.querySelector('[name="score"]');
            const comment = ratingForm.querySelector('[name="comment"]');
            if (select) {
                select.value = '5';
            }
            if (comment) {
                comment.value = '';
            }
            const title = section.querySelector('[data-rating-form-title]');
            if (title) {
                title.textContent = 'Comparte tu valoración';
            }
            const submitLabel = ratingForm.querySelector('[data-submit-label]');
            if (submitLabel) {
                submitLabel.textContent = 'Publicar valoración';
            }
        }
        if (deleteForm) {
            deleteForm.action = '#';
            deleteForm.querySelector('input[name="_method"]')?.remove();
            deleteForm.hidden = true;
        }
    }

}

function updateSummary(section, average, count) {
    const averageNumber = average === null ? null : Number(average);
    const rounded = averageNumber === null ? 0 : Math.round(averageNumber);
    const total = Number(count);
    const averageElement = section.querySelector('[data-rating-average]');
    const stars = section.querySelector('[data-rating-stars]');
    const countElement = section.querySelector('[data-rating-count]');

    if (averageElement) {
        averageElement.textContent = averageNumber === null ? '—' : averageNumber.toFixed(1);
    }
    if (stars) {
        stars.textContent = '★'.repeat(rounded) + '☆'.repeat(5 - rounded);
        stars.setAttribute('aria-label', averageNumber === null
            ? 'Sin valoraciones'
            : `${averageNumber.toFixed(1)} de 5 estrellas`);
    }
    if (countElement) {
        countElement.textContent = `${total} ${total === 1 ? 'valoración' : 'valoraciones'}`;
    }
}

function updateReviewList(section, rating) {
    const list = section.querySelector('[data-review-list]');
    if (!list || typeof rating.review_html !== 'string') {
        return;
    }

    list.querySelector(`[data-rating-id="${rating.id}"]`)?.remove();
    const template = document.createElement('template');
    template.innerHTML = rating.review_html;
    const review = template.content.firstElementChild;

    if (review) {
        list.prepend(review);
        list.querySelector('[data-ratings-empty]')?.setAttribute('hidden', '');
        const reviews = list.querySelectorAll('[data-rating-id]');
        reviews.forEach((item, index) => {
            if (index >= 10) {
                item.remove();
            }
        });
    }
}

function ensureMethodField(form, method) {
    let methodField = form.querySelector('input[name="_method"]');
    if (!methodField) {
        methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        form.append(methodField);
    }

    methodField.value = method;
}
