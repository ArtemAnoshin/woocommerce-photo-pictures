document.addEventListener('DOMContentLoaded', function () {
    const container = document.querySelector('.grid');
    let msnry;

    // Инициализация Masonry
    function initMasonry() {
        if (msnry) {
            msnry.destroy();
        }

        msnry = new Masonry(container, {
            itemSelector: '.photo-item',
            columnWidth: '.photo-item',
            percentPosition: true
        });

        imagesLoaded(container, function () {
            msnry.layout();
        });
    }

    initMasonry();

    // Обработчик кликов по кнопкам фильтра
    document.querySelectorAll('.js-filter-item').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.js-filter-item').forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            const taxonomy = this.getAttribute('data-taxonomy');
            const termId = this.getAttribute('data-category');
            const postType = this.getAttribute('data-posttype');

            // Сброс
            if (this.id === 'gallery-ajax-filter-reset') {
                loadPhotos('', '', postType);
                return;
            }

            loadPhotos(taxonomy, termId, postType);
        });
    });

    function loadPhotos(taxonomy = '', termId = '', postType = 'photo') {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', ajax_object.ajax_url, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onload = function () {
            if (xhr.status === 200) {
                container.innerHTML = xhr.responseText;
                initMasonry();
            }
        };

        xhr.send(`action=filter_photos&taxonomy=${taxonomy}&term_id=${termId}&post_type=${postType}&nonce=${ajax_object.nonce}`);
    }
});