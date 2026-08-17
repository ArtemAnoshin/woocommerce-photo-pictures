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

    // Функция загрузки фото
    function loadPhotos(category = '', tag = '') {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', ajax_object.ajax_url, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onload = function () {
            if (xhr.status === 200) {
                container.innerHTML = xhr.responseText;
                initMasonry();
            }
        };

        xhr.send(`action=filter_photos&category=${category}&tag=${tag}&nonce=${ajax_object.nonce}`);
    }

    // Обработчики селектов
    document.getElementById('filter-category').addEventListener('change', function () {
        const category = this.value;
        const tag = document.getElementById('filter-tag').value;
        loadPhotos(category, tag);
    });

    document.getElementById('filter-tag').addEventListener('change', function () {
        const tag = this.value;
        const category = document.getElementById('filter-category').value;
        loadPhotos(category, tag);
    });

    // Кнопка сброса
    document.getElementById('gallery-ajax-filter-reset').addEventListener('click', function () {
        document.getElementById('filter-category').value = '';
        document.getElementById('filter-tag').value = '';
        loadPhotos();
    });
});