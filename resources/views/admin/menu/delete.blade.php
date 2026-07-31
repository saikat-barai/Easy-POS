{{-- Delete Menu Modal --}}
<div class="modal-overlay" id="delete-menu-overlay" onclick="closeDeleteMenu()"></div>
<div class="bottom-sheet delete-sheet" id="delete-menu-sheet">
  <div class="sheet-handle"></div>
  <div class="sheet-header">
    <h2 class="sheet-title">Delete Menu</h2>
    <button type="button" class="sheet-close" onclick="closeDeleteMenu()"><i class="ri-close-line"></i></button>
  </div>
  <div class="sheet-body">
    <p class="delete-confirm-text">
      Delete <strong id="delete-menu-name">this item</strong>? This cannot be undone.
    </p>
    <input type="hidden" id="delete-menu-id">
    <div class="delete-actions">
      <button type="button" class="btn btn-outline" onclick="closeDeleteMenu()">Cancel</button>
      <button type="button" class="btn btn-danger" id="delete-menu-btn" onclick="confirmDeleteMenu()">
        <i class="ri-delete-bin-line"></i> Delete
      </button>
    </div>
  </div>
</div>

@push('scripts')
<script>
  function openDeleteMenu(id, title) {
    document.getElementById('delete-menu-id').value = id;
    document.getElementById('delete-menu-name').textContent = title || 'this item';
    document.getElementById('delete-menu-overlay').classList.add('open');
    document.getElementById('delete-menu-sheet').classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeDeleteMenu() {
    document.getElementById('delete-menu-overlay').classList.remove('open');
    document.getElementById('delete-menu-sheet').classList.remove('open');
    document.body.style.overflow = '';
  }

  function confirmDeleteMenu() {
    const id = document.getElementById('delete-menu-id').value;
    const btn = document.getElementById('delete-menu-btn');
    btn.disabled = true;

    axios.post('/menu/delete/' + id)
      .then(function (res) {
        showToast(res.data.message || 'Menu deleted', 'success');
        closeDeleteMenu();
        loadMenus();
      })
      .catch(function (err) {
        showToast(err.response?.data?.message || 'Delete failed', 'error');
      })
      .finally(function () {
        btn.disabled = false;
      });
  }
</script>
@endpush
