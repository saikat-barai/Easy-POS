@extends('admin.master')
@section('title', 'POS')

@section('content')

  <section class="page-section active" id="section-pos">

    <div class="pos-menu-col">

      <div class="pos-search">
        <i class="ri-search-line pos-search-icon"></i>
        <input type="search" id="pos-search-input" placeholder="Search menu items..." oninput="posSearch(this.value)" autocomplete="off">
      </div>

      <div class="cat-pills">
        <button type="button" class="cat-pill active" data-filter="all">All</button>
        <button type="button" class="cat-pill" data-filter="available">Available</button>
      </div>

      <div class="menu-manage-grid pos-menu-grid" id="pos-menu-grid">
        <div class="menu-empty">Loading menus...</div>
      </div>

    </div>

    <div class="pos-cart-col">
      <div class="desktop-cart-panel">
        <div class="desktop-cart-header">
          <div class="desktop-cart-title">
            <i class="ri-shopping-cart-2-line"></i> Current Order
            <span class="desktop-cart-count" id="desktop-cart-count">0</span>
          </div>
          <button type="button" class="desktop-cart-clear" onclick="clearCart()">Clear</button>
        </div>
        <div class="desktop-cart-body" id="desktop-cart-body">
          <div class="desktop-cart-empty">
            <i class="ri-shopping-cart-line"></i>
            <div>No items selected.<br>Tap a menu item to add.</div>
          </div>
        </div>
        <div class="desktop-cart-footer" id="desktop-cart-footer" style="display:none"></div>
      </div>
    </div>

  </section>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
  axios.defaults.headers.common['Accept'] = 'application/json';

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function renderPosCards(filter) {
    filter = filter || 'all';
    const grid = document.getElementById('pos-menu-grid');
    if (!grid) return;

    const items = filter === 'all'
      ? menuItems
      : menuItems.filter(function (i) { return i.status === 'available'; });

    if (!items.length) {
      grid.innerHTML = '<div class="menu-empty">No menu items found.</div>';
      return;
    }

    grid.innerHTML = items.map(function (item) {
      const img = item.image
        ? '<img class="menu-manage-img" src="' + item.image + '" alt="" loading="lazy">'
        : '<div class="menu-manage-img-ph"><i class="ri-restaurant-line"></i></div>';
      const selected = cart[item.id] ? 'selected' : '';
      const unavailable = item.status !== 'available' ? 'is-unavailable' : '';
      return `
        <div class="menu-manage-card ${selected} ${unavailable}"
             id="menu-card-${item.id}"
             data-id="${item.id}"
             data-name="${escapeHtml(item.name)}"
             data-sub="${escapeHtml(item.sub || '')}"
             onclick="toggleMenuItem(${item.id})">
          <div class="menu-manage-media">${img}</div>
          <div class="menu-manage-content">
            <div class="menu-manage-body">
              <div class="menu-manage-name">${escapeHtml(item.name)}</div>
              <div class="menu-manage-sub">${escapeHtml(item.sub || '')}</div>
              <div class="menu-manage-price">৳ ${Number(item.price).toFixed(0)}</div>
            </div>
          </div>
        </div>
      `;
    }).join('');
  }

  function loadPosMenus() {
    const grid = document.getElementById('pos-menu-grid');
    axios.get('{{ route('admin.menu.list') }}')
      .then(function (res) {
        const menus = res.data.data || [];
        menuItems.length = 0;
        menus.forEach(function (m) {
          menuItems.push({
            id: m.id,
            name: m.title,
            sub: m.subtitle || '',
            price: Number(m.price),
            status: m.status ? 'available' : 'unavailable',
            emoji: '🍽️',
            image: m.image,
          });
        });
        renderPosCards('all');
      })
      .catch(function () {
        grid.innerHTML = '<div class="menu-empty">Failed to load menus.</div>';
        showToast('Failed to load menus', 'error');
      });
  }

  document.addEventListener('DOMContentLoaded', function () {
    loadPosMenus();

    document.querySelectorAll('.cat-pill').forEach(function (pill) {
      pill.addEventListener('click', function () {
        document.querySelectorAll('.cat-pill').forEach(function (p) { p.classList.remove('active'); });
        pill.classList.add('active');
        renderPosCards(pill.dataset.filter);
        const q = document.getElementById('pos-search-input');
        if (q && q.value) posSearch(q.value);
      });
    });
  });
</script>
@endpush
