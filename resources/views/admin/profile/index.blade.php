@extends('admin.master')
@section('title', 'Profile')

@section('content')

  <section class="page-section active" id="section-profile">

    <div class="section-header section-header--page">
      <div class="section-title">My <span>Profile</span></div>
    </div>

    <div class="profile-page">

      <div class="profile-card">
        <div class="profile-card-title">
          <i class="ri-user-settings-line"></i> Update Profile
        </div>

        <form id="profile-update-form" class="menu-form" enctype="multipart/form-data">
          <div class="form-field profile-avatar-field">
            <label class="form-label">Profile Image</label>
            <div class="profile-avatar-upload {{ $user->image ? 'has-image' : '' }}" id="profile-img-preview">
              <input type="file" name="image" id="profile-image" accept="image/*">
              <img src="{{ $user->image ? asset('admin/images/'.$user->image) : '' }}"
                   alt="" id="profile-img-el" class="profile-avatar-img">
              <div class="profile-avatar-fallback" id="profile-img-fallback">
                {{ strtoupper(\Illuminate\Support\Str::substr($user->name ?: 'A', 0, 1)) }}
              </div>
              <div class="profile-avatar-hint"><i class="ri-camera-line"></i> Change</div>
            </div>
          </div>

          <div class="form-field">
            <label class="form-label" for="profile-email">Email</label>
            <div class="form-input-wrap">
              <span class="form-input-icon"><i class="ri-mail-line"></i></span>
              <input class="form-input" id="profile-email" name="email" type="email"
                     value="{{ old('email', $user->email) }}" placeholder="name@example.com">
            </div>
          </div>

          <div class="form-field">
            <label class="form-label" for="profile-phone">Number</label>
            <div class="form-input-wrap">
              <span class="form-input-icon"><i class="ri-phone-line"></i></span>
              <input class="form-input" id="profile-phone" name="phone" type="text"
                     value="{{ old('phone', $user->phone) }}" placeholder="01XXXXXXXXX" required>
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-full" id="profile-update-btn">
            <i class="ri-save-line"></i> Update Profile
          </button>
        </form>
      </div>

      <div class="profile-card">
        <div class="profile-card-title">
          <i class="ri-lock-password-line"></i> Change Password
        </div>

        <form id="profile-password-form" class="menu-form">
          <div class="form-field">
            <label class="form-label" for="old-password">Old Password</label>
            <div class="form-input-wrap">
              <span class="form-input-icon"><i class="ri-lock-line"></i></span>
              <input class="form-input form-input--pass" id="old-password" name="old_password" type="password"
                     placeholder="Current password" required autocomplete="current-password">
              <button type="button" class="form-pass-toggle" onclick="togglePassField('old-password', 'old-pass-icon')" aria-label="Show password">
                <i class="ri-eye-line" id="old-pass-icon"></i>
              </button>
            </div>
          </div>

          <div class="form-field">
            <label class="form-label" for="new-password">New Password</label>
            <div class="form-input-wrap">
              <span class="form-input-icon"><i class="ri-lock-2-line"></i></span>
              <input class="form-input form-input--pass" id="new-password" name="new_password" type="password"
                     placeholder="New password (min 6)" required minlength="6" autocomplete="new-password">
              <button type="button" class="form-pass-toggle" onclick="togglePassField('new-password', 'new-pass-icon')" aria-label="Show password">
                <i class="ri-eye-line" id="new-pass-icon"></i>
              </button>
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-full" id="profile-password-btn">
            <i class="ri-key-2-line"></i> Change Password
          </button>
        </form>
      </div>

    </div>

  </section>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
  axios.defaults.headers.common['Accept'] = 'application/json';

  function togglePassField(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!input || !icon) return;
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    icon.className = show ? 'ri-eye-off-line' : 'ri-eye-line';
  }

  function showProfileImage(url) {
    const wrap = document.getElementById('profile-img-preview');
    const img = document.getElementById('profile-img-el');
    if (!wrap || !img || !url) return;
    img.src = url;
    wrap.classList.add('has-image');
  }

  document.getElementById('profile-image').addEventListener('change', function () {
    const file = this.files && this.files[0];
    if (!file) return;
    showProfileImage(URL.createObjectURL(file));
  });

  document.getElementById('profile-update-form').addEventListener('submit', function (e) {
    e.preventDefault();
    const btn = document.getElementById('profile-update-btn');
    btn.disabled = true;

    const fd = new FormData(this);
    axios.post('{{ route('admin.profile.update') }}', fd)
      .then(function (res) {
        showToast(res.data.message || 'Profile updated', 'success');
        if (res.data.data && res.data.data.image) {
          showProfileImage(res.data.data.image);
          document.querySelectorAll('.avatar-btn, .profile-menu-avatar, .sidebar-admin-avatar').forEach(function (el) {
            el.style.backgroundImage = 'url(' + res.data.data.image + ')';
            el.style.backgroundSize = 'cover';
            el.style.backgroundPosition = 'center';
            el.textContent = '';
          });
        }
      })
      .catch(function (err) {
        const msg = err.response?.data?.message
          || err.response?.data?.errors?.phone?.[0]
          || err.response?.data?.errors?.email?.[0]
          || err.response?.data?.errors?.image?.[0]
          || 'Update failed';
        showToast(msg, 'error');
      })
      .finally(function () {
        btn.disabled = false;
      });
  });

  document.getElementById('profile-password-form').addEventListener('submit', function (e) {
    e.preventDefault();
    const btn = document.getElementById('profile-password-btn');
    btn.disabled = true;

    axios.post('{{ route('admin.profile.password') }}', {
      old_password: document.getElementById('old-password').value,
      new_password: document.getElementById('new-password').value,
    })
      .then(function (res) {
        showToast(res.data.message || 'Password changed', 'success');
        document.getElementById('profile-password-form').reset();
      })
      .catch(function (err) {
        const msg = err.response?.data?.message
          || err.response?.data?.errors?.old_password?.[0]
          || err.response?.data?.errors?.new_password?.[0]
          || 'Password change failed';
        showToast(msg, 'error');
      })
      .finally(function () {
        btn.disabled = false;
      });
  });
</script>
@endpush
