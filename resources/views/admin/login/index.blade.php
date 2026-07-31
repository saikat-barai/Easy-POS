<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta name="theme-color" content="#0d0f1a">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Login — Sumaiya Biriyani House</title>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('admin/assets/css/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/assets/css/login.css') }}">
</head>
<body class="login-page">

  <div class="login-wrap">
    <div class="login-card">

      <div class="login-brand">
        <img src="{{ asset('admin/assets/img/sumaiya-logo.png') }}" alt="সুমাইয়া বিরানী হাউজ" class="login-logo">
      </div>

      <div class="login-heading">
        <h1 class="login-title">Welcome back</h1>
        <p class="login-sub">Sign in to Admin POS</p>
      </div>

      <form id="login-form" class="login-form" novalidate>
        <div class="login-field">
          <label class="login-label" for="phone">Phone Number</label>
          <div class="login-input-wrap">
            <span class="login-input-icon"><i class="ri-phone-line"></i></span>
            <input
              class="login-input"
              id="phone"
              name="phone"
              type="tel"
              inputmode="numeric"
              autocomplete="tel"
              placeholder="01XXXXXXXXX"
            >
          </div>
          <div class="login-field-error" id="phone-error"></div>
        </div>

        <div class="login-field">
          <label class="login-label" for="password">Password</label>
          <div class="login-input-wrap">
            <span class="login-input-icon"><i class="ri-lock-2-line"></i></span>
            <input
              class="login-input"
              id="password"
              name="password"
              type="password"
              autocomplete="current-password"
              placeholder="Enter your password"
            >
            <button type="button" class="login-pass-toggle" onclick="togglePass()" aria-label="Show password">
              <i class="ri-eye-line" id="pass-icon"></i>
            </button>
          </div>
          <div class="login-field-error" id="password-error"></div>
        </div>

        <button type="submit" class="login-submit" id="login-btn">
          <i class="ri-login-box-line"></i>
          <span>Login</span>
        </button>
      </form>

    </div>
  </div>

  <div class="toast-container" id="toast-container"></div>

  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <script>
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
    axios.defaults.headers.common['Accept'] = 'application/json';

    function showToast(msg, type = 'success') {
      const box = document.getElementById('toast-container');
      if (!box) return;
      const t = document.createElement('div');
      t.className = `toast toast-${type}`;
      t.innerHTML = `<i class="ri-${type === 'success' ? 'checkbox-circle' : 'error-warning'}-line" style="color:var(--${type === 'success' ? 'success' : 'danger'});font-size:18px"></i>${msg}`;
      box.appendChild(t);
      setTimeout(() => {
        t.style.opacity = '0';
        t.style.transform = 'translateY(-10px)';
        t.style.transition = 'all .3s';
        setTimeout(() => t.remove(), 300);
      }, 2500);
    }

    function togglePass() {
      const input = document.getElementById('password');
      const icon  = document.getElementById('pass-icon');
      const show  = input.type === 'password';
      input.type = show ? 'text' : 'password';
      icon.className = show ? 'ri-eye-off-line' : 'ri-eye-line';
    }

    function clearErrors() {
      document.getElementById('phone-error').textContent = '';
      document.getElementById('password-error').textContent = '';
      document.getElementById('phone').classList.remove('is-invalid');
      document.getElementById('password').classList.remove('is-invalid');
    }

    function setError(field, msg) {
      document.getElementById(field + '-error').textContent = msg;
      document.getElementById(field).classList.add('is-invalid');
    }

    function validateForm() {
      clearErrors();
      const phone = document.getElementById('phone').value.trim();
      const password = document.getElementById('password').value;
      let ok = true;

      if (!phone) {
        setError('phone', 'Phone number required');
        ok = false;
      } else if (phone.length < 11) {
        setError('phone', 'Enter valid phone number');
        ok = false;
      }

      if (!password) {
        setError('password', 'Password required');
        ok = false;
      } else if (password.length < 4) {
        setError('password', 'Password too short');
        ok = false;
      }

      return ok;
    }

    document.getElementById('phone').addEventListener('input', function () {
      if (this.value.trim().length >= 11) {
        document.getElementById('phone-error').textContent = '';
        this.classList.remove('is-invalid');
      }
    });

    document.getElementById('password').addEventListener('input', function () {
      if (this.value.length >= 4) {
        document.getElementById('password-error').textContent = '';
        this.classList.remove('is-invalid');
      }
    });

    document.getElementById('login-form').addEventListener('submit', function (e) {
      e.preventDefault();
      if (!validateForm()) return;

      const btn = document.getElementById('login-btn');
      btn.disabled = true;
      btn.querySelector('span').textContent = 'Please wait...';

      axios.post('{{ route('admin.login.submit') }}', {
        phone: document.getElementById('phone').value.trim(),
        password: document.getElementById('password').value,
      })
      .then(function (res) {
        showToast(res.data.message || 'Login successful', 'success');
        setTimeout(function () {
          window.location.href = res.data.redirect;
        }, 600);
      })
      .catch(function (err) {
        const msg = err.response?.data?.message
          || err.response?.data?.errors?.phone?.[0]
          || err.response?.data?.errors?.password?.[0]
          || 'Login failed';
        showToast(msg, 'error');
        btn.disabled = false;
        btn.querySelector('span').textContent = 'Login';
      });
    });
  </script>

</body>
</html>
