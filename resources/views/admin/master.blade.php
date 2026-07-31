<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta name="theme-color" content="#0d0f1a">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="Sumaiya Biriyani House — Admin POS">
  <title>@yield('title', 'Dashboard') — Sumaiya Biriyani House</title>

  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('admin/assets/css/dashboard.css') }}?v={{ @filemtime(public_path('admin/assets/css/dashboard.css')) ?: time() }}">
  @stack('styles')
</head>
@php
  $authUser = auth()->user();
  $authInitial = strtoupper(\Illuminate\Support\Str::substr($authUser?->name ?: 'A', 0, 1));
  $authImage = $authUser?->image ? asset('admin/images/'.$authUser->image) : null;
  $authRole = ucwords($authUser?->role ?: 'Admin');
  $page = match(true) {
    Request::routeIs('admin.dashboard') => 'dashboard',
    Request::routeIs('admin.menu')      => 'menu',
    Request::routeIs('admin.order')     => 'orders',
    Request::routeIs('admin.pos')       => 'pos',
    Request::routeIs('admin.profile')   => 'profile',
    default                             => 'dashboard',
  };
@endphp
<body data-page="{{ $page }}">

  <aside class="desktop-sidebar">
    <div class="sidebar-brand">
      <img class="sidebar-brand-logo" src="{{ asset('admin/assets/img/sumaiya-logo.png') }}" alt="সুমাইয়া বিরানী হাউজ">
    </div>

    <nav class="sidebar-nav">
      <a class="sidebar-nav-pos {{ $page === 'pos' ? 'active' : '' }}" href="{{ route('admin.pos') }}">
        <i class="ri-store-2-line"></i> New Order
      </a>

      <a class="sidebar-nav-item {{ $page === 'dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
        <i class="ri-dashboard-3-line"></i> Dashboard
      </a>

      <a class="sidebar-nav-item {{ $page === 'menu' ? 'active' : '' }}" href="{{ route('admin.menu') }}">
        <i class="ri-restaurant-line"></i> Menu Items
      </a>

      <a class="sidebar-nav-item {{ $page === 'orders' ? 'active' : '' }}" href="{{ route('admin.order') }}">
        <i class="ri-list-check-3"></i> All Orders
      </a>
    </nav>

    <div class="sidebar-footer">
      <a href="{{ route('admin.profile') }}" class="sidebar-admin">
        <div class="sidebar-admin-avatar" @if($authImage) style="background-image:url('{{ $authImage }}');background-size:cover;background-position:center;color:transparent" @endif>{{ $authImage ? '' : $authInitial }}</div>
        <div class="sidebar-admin-info">
          <div class="sidebar-admin-name">{{ $authUser?->name ?: 'Admin' }}</div>
          <div class="sidebar-admin-role">{{ $authRole }}</div>
        </div>
        <i class="ri-settings-3-line"></i>
      </a>
    </div>
  </aside>

  <header class="pos-header">
    <div class="header-logo">
      <img class="header-brand-logo" src="{{ asset('admin/assets/img/sumaiya-logo.png') }}" alt="সুমাইয়া বিরানী হাউজ">
    </div>
    <div class="header-page-title">@yield('title', 'Dashboard')</div>
    <div class="header-actions">
      <button type="button" class="header-btn header-btn--desktop" title="Notifications" onclick="showToast('No new notifications')">
        <i class="ri-notification-3-line"></i>
        <span class="badge-dot"></span>
      </button>
      <button type="button" class="header-btn header-btn--desktop" title="Settings">
        <i class="ri-settings-3-line"></i>
      </button>

      <div class="header-profile" id="header-profile">
        <button type="button" class="avatar-btn" title="{{ $authUser?->name ?: 'Admin' }}" onclick="toggleProfileMenu(event)" aria-expanded="false" aria-haspopup="true"
          @if($authImage) style="background-image:url('{{ $authImage }}');background-size:cover;background-position:center;color:transparent" @endif>
          {{ $authImage ? '' : $authInitial }}
        </button>
        <div class="profile-menu" id="profile-menu" role="menu">
          <div class="profile-menu-head">
            <div class="profile-menu-avatar" @if($authImage) style="background-image:url('{{ $authImage }}');background-size:cover;background-position:center;color:transparent" @endif>{{ $authImage ? '' : $authInitial }}</div>
            <div>
              <div class="profile-menu-name">{{ $authUser?->name ?: 'Admin' }}</div>
              <div class="profile-menu-role">{{ $authRole }}</div>
            </div>
          </div>
          <a href="{{ route('admin.profile') }}" class="profile-menu-item" role="menuitem" onclick="closeProfileMenu()">
            <i class="ri-user-3-line"></i> Profile
          </a>
          <button type="button" class="profile-menu-item profile-menu-item--danger" role="menuitem" onclick="onLogoutClick()">
            <i class="ri-logout-box-r-line"></i> Logout
          </button>
        </div>
      </div>
    </div>
  </header>

  <main class="pos-main">
    @yield('content')
  </main>

  @stack('modals')

  <nav class="bottom-nav">
    <a class="nav-item {{ $page === 'dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
      <i class="ri-dashboard-3-line"></i>
      <span>Home</span>
    </a>

    <a class="nav-pos-btn {{ $page === 'pos' ? 'active' : '' }}" href="{{ route('admin.pos') }}">
      <div class="fab"><i class="ri-store-2-line"></i></div>
      <span>POS</span>
    </a>

    <a class="nav-item {{ $page === 'menu' ? 'active' : '' }}" href="{{ route('admin.menu') }}">
      <i class="ri-restaurant-line"></i>
      <span>Menu</span>
    </a>

    <a class="nav-item {{ $page === 'orders' ? 'active' : '' }}" href="{{ route('admin.order') }}">
      <i class="ri-list-check-3"></i>
      <span>Orders</span>
    </a>
  </nav>

  @if($page === 'pos')
  <div class="cart-bar hidden" id="cart-bar" onclick="openOrderSheet()">
    <div class="cart-count-badge" id="cart-count">0</div>
    <span class="cart-label">View Order</span>
    <span class="cart-total" id="cart-total-label">৳0</span>
  </div>

  <div class="modal-overlay" id="order-overlay" onclick="closeOrderSheet()"></div>
  <div class="bottom-sheet" id="order-sheet">
    <div class="sheet-handle"></div>
    <div class="sheet-header">
      <h2 class="sheet-title">Your Order</h2>
      <button type="button" class="sheet-close" onclick="closeOrderSheet()"><i class="ri-close-line"></i></button>
    </div>
    <div class="sheet-body" id="order-sheet-body"></div>
  </div>

  <div class="modal-overlay" id="token-overlay" onclick="closeTokenPreview()"></div>
  <div class="bottom-sheet token-preview-sheet" id="token-sheet">
    <div class="sheet-handle"></div>
    <div class="sheet-header">
      <h2 class="sheet-title">Print Token</h2>
      <button type="button" class="sheet-close" onclick="closeTokenPreview()"><i class="ri-close-line"></i></button>
    </div>
    <div class="sheet-body">
      <div class="token-preview-paper" id="token-preview-body"></div>
      <div class="action-btns" style="margin-top:14px">
        <button type="button" class="btn btn-print btn-full" onclick="printReceipt()"><i class="ri-printer-line"></i> Print Now</button>
      </div>
    </div>
  </div>
  @endif

  <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display:none">
    @csrf
  </form>

  <div id="print-receipt" aria-hidden="true"></div>
  <div class="toast-container" id="toast-container"></div>

  <script src="{{ asset('admin/assets/js/dashboard.js') }}?v={{ @filemtime(public_path('admin/assets/js/dashboard.js')) ?: time() }}"></script>
  @stack('scripts')

</body>
</html>
