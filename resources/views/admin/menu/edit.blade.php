{{-- Edit Menu Modal --}}
<div class="modal-overlay" id="edit-menu-overlay" onclick="closeEditMenu()"></div>
<div class="bottom-sheet menu-form-sheet" id="edit-menu-sheet">
  <div class="sheet-handle"></div>
  <div class="sheet-header">
    <h2 class="sheet-title">Edit Menu Item</h2>
    <button type="button" class="sheet-close" onclick="closeEditMenu()"><i class="ri-close-line"></i></button>
  </div>
  <div class="sheet-body">
    <form id="edit-menu-form" class="menu-form" enctype="multipart/form-data">
      <input type="hidden" id="edit-menu-id" name="id">

      <div class="form-field">
        <label class="form-label">Item Image</label>
        <div class="img-upload" id="edit-img-preview">
          <input type="file" name="image" id="edit-menu-image" accept="image/*">
          <i class="ri-upload-cloud-2-line"></i>
          <span>Tap to change image</span>
        </div>
      </div>

      <div class="form-field">
        <label class="form-label" for="edit-menu-title">Item Name</label>
        <div class="form-input-wrap">
          <span class="form-input-icon"><i class="ri-restaurant-line"></i></span>
          <input class="form-input" id="edit-menu-title" name="title" type="text" placeholder="e.g. Beef Biriyani" required>
        </div>
      </div>

      <div class="form-field">
        <label class="form-label" for="edit-menu-subtitle">Description</label>
        <div class="form-input-wrap">
          <span class="form-input-icon"><i class="ri-text"></i></span>
          <input class="form-input" id="edit-menu-subtitle" name="subtitle" type="text" placeholder="e.g. Special recipe, full plate">
        </div>
      </div>

      <div class="form-field">
        <label class="form-label" for="edit-menu-price">Price (৳)</label>
        <div class="form-input-wrap">
          <span class="form-input-icon"><i class="ri-money-dollar-circle-line"></i></span>
          <input class="form-input" id="edit-menu-price" name="price" type="number" min="0" step="1" placeholder="e.g. 180" required>
        </div>
      </div>

      <div class="form-field">
        <label class="form-label" for="edit-menu-short-order">Short Order</label>
        <div class="form-input-wrap">
          <span class="form-input-icon"><i class="ri-sort-number-asc"></i></span>
          <input class="form-input" id="edit-menu-short-order" name="short_order" type="number" min="0" step="1" value="0" placeholder="e.g. 1">
        </div>
      </div>

      <div class="form-field">
        <label class="form-label">Status</label>
        <div class="form-status-row">
          <span class="form-status-text" id="edit-status-label">Available</span>
          <label class="toggle-switch form-status-toggle" title="Status">
            <input type="checkbox" id="edit-menu-status" name="status" value="1" checked onchange="syncStatusLabel(this, 'edit-status-label')">
            <div class="toggle-track"></div>
            <div class="toggle-thumb"></div>
          </label>
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-full menu-form-submit" id="edit-menu-btn">
        <i class="ri-save-line"></i> Update Item
      </button>
    </form>
  </div>
</div>

@push('scripts')
<script>
  function openEditMenu(item) {
    document.getElementById('edit-menu-id').value = item.id;
    document.getElementById('edit-menu-title').value = item.title || '';
    document.getElementById('edit-menu-subtitle').value = item.subtitle || '';
    document.getElementById('edit-menu-price').value = Number(item.price || 0);
    document.getElementById('edit-menu-short-order').value = Number(item.short_order || 0);
    document.getElementById('edit-menu-status').checked = !!item.status;
    syncStatusLabel(document.getElementById('edit-menu-status'), 'edit-status-label');
    document.getElementById('edit-menu-image').value = '';

    const wrap = document.getElementById('edit-img-preview');
    if (item.image) {
      wrap.style.backgroundImage = 'url(' + item.image + ')';
      wrap.classList.add('has-preview');
    } else {
      resetImgPreview('edit-img-preview');
    }

    document.getElementById('edit-menu-overlay').classList.add('open');
    document.getElementById('edit-menu-sheet').classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeEditMenu() {
    document.getElementById('edit-menu-overlay').classList.remove('open');
    document.getElementById('edit-menu-sheet').classList.remove('open');
    document.body.style.overflow = '';
  }

  document.getElementById('edit-menu-image').addEventListener('change', function () {
    previewImage(this, 'edit-img-preview');
  });

  document.getElementById('edit-menu-form').addEventListener('submit', function (e) {
    e.preventDefault();

    const id = document.getElementById('edit-menu-id').value;
    const btn = document.getElementById('edit-menu-btn');
    btn.disabled = true;

    const formData = new FormData(this);
    formData.set('status', document.getElementById('edit-menu-status').checked ? '1' : '0');

    axios.post('/menu/update/' + id, formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })
    .then(function (res) {
      showToast(res.data.message || 'Menu updated', 'success');
      closeEditMenu();
      loadMenus();
    })
    .catch(function (err) {
      const msg = err.response?.data?.message
        || err.response?.data?.errors?.image?.[0]
        || err.response?.data?.errors?.title?.[0]
        || err.response?.data?.errors?.price?.[0]
        || 'Update failed';
      showToast(msg, 'error');
    })
    .finally(function () {
      btn.disabled = false;
    });
  });
</script>
@endpush
