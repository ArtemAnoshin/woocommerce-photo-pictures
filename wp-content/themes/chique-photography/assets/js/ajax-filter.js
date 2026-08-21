document.addEventListener('DOMContentLoaded', function () {
    const container = document.querySelector('.grid');
    const response = document.getElementById('response');
    const category = document.getElementById('filter-category');
    const tag = document.getElementById('filter-tag');
    const reset = document.getElementById('gallery-ajax-filter-reset');
    const trigger = document.getElementById('gallery-load-trigger');
    const status = document.getElementById('gallery-status');
    const lightbox = document.getElementById('gallery-lightbox');
    if (!container || !response || !category || !tag || !trigger || !lightbox) return;

    let masonry, request, lastFocused;
    let page = parseInt(response.dataset.page, 10) || 1;
    let loading = false;
    let hasMore = container.querySelectorAll('.photo-item').length >= Number(ajax_object.per_page || 6);

    function layout() {
        if (masonry) masonry.destroy();
        masonry = new Masonry(container, { itemSelector: '.photo-item', columnWidth: '.photo-item', percentPosition: true });
        imagesLoaded(container, function () { masonry.layout(); });
    }

    function updateUrl() {
        const url = new URL(window.location.href);
        category.value ? url.searchParams.set('category', category.value) : url.searchParams.delete('category');
        tag.value ? url.searchParams.set('tag', tag.value) : url.searchParams.delete('tag');
        page > 1 ? url.searchParams.set('gallery_page', page) : url.searchParams.delete('gallery_page');
        history.replaceState({}, '', url.toString());
    }

    function load(nextPage, append) {
        if (loading) return;
        loading = true;
        status.textContent = 'Загрузка фотографий…';
        const xhr = new XMLHttpRequest();
        request = xhr;
        xhr.open('POST', ajax_object.ajax_url, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function () {
            if (xhr.status < 200 || xhr.status >= 300) {
                loading = false; status.textContent = 'Не удалось загрузить фотографии.'; return;
            }
            const holder = document.createElement('div');
            holder.innerHTML = xhr.responseText;
            const items = Array.from(holder.querySelectorAll('.photo-item'));
            if (!append) {
                if (masonry) masonry.destroy();
                masonry = null; container.innerHTML = '';
            }
            items.forEach(function (item) { container.appendChild(item); });
            page = nextPage;
            hasMore = items.length >= Number(ajax_object.per_page || 6);
            if (items.length) layout();
            if (!items.length && !append) container.innerHTML = '<p class="gallery-empty">Фотографии не найдены.</p>';
            updateUrl();
            status.textContent = hasMore ? '' : (items.length || append ? 'Все фотографии загружены.' : '');
            loading = false;
        };
        xhr.onerror = function () { loading = false; status.textContent = 'Не удалось загрузить фотографии.'; };
        xhr.send(new URLSearchParams({ action: 'filter_photos', category: category.value, tag: tag.value, page: String(nextPage), nonce: ajax_object.nonce }).toString());
    }

    function reload() {
        if (request && loading) { request.abort(); loading = false; }
        page = 1; hasMore = true; load(1, false);
    }
    category.addEventListener('change', reload);
    tag.addEventListener('change', reload);
    reset.addEventListener('click', function () { category.value = ''; tag.value = ''; reload(); });
    new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting && hasMore && !loading) load(page + 1, true);
    }, { rootMargin: '600px 0px' }).observe(trigger);

    function closeLightbox() {
        lightbox.hidden = true;
        lightbox.querySelector('.gallery-lightbox-image').src = '';
        document.body.classList.remove('gallery-lightbox-open');
        if (lastFocused) lastFocused.focus();
    }
    container.addEventListener('click', function (event) {
        const button = event.target.closest('.gallery-photo-button');
        if (!button) return;
        const image = lightbox.querySelector('.gallery-lightbox-image');
        lastFocused = button; image.src = button.dataset.full; image.alt = button.dataset.alt || '';
        lightbox.hidden = false; document.body.classList.add('gallery-lightbox-open');
        lightbox.querySelector('.gallery-lightbox-close').focus();
    });
    lightbox.addEventListener('click', function (event) {
        if (event.target === lightbox || event.target.closest('.gallery-lightbox-close')) closeLightbox();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !lightbox.hidden) closeLightbox();
    });
    layout();
});
