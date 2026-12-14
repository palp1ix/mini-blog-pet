document.addEventListener('submit', (event) => {
    const message = event.target.dataset.deleteConfirm;

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

document.addEventListener('click', async (event) => {
    const button = event.target.closest('button[data-like-url]');
    if (!button || button.disabled) {
        return;
    }

    const post = button.closest('article');
    const count = post.querySelector('[data-like-count]');
    const message = post.querySelector('[data-like-message]');

    button.disabled = true;
    message.hidden = true;

    try {
        const response = await fetch(button.dataset.likeUrl, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-Token': yii.getCsrfToken(),
            },
        });

        if (!response.ok) {
            message.textContent = response.status === 401
                ? 'Войдите, чтобы поставить лайк.'
                : 'Не удалось обновить лайк. Обновите страницу и попробуйте снова.';
            message.hidden = false;
            return;
        }

        const result = await response.json();
        count.textContent = result.count;
        button.setAttribute('aria-pressed', String(result.liked));
    } catch (error) {
        message.textContent = 'Не удалось обновить лайк. Обновите страницу и попробуйте снова.';
        message.hidden = false;
    } finally {
        button.disabled = false;
    }
});
