(function () {
  'use strict';

  const header = document.querySelector('.site-header');
  const menuToggle = document.querySelector('.menu-toggle');
  if (header && menuToggle) {
    menuToggle.addEventListener('click', function () {
      const open = header.classList.toggle('menu-open');
      menuToggle.setAttribute('aria-expanded', String(open));
    });
  }

  document.querySelectorAll('.variations_form select').forEach(function (select) {
    const cell = select.closest('.value');
    if (!cell || select.options.length < 2 || cell.querySelector('.variation-swatches')) return;
    const swatches = document.createElement('div');
    swatches.className = 'variation-swatches';
    swatches.setAttribute('role', 'group');
    swatches.setAttribute('aria-label', select.getAttribute('aria-label') || select.id || 'Варианты');
    Array.from(select.options).forEach(function (option) {
      if (!option.value) return;
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'variation-swatch';
      button.dataset.value = option.value;
      button.textContent = option.textContent;
      button.disabled = option.disabled;
      button.addEventListener('click', function () {
        select.value = option.value;
        select.dispatchEvent(new Event('change', { bubbles: true }));
      });
      swatches.appendChild(button);
    });
    cell.classList.add('has-swatches');
    cell.insertBefore(swatches, cell.querySelector('.reset_variations'));
    function syncSwatches() {
      swatches.querySelectorAll('.variation-swatch').forEach(function (button) {
        const active = button.dataset.value === select.value;
        button.classList.toggle('active', active);
        button.setAttribute('aria-pressed', String(active));
      });
    }
    select.addEventListener('change', syncSwatches);
    syncSwatches();
  });

  const gallery = document.querySelector('[data-gallery]');
  const lightbox = document.querySelector('[data-lightbox]');
  if (!gallery || !lightbox || typeof renataTheme === 'undefined') return;

  const grid = gallery.querySelector('[data-gallery-grid]');
  const sentinel = gallery.querySelector('[data-gallery-sentinel]');
  const status = gallery.querySelector('[data-gallery-status]');
  const image = lightbox.querySelector('[data-lightbox-image]');
  const caption = lightbox.querySelector('[data-lightbox-caption]');
  let page = 1;
  let tag = Number((gallery.querySelector('[data-gallery-tag].active') || {}).dataset?.galleryTag || 0);
  let loading = false;
  let hasMore = grid.children.length >= Number(renataTheme.perPage || 8);
  let activeIndex = 0;
  let lastFocused = null;

  function buttons() {
    return Array.from(grid.querySelectorAll('.gallery-photo-button'));
  }

  function updateUrl() {
    const url = new URL(window.location.href);
    tag ? url.searchParams.set('tag', String(tag)) : url.searchParams.delete('tag');
    page > 1 ? url.searchParams.set('gallery_page', String(page)) : url.searchParams.delete('gallery_page');
    history.replaceState({}, '', url);
  }

  async function load(nextPage, append) {
    if (loading) return;
    loading = true;
    status.textContent = 'Загрузка фотографий…';
    const body = new URLSearchParams({ action: 'renata_gallery', nonce: renataTheme.nonce, page: String(nextPage), tag: String(tag) });
    try {
      const response = await fetch(renataTheme.ajaxUrl, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: body.toString() });
      const payload = await response.json();
      if (!payload.success) throw new Error('Request failed');
      if (!append) grid.innerHTML = '';
      grid.insertAdjacentHTML('beforeend', payload.data.html);
      page = nextPage;
      hasMore = Boolean(payload.data.hasMore);
      status.textContent = hasMore ? '' : (grid.children.length ? 'Все фотографии загружены.' : 'Фотографии не найдены.');
      updateUrl();
    } catch (error) {
      status.textContent = 'Не удалось загрузить фотографии.';
    } finally {
      loading = false;
    }
  }

  gallery.querySelectorAll('[data-gallery-tag]').forEach(function (control) {
    control.addEventListener('click', function () {
      gallery.querySelectorAll('[data-gallery-tag]').forEach(function (item) { item.classList.remove('active'); });
      control.classList.add('active');
      tag = Number(control.dataset.galleryTag || 0);
      page = 1;
      hasMore = true;
      load(1, false);
    });
  });

  if ('IntersectionObserver' in window && sentinel) {
    new IntersectionObserver(function (entries) {
      if (entries[0].isIntersecting && hasMore && !loading) load(page + 1, true);
    }, { rootMargin: '500px 0px' }).observe(sentinel);
  }

  function show(index) {
    const items = buttons();
    if (!items.length) return;
    activeIndex = (index + items.length) % items.length;
    const button = items[activeIndex];
    image.src = button.dataset.full || '';
    image.alt = button.dataset.alt || '';
    caption.textContent = button.dataset.alt || '';
  }

  function close() {
    lightbox.hidden = true;
    image.src = '';
    document.body.classList.remove('lightbox-open');
    if (lastFocused) lastFocused.focus();
  }

  grid.addEventListener('click', function (event) {
    const button = event.target.closest('.gallery-photo-button');
    if (!button) return;
    lastFocused = button;
    lightbox.hidden = false;
    document.body.classList.add('lightbox-open');
    show(buttons().indexOf(button));
    lightbox.querySelector('[data-lightbox-close]').focus();
  });

  lightbox.querySelector('[data-lightbox-close]').addEventListener('click', close);
  lightbox.querySelector('[data-lightbox-prev]').addEventListener('click', function () { show(activeIndex - 1); });
  lightbox.querySelector('[data-lightbox-next]').addEventListener('click', function () { show(activeIndex + 1); });
  lightbox.addEventListener('click', function (event) { if (event.target === lightbox) close(); });
  document.addEventListener('keydown', function (event) {
    if (lightbox.hidden) return;
    if (event.key === 'Escape') close();
    if (event.key === 'ArrowLeft') show(activeIndex - 1);
    if (event.key === 'ArrowRight') show(activeIndex + 1);
  });
})();
