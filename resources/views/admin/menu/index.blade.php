@extends('admin.master')
@section('title', 'Menu Items')

@section('content')

  <section class="page-section active" id="section-menu">

    <div class="section-header section-header--page">
      <div class="section-title">Menu <span>Items</span></div>
      <button type="button" class="section-action" onclick="openCreateMenu()">
        <i class="ri-add-line"></i> Add New
      </button>
    </div>

    <div class="menu-manage-grid" id="menu-manage-grid">
      <div class="menu-empty" id="menu-loading">Loading menus...</div>
    </div>

  </section>

@endsection

@push('modals')
  @include('admin.menu.create')
  @include('admin.menu.edit')
  @include('admin.menu.delete')
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
  axios.defaults.headers.common['Accept'] = 'application/json';

  let menuCache = [];

  function loadMenus() {
    const grid = document.getElementById('menu-manage-grid');
    axios.get('{{ route('admin.menu.list') }}')
      .then(function (res) {
        menuCache = res.data.data || [];
        if (!menuCache.length) {
          grid.innerHTML = '<div class="menu-empty">No menu items yet. Click Add New.</div>';
          return;
        }
        grid.innerHTML = menuCache.map(function (item) {
          const img = item.image
            ? '<img class="menu-manage-img" src="' + item.image + '" alt="" loading="lazy">'
            : '<div class="menu-manage-img-ph"><i class="ri-restaurant-line"></i></div>';
          return `
            <div class="menu-manage-card ${item.status ? '' : 'is-unavailable'}">
              <div class="menu-manage-media">${img}</div>
              <div class="menu-manage-content">
                <div class="menu-manage-body">
                  <div class="menu-manage-name">${escapeHtml(item.title)}</div>
                  <div class="menu-manage-sub">${escapeHtml(item.subtitle || '')}</div>
                  <div class="menu-manage-price">৳ ${Number(item.price).toFixed(0)}</div>
                </div>
                <div class="menu-manage-footer">
                  <label class="toggle-switch" title="${item.status ? 'Available' : 'Unavailable'}">
                    <input type="checkbox" ${item.status ? 'checked' : ''} onchange="toggleMenuStatus(${item.id}, this)">
                    <div class="toggle-track"></div>
                    <div class="toggle-thumb"></div>
                  </label>
                  <div class="menu-manage-actions">
                    <button type="button" class="manage-edit-btn" onclick="openEditMenuById(${item.id})" title="Edit">
                      <i class="ri-edit-line"></i>
                    </button>
                    <button type="button" class="manage-edit-btn manage-delete-btn" onclick="openDeleteMenuById(${item.id})" title="Delete">
                      <i class="ri-delete-bin-line"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          `;
        }).join('');
      })
      .catch(function () {
        grid.innerHTML = '<div class="menu-empty">Failed to load menus.</div>';
        showToast('Failed to load menus', 'error');
      });
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function openEditMenuById(id) {
    const item = menuCache.find(function (m) { return m.id === id; });
    if (item) openEditMenu(item);
  }

  function openDeleteMenuById(id) {
    const item = menuCache.find(function (m) { return m.id === id; });
    if (item) openDeleteMenu(item.id, item.title);
  }

  function toggleMenuStatus(id, cb) {
    axios.post('/menu/status/' + id)
      .then(function (res) {
        showToast(res.data.message || 'Status updated', 'success');
        loadMenus();
      })
      .catch(function (err) {
        cb.checked = !cb.checked;
        showToast(err.response?.data?.message || 'Status update failed', 'error');
      });
  }

  document.addEventListener('DOMContentLoaded', loadMenus);
</script>
@endpush
