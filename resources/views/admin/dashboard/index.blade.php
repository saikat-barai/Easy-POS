@extends('admin.master')
@section('title', 'Dashboard')

@section('content')

  <section class="page-section active" id="section-dashboard" data-fingerprint="{{ $fingerprint }}">

    <div class="dashboard-main-col">

      <div class="hero-banner">
        <div class="hero-greeting">{{ $greetingIcon }} {{ $greeting }}, {{ $adminName }}</div>
        <h2 class="hero-title">Today's Overview</h2>
        <p class="hero-sub" id="dash-server-time">{{ $server_time ?? now()->format('l, F j · h:i A') }} · Live</p>
        <div class="hero-stats">
          <div class="hero-stat">
            <div class="hero-stat-value" id="stat-orders" data-target="{{ $stats['orders'] }}">{{ number_format($stats['orders']) }}</div>
            <div class="hero-stat-label">Orders</div>
          </div>
          <div class="hero-stat-divider"></div>
          <div class="hero-stat">
            <div class="hero-stat-value" id="stat-revenue" data-target="{{ (int) round($stats['revenue']) }}" data-prefix="৳">৳{{ number_format($stats['revenue'], 0) }}</div>
            <div class="hero-stat-label">Revenue</div>
          </div>
          <div class="hero-stat-divider"></div>
          <div class="hero-stat">
            <div class="hero-stat-value" id="stat-items" data-target="{{ $stats['items_sold'] }}">{{ number_format($stats['items_sold']) }}</div>
            <div class="hero-stat-label">Items</div>
          </div>
        </div>
      </div>

      <div class="section-header">
        <div class="section-title">Today's <span>Stats</span></div>
      </div>
      <div class="stats-grid" id="today-stats-grid">
        <div class="stat-card" style="--card-accent:#f97316">
          <div class="stat-card-icon" style="background:rgba(249,115,22,.12);color:#f97316">
            <i class="ri-shopping-bag-3-line"></i>
          </div>
          <div class="stat-card-value" id="today-orders">{{ number_format($stats['orders']) }}</div>
          <div class="stat-card-label">Total Orders</div>
          <div class="stat-card-trend {{ $stats['orders_trend']['up'] ? 'trend-up' : 'trend-down' }}" id="today-orders-trend">
            <i class="ri-arrow-{{ $stats['orders_trend']['up'] ? 'up' : 'down' }}-line"></i>
            {{ $stats['orders_trend']['value'] }}% vs yesterday
          </div>
        </div>
        <div class="stat-card" style="--card-accent:#22c55e">
          <div class="stat-card-icon" style="background:rgba(34,197,94,.12);color:#22c55e">
            <i class="ri-money-dollar-circle-line"></i>
          </div>
          <div class="stat-card-value" id="today-revenue">৳{{ number_format($stats['revenue'], 0) }}</div>
          <div class="stat-card-label">Revenue</div>
          <div class="stat-card-trend {{ $stats['revenue_trend']['up'] ? 'trend-up' : 'trend-down' }}" id="today-revenue-trend">
            <i class="ri-arrow-{{ $stats['revenue_trend']['up'] ? 'up' : 'down' }}-line"></i>
            {{ $stats['revenue_trend']['value'] }}% vs yesterday
          </div>
        </div>
        <div class="stat-card" style="--card-accent:#6366f1">
          <div class="stat-card-icon" style="background:rgba(99,102,241,.12);color:#6366f1">
            <i class="ri-check-double-line"></i>
          </div>
          <div class="stat-card-value" id="today-paid">{{ number_format($stats['paid']) }}</div>
          <div class="stat-card-label">Paid Orders</div>
          <div class="stat-card-trend trend-up" id="today-paid-trend">
            <i class="ri-checkbox-circle-line"></i><span id="today-paid-rate">{{ $stats['paid_rate'] }}%</span>
          </div>
        </div>
        <div class="stat-card" style="--card-accent:#ef4444">
          <div class="stat-card-icon" style="background:rgba(239,68,68,.12);color:#ef4444">
            <i class="ri-time-line"></i>
          </div>
          <div class="stat-card-value" id="today-unpaid">{{ number_format($stats['unpaid']) }}</div>
          <div class="stat-card-label">Unpaid</div>
          <div class="stat-card-trend trend-down" id="today-unpaid-trend">
            <i class="ri-information-line"></i>
            <span id="today-unpaid-meta">{{ $stats['partial'] }} partial · {{ $stats['unpaid_rate'] }}%</span>
          </div>
        </div>
      </div>

      <div class="section-header">
        <div class="section-title">Lifetime <span>Stats</span></div>
      </div>
      <div class="stats-grid" id="life-stats-grid">
        <div class="stat-card" style="--card-accent:#f97316">
          <div class="stat-card-icon" style="background:rgba(249,115,22,.12);color:#f97316">
            <i class="ri-shopping-bag-3-line"></i>
          </div>
          <div class="stat-card-value" id="life-orders">{{ number_format($lifetime['orders']) }}</div>
          <div class="stat-card-label">Total Orders</div>
          <div class="stat-card-trend trend-up" id="life-items-trend">
            <i class="ri-box-3-line"></i><span id="life-items-sold">{{ number_format($lifetime['items_sold']) }} items sold</span>
          </div>
        </div>
        <div class="stat-card" style="--card-accent:#22c55e">
          <div class="stat-card-icon" style="background:rgba(34,197,94,.12);color:#22c55e">
            <i class="ri-money-dollar-circle-line"></i>
          </div>
          <div class="stat-card-value" id="life-revenue">৳{{ number_format($lifetime['revenue'], 0) }}</div>
          <div class="stat-card-label">Revenue</div>
          <div class="stat-card-trend trend-up">
            <i class="ri-wallet-3-line"></i>All-time collected
          </div>
        </div>
        <div class="stat-card" style="--card-accent:#6366f1">
          <div class="stat-card-icon" style="background:rgba(99,102,241,.12);color:#6366f1">
            <i class="ri-check-double-line"></i>
          </div>
          <div class="stat-card-value" id="life-paid">{{ number_format($lifetime['paid']) }}</div>
          <div class="stat-card-label">Paid Orders</div>
          <div class="stat-card-trend trend-up">
            <i class="ri-checkbox-circle-line"></i><span id="life-paid-rate">{{ $lifetime['paid_rate'] }}%</span>
          </div>
        </div>
        <div class="stat-card" style="--card-accent:#ef4444">
          <div class="stat-card-icon" style="background:rgba(239,68,68,.12);color:#ef4444">
            <i class="ri-time-line"></i>
          </div>
          <div class="stat-card-value" id="life-unpaid">{{ number_format($lifetime['unpaid']) }}</div>
          <div class="stat-card-label">Unpaid</div>
          <div class="stat-card-trend trend-down">
            <i class="ri-information-line"></i>
            <span id="life-unpaid-meta">{{ $lifetime['partial'] }} partial · {{ $lifetime['unpaid_rate'] }}%</span>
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
      <div class="order-list" id="recent-order-list"></div>

    </div>

    <aside class="dashboard-side-col">

      <div class="dash-side-card">
        <div class="dash-side-card-title">
          <i class="ri-bar-chart-2-line"></i> Today At a Glance
        </div>
        <div class="dash-mini-stats">
          <div class="dash-mini-stat">
            <span class="dash-mini-stat-label">Total Orders</span>
            <span class="dash-mini-stat-val" id="mini-orders">{{ number_format($stats['orders']) }}</span>
          </div>
          <div class="dash-mini-stat">
            <span class="dash-mini-stat-label">Revenue</span>
            <span class="dash-mini-stat-val" id="mini-revenue">৳{{ number_format($stats['revenue'], 0) }}</span>
          </div>
          <div class="dash-mini-stat">
            <span class="dash-mini-stat-label">Paid</span>
            <span class="dash-mini-stat-val text-success" id="mini-paid">{{ number_format($stats['paid']) }}</span>
          </div>
          <div class="dash-mini-stat">
            <span class="dash-mini-stat-label">Unpaid</span>
            <span class="dash-mini-stat-val text-danger" id="mini-unpaid">{{ number_format($stats['unpaid']) }}</span>
          </div>
          <div class="dash-mini-stat">
            <span class="dash-mini-stat-label">Partial</span>
            <span class="dash-mini-stat-val" id="mini-partial">{{ number_format($stats['partial']) }}</span>
          </div>
          <div class="dash-mini-stat">
            <span class="dash-mini-stat-label">Menu Items</span>
            <span class="dash-mini-stat-val" id="mini-menu">{{ number_format($stats['menu_count']) }}</span>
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
        <div class="popular-list" id="popular-list"></div>
      </div>

    </aside>

  </section>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
  axios.defaults.headers.common['Accept'] = 'application/json';

  (function () {
    const LIVE_URL = @json(route('admin.dashboard.live'));
    const POLL_MS = 4000;
    let fingerprint = document.getElementById('section-dashboard')?.dataset.fingerprint || '';
    let timer = null;
    let busy = false;

    const seed = {
      stats: @json($stats),
      lifetime: @json($lifetime),
      recentOrders: @json($recentOrders),
      popularItems: @json($popularItems),
      fingerprint: @json($fingerprint),
      server_time: @json($server_time ?? now()->format('l, F j · h:i A')),
    };

    function esc(str) {
      return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function fmt(n) {
      return Number(n || 0).toLocaleString();
    }

    function money(n) {
      return '৳' + fmt(Math.round(Number(n || 0)));
    }

    const countTimers = {};

    function parseNum(text) {
      const m = String(text || '').replace(/,/g, '').match(/-?\d+(\.\d+)?/);
      return m ? Number(m[0]) : 0;
    }

    function easeOutCubic(t) {
      return 1 - Math.pow(1 - t, 3);
    }

    function setText(id, text) {
      const el = document.getElementById(id);
      if (!el || el.textContent === String(text)) return;
      el.textContent = text;
    }

    function animateNum(id, toValue, opts) {
      opts = opts || {};
      const el = document.getElementById(id);
      if (!el) return;

      const prefix = opts.prefix || '';
      const suffix = opts.suffix || '';
      const decimals = opts.decimals || 0;
      const to = Number(toValue || 0);
      const from = parseNum(el.dataset.liveVal != null ? el.dataset.liveVal : el.textContent);

      if (from === to && el.textContent.indexOf(prefix) !== -1) {
        el.dataset.liveVal = String(to);
        return;
      }

      if (countTimers[id]) cancelAnimationFrame(countTimers[id]);

      const delta = to - from;
      const dir = delta > 0 ? 'up' : (delta < 0 ? 'down' : '');
      const duration = Math.min(900, Math.max(320, Math.abs(delta) * 18));
      const start = performance.now();

      el.classList.remove('dash-up', 'dash-down', 'dash-flash');
      if (dir) el.classList.add(dir === 'up' ? 'dash-up' : 'dash-down');

      function frame(now) {
        const t = Math.min(1, (now - start) / duration);
        const val = from + delta * easeOutCubic(t);
        const shown = decimals > 0 ? val.toFixed(decimals) : Math.round(val);
        el.textContent = prefix + Number(shown).toLocaleString(undefined, {
          minimumFractionDigits: decimals,
          maximumFractionDigits: decimals,
        }) + suffix;
        el.dataset.liveVal = String(to);

        if (t < 1) {
          countTimers[id] = requestAnimationFrame(frame);
        } else {
          el.textContent = prefix + Number(to).toLocaleString(undefined, {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
          }) + suffix;
          el.dataset.liveVal = String(to);
          setTimeout(function () {
            el.classList.remove('dash-up', 'dash-down');
          }, 450);
        }
      }

      countTimers[id] = requestAnimationFrame(frame);
    }

    function setTrend(id, trend, suffix) {
      const el = document.getElementById(id);
      if (!el || !trend) return;
      const up = !!trend.up;
      el.className = 'stat-card-trend ' + (up ? 'trend-up' : 'trend-down');
      el.innerHTML = '<i class="ri-arrow-' + (up ? 'up' : 'down') + '-line"></i>' +
        trend.value + '%' + (suffix || ' vs yesterday');
    }

    function payMeta(status) {
      if (status === 'paid') return { bg: 'rgba(34,197,94,.15)', emoji: '✅', badge: 'badge-paid' };
      if (status === 'unpaid') return { bg: 'rgba(239,68,68,.15)', emoji: '❌', badge: 'badge-unpaid' };
      return { bg: 'rgba(234,179,8,.15)', emoji: '⏳', badge: 'badge-pending' };
    }

    function renderRecent(list, animateIn) {
      const box = document.getElementById('recent-order-list');
      if (!box) return;
      if (!list || !list.length) {
        box.innerHTML = '<div class="empty-state"><i class="ri-file-list-3-line"></i><p>No orders yet. Open POS to create first order.</p></div>';
        return;
      }
      const cardClass = animateIn ? 'order-card dash-card-in' : 'order-card';
      box.innerHTML = list.map(function (o) {
        const meta = payMeta(o.status);
        return (
          '<div class="' + cardClass + '">' +
            '<div class="order-avatar" style="background:' + meta.bg + '">' + meta.emoji + '</div>' +
            '<div class="order-info">' +
              '<div class="order-id">' + esc(o.id) + ' · ' + esc(o.time) + '</div>' +
              '<div class="order-name">' + esc(o.name) + '</div>' +
              '<div class="order-meta">' + o.items + ' item' + (o.items != 1 ? 's' : '') + '</div>' +
            '</div>' +
            '<div class="order-right">' +
              '<div class="order-amount">৳ ' + fmt(o.amount) + '</div>' +
              '<div class="order-badge ' + meta.badge + '">' + esc(String(o.status || '').toUpperCase()) + '</div>' +
            '</div>' +
          '</div>'
        );
      }).join('');
    }

    function renderPopular(list, animateIn) {
      const box = document.getElementById('popular-list');
      if (!box) return;
      if (!list || !list.length) {
        box.innerHTML = '<div class="empty-state empty-state--compact"><p>No sales today yet.</p></div>';
        return;
      }
      const itemClass = animateIn ? 'popular-item dash-card-in' : 'popular-item';
      box.innerHTML = list.map(function (item) {
        const thumb = item.image
          ? '<img class="popular-thumb" src="' + esc(item.image) + '" alt="" loading="lazy">'
          : '<span class="popular-emoji">🍽️</span>';
        return (
          '<div class="' + itemClass + '">' + thumb +
            '<div class="popular-info">' +
              '<div class="popular-name">' + esc(item.title) + '</div>' +
              '<div class="popular-meta">' + item.sold + ' sold today</div>' +
            '</div>' +
            '<span class="popular-price">' + money(item.price) + '</span>' +
          '</div>'
        );
      }).join('');
    }

    function applyLive(data, isSeed) {
      if (!data) return;
      if (!isSeed && data.fingerprint && data.fingerprint === fingerprint) {
        if (data.server_time) setText('dash-server-time', data.server_time + ' · Live');
        return;
      }
      fingerprint = data.fingerprint || fingerprint;
      const section = document.getElementById('section-dashboard');
      if (section) section.dataset.fingerprint = fingerprint;

      const s = data.stats || {};
      const l = data.lifetime || {};
      const animate = !isSeed;

      function num(id, val, opts) {
        if (animate) animateNum(id, val, opts);
        else {
          const el = document.getElementById(id);
          if (!el) return;
          const prefix = (opts && opts.prefix) || '';
          const suffix = (opts && opts.suffix) || '';
          const decimals = (opts && opts.decimals) || 0;
          el.textContent = prefix + Number(val || 0).toLocaleString(undefined, {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
          }) + suffix;
          el.dataset.liveVal = String(val || 0);
        }
      }

      num('stat-orders', s.orders);
      num('stat-revenue', Math.round(s.revenue || 0), { prefix: '৳' });
      num('stat-items', s.items_sold);

      num('today-orders', s.orders);
      num('today-revenue', Math.round(s.revenue || 0), { prefix: '৳' });
      num('today-paid', s.paid);
      num('today-unpaid', s.unpaid);
      setTrend('today-orders-trend', s.orders_trend);
      setTrend('today-revenue-trend', s.revenue_trend);
      num('today-paid-rate', s.paid_rate ?? 0, { suffix: '%', decimals: 1 });
      setText('today-unpaid-meta', (s.partial ?? 0) + ' partial · ' + (s.unpaid_rate ?? 0) + '%');

      num('life-orders', l.orders);
      num('life-revenue', Math.round(l.revenue || 0), { prefix: '৳' });
      num('life-paid', l.paid);
      num('life-unpaid', l.unpaid);
      num('life-items-sold', l.items_sold, { suffix: ' items sold' });
      num('life-paid-rate', l.paid_rate ?? 0, { suffix: '%', decimals: 1 });
      setText('life-unpaid-meta', (l.partial ?? 0) + ' partial · ' + (l.unpaid_rate ?? 0) + '%');

      num('mini-orders', s.orders);
      num('mini-revenue', Math.round(s.revenue || 0), { prefix: '৳' });
      num('mini-paid', s.paid);
      num('mini-unpaid', s.unpaid);
      num('mini-partial', s.partial);
      num('mini-menu', s.menu_count);

      if (data.server_time) setText('dash-server-time', data.server_time + ' · Live');

      renderRecent(data.recentOrders || [], animate);
      renderPopular(data.popularItems || [], animate);
    }

    function poll() {
      if (busy || document.hidden) return;
      busy = true;
      axios.get(LIVE_URL)
        .then(function (res) {
          applyLive(res.data.data, false);
        })
        .catch(function () {})
        .finally(function () { busy = false; });
    }

    function start() {
      stop();
      timer = setInterval(poll, POLL_MS);
    }

    function stop() {
      if (timer) clearInterval(timer);
      timer = null;
    }

    applyLive(seed, true);
    start();

    document.addEventListener('visibilitychange', function () {
      if (document.hidden) stop();
      else {
        poll();
        start();
      }
    });

    window.addEventListener('focus', function () { poll(); });
  })();
</script>
@endpush
