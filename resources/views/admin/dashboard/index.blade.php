@extends('admin.master')
@section('title', 'Dashboard')

@section('content')

  <section class="page-section active" id="section-dashboard">

    <div class="dashboard-main-col">

      <div class="hero-banner">
        <div class="hero-greeting">{{ $greetingIcon }} {{ $greeting }}, {{ $adminName }}</div>
        <h2 class="hero-title">Today's Overview</h2>
        <p class="hero-sub">{{ now()->format('l, F j') }} · Live shop data</p>
        <div class="hero-stats">
          <div class="hero-stat">
            <div class="hero-stat-value" id="stat-orders" data-target="{{ $stats['orders'] }}">0</div>
            <div class="hero-stat-label">Orders</div>
          </div>
          <div class="hero-stat-divider"></div>
          <div class="hero-stat">
            <div class="hero-stat-value" id="stat-revenue" data-target="{{ (int) round($stats['revenue']) }}" data-prefix="৳">0</div>
            <div class="hero-stat-label">Revenue</div>
          </div>
          <div class="hero-stat-divider"></div>
          <div class="hero-stat">
            <div class="hero-stat-value" id="stat-items" data-target="{{ $stats['items_sold'] }}">0</div>
            <div class="hero-stat-label">Items</div>
          </div>
        </div>
      </div>

      <div class="section-header">
        <div class="section-title">Today's <span>Stats</span></div>
      </div>
      <div class="stats-grid">
        <div class="stat-card" style="--card-accent:#f97316">
          <div class="stat-card-icon" style="background:rgba(249,115,22,.12);color:#f97316">
            <i class="ri-shopping-bag-3-line"></i>
          </div>
          <div class="stat-card-value">{{ number_format($stats['orders']) }}</div>
          <div class="stat-card-label">Total Orders</div>
          <div class="stat-card-trend {{ $stats['orders_trend']['up'] ? 'trend-up' : 'trend-down' }}">
            <i class="ri-arrow-{{ $stats['orders_trend']['up'] ? 'up' : 'down' }}-line"></i>
            {{ $stats['orders_trend']['value'] }}% vs yesterday
          </div>
        </div>
        <div class="stat-card" style="--card-accent:#22c55e">
          <div class="stat-card-icon" style="background:rgba(34,197,94,.12);color:#22c55e">
            <i class="ri-money-dollar-circle-line"></i>
          </div>
          <div class="stat-card-value">৳{{ number_format($stats['revenue'], 0) }}</div>
          <div class="stat-card-label">Revenue</div>
          <div class="stat-card-trend {{ $stats['revenue_trend']['up'] ? 'trend-up' : 'trend-down' }}">
            <i class="ri-arrow-{{ $stats['revenue_trend']['up'] ? 'up' : 'down' }}-line"></i>
            {{ $stats['revenue_trend']['value'] }}% vs yesterday
          </div>
        </div>
        <div class="stat-card" style="--card-accent:#6366f1">
          <div class="stat-card-icon" style="background:rgba(99,102,241,.12);color:#6366f1">
            <i class="ri-check-double-line"></i>
          </div>
          <div class="stat-card-value">{{ number_format($stats['paid']) }}</div>
          <div class="stat-card-label">Paid Orders</div>
          <div class="stat-card-trend trend-up">
            <i class="ri-checkbox-circle-line"></i>{{ $stats['paid_rate'] }}%
          </div>
        </div>
        <div class="stat-card" style="--card-accent:#ef4444">
          <div class="stat-card-icon" style="background:rgba(239,68,68,.12);color:#ef4444">
            <i class="ri-time-line"></i>
          </div>
          <div class="stat-card-value">{{ number_format($stats['unpaid']) }}</div>
          <div class="stat-card-label">Unpaid</div>
          <div class="stat-card-trend trend-down">
            <i class="ri-information-line"></i>
            {{ $stats['partial'] }} partial · {{ $stats['unpaid_rate'] }}%
          </div>
        </div>
      </div>

      <div class="section-header">
        <div class="section-title">Lifetime <span>Stats</span></div>
      </div>
      <div class="stats-grid">
        <div class="stat-card" style="--card-accent:#f97316">
          <div class="stat-card-icon" style="background:rgba(249,115,22,.12);color:#f97316">
            <i class="ri-shopping-bag-3-line"></i>
          </div>
          <div class="stat-card-value">{{ number_format($lifetime['orders']) }}</div>
          <div class="stat-card-label">Total Orders</div>
          <div class="stat-card-trend trend-up">
            <i class="ri-box-3-line"></i>{{ number_format($lifetime['items_sold']) }} items sold
          </div>
        </div>
        <div class="stat-card" style="--card-accent:#22c55e">
          <div class="stat-card-icon" style="background:rgba(34,197,94,.12);color:#22c55e">
            <i class="ri-money-dollar-circle-line"></i>
          </div>
          <div class="stat-card-value">৳{{ number_format($lifetime['revenue'], 0) }}</div>
          <div class="stat-card-label">Revenue</div>
          <div class="stat-card-trend trend-up">
            <i class="ri-wallet-3-line"></i>All-time collected
          </div>
        </div>
        <div class="stat-card" style="--card-accent:#6366f1">
          <div class="stat-card-icon" style="background:rgba(99,102,241,.12);color:#6366f1">
            <i class="ri-check-double-line"></i>
          </div>
          <div class="stat-card-value">{{ number_format($lifetime['paid']) }}</div>
          <div class="stat-card-label">Paid Orders</div>
          <div class="stat-card-trend trend-up">
            <i class="ri-checkbox-circle-line"></i>{{ $lifetime['paid_rate'] }}%
          </div>
        </div>
        <div class="stat-card" style="--card-accent:#ef4444">
          <div class="stat-card-icon" style="background:rgba(239,68,68,.12);color:#ef4444">
            <i class="ri-time-line"></i>
          </div>
          <div class="stat-card-value">{{ number_format($lifetime['unpaid']) }}</div>
          <div class="stat-card-label">Unpaid</div>
          <div class="stat-card-trend trend-down">
            <i class="ri-information-line"></i>
            {{ $lifetime['partial'] }} partial · {{ $lifetime['unpaid_rate'] }}%
          </div>
        </div>
      </div>

      <div class="section-header">
        <div class="section-title">Quick <span>Actions</span></div>
      </div>
      <div class="quick-actions">
        <a class="qa-btn highlight" href="{{ route('admin.pos') }}">
          <i class="ri-store-2-line"></i>
          <span>New Order</span>
        </a>
        <a class="qa-btn" href="{{ route('admin.menu') }}">
          <i class="ri-restaurant-line"></i>
          <span>Menu</span>
        </a>
        <a class="qa-btn" href="{{ route('admin.order') }}">
          <i class="ri-list-check-3"></i>
          <span>Orders</span>
        </a>
        <a class="qa-btn" href="{{ route('admin.menu') }}">
          <i class="ri-add-circle-line"></i>
          <span>Add Item</span>
        </a>
      </div>

      <div class="section-header">
        <div class="section-title">Recent <span>Orders</span></div>
        <a class="section-action" href="{{ route('admin.order') }}">
          View All <i class="ri-arrow-right-s-line"></i>
        </a>
      </div>
      <div class="order-list" id="recent-order-list">
        @forelse($recentOrders as $order)
          @php
            $bg = match($order['status']) {
              'paid'    => 'rgba(34,197,94,.15)',
              'unpaid'  => 'rgba(239,68,68,.15)',
              'partial' => 'rgba(234,179,8,.15)',
              default   => 'rgba(234,179,8,.15)',
            };
            $emoji = match($order['status']) {
              'paid'    => '✅',
              'unpaid'  => '❌',
              'partial' => '⏳',
              default   => '⏳',
            };
            $badge = match($order['status']) {
              'paid'    => 'badge-paid',
              'unpaid'  => 'badge-unpaid',
              'partial' => 'badge-pending',
              default   => 'badge-pending',
            };
          @endphp
          <div class="order-card">
            <div class="order-avatar" style="background:{{ $bg }}">{{ $emoji }}</div>
            <div class="order-info">
              <div class="order-id">{{ $order['id'] }} · {{ $order['time'] }}</div>
              <div class="order-name">{{ $order['name'] }}</div>
              <div class="order-meta">{{ $order['items'] }} item{{ $order['items'] != 1 ? 's' : '' }}</div>
            </div>
            <div class="order-right">
              <div class="order-amount">৳ {{ number_format($order['amount'], 0) }}</div>
              <div class="order-badge {{ $badge }}">{{ strtoupper($order['status']) }}</div>
            </div>
          </div>
        @empty
          <div class="empty-state">
            <i class="ri-file-list-3-line"></i>
            <p>No orders yet. Open POS to create first order.</p>
          </div>
        @endforelse
      </div>

    </div>

    <aside class="dashboard-side-col">

      <div class="dash-side-card">
        <div class="dash-side-card-title">
          <i class="ri-bar-chart-2-line"></i> Today At a Glance
        </div>
        <div class="dash-mini-stats">
          <div class="dash-mini-stat">
            <span class="dash-mini-stat-label">Total Orders</span>
            <span class="dash-mini-stat-val">{{ number_format($stats['orders']) }}</span>
          </div>
          <div class="dash-mini-stat">
            <span class="dash-mini-stat-label">Revenue</span>
            <span class="dash-mini-stat-val">৳{{ number_format($stats['revenue'], 0) }}</span>
          </div>
          <div class="dash-mini-stat">
            <span class="dash-mini-stat-label">Paid</span>
            <span class="dash-mini-stat-val text-success">{{ number_format($stats['paid']) }}</span>
          </div>
          <div class="dash-mini-stat">
            <span class="dash-mini-stat-label">Unpaid</span>
            <span class="dash-mini-stat-val text-danger">{{ number_format($stats['unpaid']) }}</span>
          </div>
          <div class="dash-mini-stat">
            <span class="dash-mini-stat-label">Partial</span>
            <span class="dash-mini-stat-val">{{ number_format($stats['partial']) }}</span>
          </div>
          <div class="dash-mini-stat">
            <span class="dash-mini-stat-label">Menu Items</span>
            <span class="dash-mini-stat-val">{{ number_format($stats['menu_count']) }}</span>
          </div>
        </div>
      </div>

      <div class="dash-side-card dash-side-card--center">
        <div class="dash-side-card-title dash-side-card-title--center">
          <i class="ri-store-2-line"></i> Start New Order
        </div>
        <a href="{{ route('admin.pos') }}" class="btn btn-primary btn-full">
          <i class="ri-add-line"></i> Open POS
        </a>
      </div>

      <div class="dash-side-card">
        <div class="dash-side-card-title">
          <i class="ri-fire-line"></i> Popular Items
        </div>
        <div class="popular-list">
          @forelse($popularItems as $item)
            <div class="popular-item">
              @if($item['image'])
                <img class="popular-thumb" src="{{ $item['image'] }}" alt="" loading="lazy">
              @else
                <span class="popular-emoji">🍽️</span>
              @endif
              <div class="popular-info">
                <div class="popular-name">{{ $item['title'] }}</div>
                <div class="popular-meta">{{ $item['sold'] }} sold today</div>
              </div>
              <span class="popular-price">৳{{ number_format($item['price'], 0) }}</span>
            </div>
          @empty
            <div class="empty-state empty-state--compact">
              <p>No sales today yet.</p>
            </div>
          @endforelse
        </div>
      </div>

    </aside>

  </section>

@endsection
