{{-- Create Menu Modal --}}
<div class="modal-overlay" id="create-menu-overlay" onclick="closeCreateMenu()"></div>
<div class="bottom-sheet menu-form-sheet" id="create-menu-sheet">
  <div class="sheet-handle"></div>
  <div class="sheet-header">
    <h2 class="sheet-title">Add Menu Item</h2>
    <button type="button" class="sheet-close" onclick="closeCreateMenu()"><i class="ri-close-line"></i></button>
  </div>
  <div class="sheet-body">
    <form id="create-menu-form" class="menu-form" enctype="multipart/form-data">
      <div class="form-field">
        <label class="form-label">Item Image</label>
        <div class="img-upload" id="create-img-preview">
          <input type="file" name="image" id="create-menu-image" accept="image/*" required>
          <i class="ri-upload-cloud-2-line"></i>
          <span>Tap to upload image</span>
        </div>
      </div>

      <div class="form-field">
        <label class="form-label" for="create-menu-title">Item Name</label>
        <div class="form-input-wrap">
          <span class="form-input-icon"><i class="ri-restaurant-line"></i></span>
          <input class="form-input" id="create-menu-title" name="title" type="text" placeholder="e.g. Beef Biriyani" required>
        </div>
      </div>

      <div class="form-field">
        <label class="form-label" for="create-menu-subtitle">Description</label>
        <div class="form-input-wrap">
          <span class="form-input-icon"><i class="ri-text"></i></span>
          <input class="form-input" id="create-menu-subtitle" name="subtitle" type="text" placeholder="e.g. Special recipe, full plate">
        </div>
      </div>

      <div class="form-field">
        <label class="form-label" for="create-menu-price">Price (৳)</label>
        <div class="form-input-wrap">
          <span class="form-input-icon"><i class="ri-money-dollar-circle-line"></i></span>
          <input class="form-input" id="create-menu-price" name="price" type="number" min="0" step="1" placeholder="e.g. 180" required>
        </div>
      </div>

      <div class="form-field">
        <label class="form-label" for="create-menu-short-order">Short Order</label>
        <div class="form-input-wrap">
          <span class="form-input-icon"><i class="ri-sort-number-asc"></i></span>
          <input class="form-input" id="create-menu-short-order" name="short_order" type="number" min="0" step="1" value="0" placeholder="e.g. 1">
        </div>
      </div>

      <div class="form-field">
        <label class="form-label">Status</label>
        <div class="form-status-row">
          <span class="form-status-text" id="create-status-label">Available</span>
          <label class="toggle-switch form-status-toggle" title="Status">
            <input type="checkbox" id="create-menu-status" name="status" value="1" checked onchange="syncStatusLabel(this, 'create-status-label')">
            <div class="toggle-track"></div>
            <div class="toggle-thumb"></div>
          </label>
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-full menu-form-submit" id="create-menu-btn">
        <i class="ri-save-line"></i> Save Item
      </button>
    </form>
  </div>
</div>

@push('scripts')
<script>
  function openCreateMenu() {
    document.getElementById('create-menu-form').reset();
    document.getElementById('create-menu-status').checked = true;
    syncStatusLabel(document.getElementById('create-menu-status'), 'create-status-label');
    resetImgPreview('create-img-preview');
    document.getElementById('create-menu-overlay').classList.add('open');
    document.getElementById('create-menu-sheet').classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeCreateMenu() {
    document.getElementById('create-menu-overlay').classList.remove('open');
    document.getElementById('create-menu-sheet').classList.remove('open');
    document.body.style.overflow = '';
  }

  function syncStatusLabel(el, labelId) {
    const label = document.getElementById(labelId);
    if (!label || !el) return;
    label.textContent = el.checked ? 'Available' : 'Unavailable';
    label.classList.toggle('is-off', !el.checked);
  }

  function resetImgPreview(wrapId) {
    const wrap = document.getElementById(wrapId);
    if (!wrap) return;
    wrap.style.backgroundImage = '';
    wrap.classList.remove('has-preview');
  }

  function previewImage(input, wrapId) {
    const wrap = document.getElementById(wrapId);
    if (!input.files || !input.files[0] || !wrap) return;
    const url = URL.createObjectURL(input.files[0]);
    wrap.style.backgroundImage = 'url(' + url + ')';
    wrap.classList.add('has-preview');
  }

  document.getElementById('create-menu-image').addEventListener('change', function () {
    previewImage(this, 'create-img-preview');
  });

  document.getElementById('create-menu-form').addEventListener('submit', function (e) {
    e.preventDefault();

    const btn = document.getElementById('create-menu-btn');
    btn.disabled = true;

    const formData = new FormData(this);
    formData.set('status', document.getElementById('create-menu-status').checked ? '1' : '0');

    axios.post('{{ route('admin.menu.store') }}', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })
    .then(function (res) {
      showToast(res.data.message || 'Menu created', 'success');
      closeCreateMenu();
      loadMenus();
    })
    .catch(function (err) {
      const data = err.response?.data;
      console.error('Menu store error:', typeof data === 'object' ? data : (data || err.message));
      const msg = (typeof data === 'object' && data?.message)
        || data?.errors?.image?.[0]
        || data?.errors?.title?.[0]
        || data?.errors?.price?.[0]
        || (typeof data === 'string' ? 'Server error — check console' : null)
        || 'Create failed';
      showToast(msg, 'error');
    })
    .finally(function () {
      btn.disabled = false;
    });
  });
</script>
@endpush
