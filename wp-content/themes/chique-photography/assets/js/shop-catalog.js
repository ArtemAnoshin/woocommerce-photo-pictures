document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('photo-shop-filters');
    const products = document.querySelector('ul.products');
    const state = document.getElementById('photo-shop-state');
    const trigger = document.getElementById('photo-shop-load-trigger');
    const status = document.getElementById('photo-shop-status');
    if (!form || !products || !state || !trigger || !status) return;

    let page = parseInt(state.dataset.page, 10) || 1;
    let loading = false;
    let hasMore = products.querySelectorAll(':scope > li.product').length >= Number(shopCatalog.perPage || 9);

    function formValues() {
        const values = {};
        new FormData(form).forEach(function (value, key) { values[key] = value; });
        return values;
    }

    function updateUrl() {
        const url = new URL(window.location.href);
        ['shop_tag', 'shop_size', 'min_price', 'max_price', 'orderby'].forEach(function (key) {
            const value = form.elements[key] ? form.elements[key].value : '';
            value && !(key === 'orderby' && value === 'date') ? url.searchParams.set(key, value) : url.searchParams.delete(key);
        });
        page > 1 ? url.searchParams.set('shop_page', page) : url.searchParams.delete('shop_page');
        history.replaceState({}, '', url.toString());
    }

    function load(nextPage, append) {
        if (loading) return;
        loading = true;
        products.classList.add('is-loading');
        status.textContent = 'Загрузка работ…';
        const data = new URLSearchParams(Object.assign(formValues(), {
            action: 'chique_shop_load_more', nonce: shopCatalog.nonce, page: String(nextPage)
        }));
        fetch(shopCatalog.ajaxUrl, {
            method: 'POST', credentials: 'same-origin',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' }, body: data.toString()
        }).then(function (response) {
            if (!response.ok) throw new Error('Request failed');
            return response.json();
        }).then(function (result) {
            if (!result.success) throw new Error('Invalid response');
            const holder = document.createElement('ul');
            holder.innerHTML = result.data.html;
            const cards = Array.from(holder.children);
            if (!append) products.innerHTML = '';
            cards.forEach(function (card) { products.appendChild(card); });
            page = nextPage;
            hasMore = Boolean(result.data.hasMore);
            updateUrl();
            status.textContent = cards.length ? (hasMore ? '' : 'Все работы загружены.') : (append ? 'Все работы загружены.' : 'По выбранным параметрам ничего не найдено.');
        }).catch(function () {
            status.textContent = 'Не удалось загрузить товары. Попробуйте ещё раз.';
        }).finally(function () {
            loading = false;
            products.classList.remove('is-loading');
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault(); page = 1; hasMore = true; load(1, false);
    });
    form.querySelectorAll('select').forEach(function (select) {
        select.addEventListener('change', function () { page = 1; hasMore = true; load(1, false); });
    });
    new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting && hasMore && !loading) load(page + 1, true);
    }, { rootMargin: '700px 0px' }).observe(trigger);
});
