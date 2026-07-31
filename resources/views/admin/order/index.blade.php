@extends('admin.master')
@section('title', 'All Orders')

@section('content')

  <section class="page-section active" id="section-orders">

    <div class="section-header section-header--page">
      <div class="section-title">All <span>Orders</span></div>
    </div>

    <div class="orders-filter">
      <button type="button" class="filter-pill active" data-filter="all">All</button>
      <button type="button" class="filter-pill" data-filter="paid">Paid</button>
      <button type="button" class="filter-pill" data-filter="partial">Partial</button>
      <button type="button" class="filter-pill" data-filter="unpaid">Unpaid</button>
    </div>

    <div class="order-list" id="all-order-list">
      <div class="empty-state" id="orders-loading">
        <i class="ri-loader-4-line"></i>
        <p>Loading orders...</p>
      </div>
    </div>

    <div class="orders-pagination" id="orders-pagination"></div>

  </section>

@endsection

@push('modals')
<div class="modal-overlay" id="order-detail-overlay" onclick="closeOrderDetail()"></div>
<div class="bottom-sheet menu-form-sheet" id="order-detail-sheet">
  <div class="sheet-handle"></div>
  <div class="sheet-header">
    <h2 class="sheet-title" id="order-detail-title">Order Details</h2>
    <button type="button" class="sheet-close" onclick="closeOrderDetail()"><i class="ri-close-line"></i></button>
  </div>
  <div class="sheet-body" id="order-detail-body"></div>
</div>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
  axios.defaults.headers.common['Accept'] = 'application/json';

  let orderCache = [];
  let orderFilter = 'all';
  let orderPage = 1;
  let orderMeta = { current_page: 1, last_page: 1, per_page: 20, total: 0 };
  const canDeleteOrder = @json(strtolower((string) auth()->user()?->role) === 'super admin');

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function payMeta(status) {
    if (status === 'paid') {
      return { bg: 'rgba(34,197,94,.15)', icon: 'ri-checkbox-circle-line', badge: 'badge-paid', label: 'PAID' };
    }
    if (status === 'partial') {
      return { bg: 'rgba(234,179,8,.15)', icon: 'ri-pie-chart-line', badge: 'badge-pending', label: 'PARTIAL' };
    }
    return { bg: 'rgba(239,68,68,.15)', icon: 'ri-time-line', badge: 'badge-unpaid', label: 'UNPAID' };
  }

  function itemsListHtml(items) {
    return (items || []).map(function (i) {
      return `
        <div class="order-item-line">
          <span class="order-item-title">${escapeHtml(i.title)}</span>
          <span class="order-item-qty">x${i.qty}</span>
        </div>
      `;
    }).join('');
  }

  function renderOrders() {
    const list = document.getElementById('all-order-list');
    const rows = orderCache;

    if (!rows.length) {
      list.innerHTML = `
        <div class="empty-state">
          <i class="ri-file-list-3-line"></i>
          <p>No ${orderFilter === 'all' ? '' : orderFilter + ' '}orders found</p>
        </div>`;
      renderPagination();
      return;
    }

    list.innerHTML = rows.map(function (o) {
      const meta = payMeta(o.payment_status);
      const due = Number(o.due_amount || 0);
      const paidLine = o.payment_status === 'partial'
        ? `<div class="order-pay-note">Paid ৳ ${Number(o.paid_amount).toFixed(0)} · Due ৳ ${due.toFixed(0)}</div>`
        : (o.payment_status === 'paid'
          ? `<div class="order-pay-note">Paid in full</div>`
          : `<div class="order-pay-note">Due ৳ ${Number(o.total_amount).toFixed(0)}</div>`);

      return `
        <div class="order-card" data-status="${o.payment_status}" onclick="openOrderDetail(${o.id})">
          <div class="order-avatar" style="background:${meta.bg}"><i class="${meta.icon}"></i></div>
          <div class="order-info">
            <div class="order-id-row">
              <span class="order-id-num">${escapeHtml(o.order_id)}</span>
              <span class="order-id-time">${escapeHtml(o.time)}</span>
            </div>
            <div class="order-items-list">${itemsListHtml(o.items)}</div>
            <div class="order-count-row">
              <span class="order-count">${o.items_count} item${o.items_count > 1 ? 's' : ''}</span>
              <span class="order-status-text">${escapeHtml(o.order_status)}</span>
            </div>
            ${paidLine}
          </div>
          <div class="order-right">
            <div class="order-amount">৳ ${Number(o.total_amount).toFixed(0)}</div>
            <div class="order-badge ${meta.badge}">${meta.label}</div>
          </div>
          <div class="order-card-footer">
            <button type="button" class="order-print-btn" onclick="printOrderById(${o.id}, event)" title="Print">
              <i class="ri-printer-line"></i> Print
            </button>
            ${canDeleteOrder ? `
              <button type="button" class="order-delete-btn" onclick="deleteOrderById(${o.id}, event)" title="Delete">
                <i class="ri-delete-bin-line"></i> Delete
              </button>
            ` : ''}
          </div>
        </div>
      `;
    }).join('');

    renderPagination();
  }

  function renderPagination() {
    const box = document.getElementById('orders-pagination');
    if (!box) return;

    const page = orderMeta.current_page || 1;
    const last = orderMeta.last_page || 1;
    const total = orderMeta.total || 0;

    if (last <= 1) {
      box.innerHTML = total
        ? `<div class="orders-page-info">Showing ${total} order${total > 1 ? 's' : ''}</div>`
        : '';
      return;
    }

    box.innerHTML = `
      <button type="button" class="orders-page-btn" ${page <= 1 ? 'disabled' : ''} onclick="goOrderPage(${page - 1})">
        <i class="ri-arrow-left-s-line"></i>
      </button>
      <div class="orders-page-info">Page ${page} / ${last} · ${total} orders</div>
      <button type="button" class="orders-page-btn" ${page >= last ? 'disabled' : ''} onclick="goOrderPage(${page + 1})">
        <i class="ri-arrow-right-s-line"></i>
      </button>
    `;
  }

  function goOrderPage(page) {
    if (page < 1 || page > (orderMeta.last_page || 1)) return;
    orderPage = page;
    loadOrders();
  }

  function loadOrders() {
    const list = document.getElementById('all-order-list');
    list.innerHTML = `
      <div class="empty-state">
        <i class="ri-loader-4-line"></i>
        <p>Loading orders...</p>
      </div>`;

    axios.get('{{ route('admin.order.list') }}', {
      params: {
        page: orderPage,
        payment_status: orderFilter,
      }
    })
    .then(function (res) {
      orderCache = res.data.data || [];
      orderMeta = res.data.meta || orderMeta;
      renderOrders();
    })
    .catch(function () {
      list.innerHTML = `
        <div class="empty-state">
          <i class="ri-error-warning-line"></i>
          <p>Failed to load orders</p>
        </div>`;
      document.getElementById('orders-pagination').innerHTML = '';
      showToast('Failed to load orders', 'error');
    });
  }

  function printOrderById(id, e) {
    if (e) {
      e.stopPropagation();
      e.preventDefault();
    }

    const order = orderCache.find(function (o) { return o.id === id; });
    if (!order) {
      showToast('Order not found', 'error');
      return;
    }

    if (typeof printSavedOrder !== 'function') {
      showToast('Print not available', 'error');
      return;
    }

    printSavedOrder({
      id: order.order_id,
      items: (order.items || []).map(function (i) {
        return {
          name: i.title,
          price: Number(i.price),
          qty: Number(i.qty),
        };
      }),
      total: Number(order.total_amount),
      paid: Number(order.paid_amount),
      status: order.payment_status,
      time: order.created_at || '',
    });
  }

  function deleteOrderById(id, e) {
    if (e) {
      e.stopPropagation();
      e.preventDefault();
    }
    if (!canDeleteOrder) return;
    if (!confirm('Delete this order?')) return;

    axios.post('/order/delete/' + id)
      .then(function (res) {
        showToast(res.data.message || 'Order deleted', 'success');
        loadOrders();
      })
      .catch(function (err) {
        showToast(err.response?.data?.message || 'Delete failed', 'error');
      });
  }

  function openOrderDetail(id) {
    const order = orderCache.find(function (o) { return o.id === id; });
    if (!order) return;

    const meta = payMeta(order.payment_status);
    document.getElementById('order-detail-title').textContent = order.order_id;

    const itemsHtml = (order.items || []).map(function (i) {
      return `
        <div class="order-detail-item">
          <div>
            <div class="order-detail-item-name">
              ${escapeHtml(i.title)} <span class="order-item-qty">x${i.qty}</span>
            </div>
            <div class="order-detail-item-meta">৳ ${Number(i.price).toFixed(0)} each</div>
          </div>
          <div class="order-detail-item-sub">৳ ${Number(i.subtotal).toFixed(0)}</div>
        </div>
      `;
    }).join('');

    document.getElementById('order-detail-body').innerHTML = `
      <div class="order-detail-top">
        <div class="order-badge ${meta.badge}">${meta.label}</div>
        <div class="order-detail-time">${escapeHtml(order.created_at)}</div>
      </div>
      <div class="order-detail-items">${itemsHtml}</div>
      <div class="order-detail-totals">
        <div class="order-total-row"><span>Total</span><span>৳ ${Number(order.total_amount).toFixed(0)}</span></div>
        <div class="order-total-row"><span>Paid</span><span>৳ ${Number(order.paid_amount).toFixed(0)}</span></div>
        <div class="order-total-row grand"><span>Due</span><span class="val">৳ ${Number(order.due_amount).toFixed(0)}</span></div>
      </div>
      <div class="order-detail-status">Order status: <strong>${escapeHtml(order.order_status)}</strong></div>
    `;

    document.getElementById('order-detail-overlay').classList.add('open');
    document.getElementById('order-detail-sheet').classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeOrderDetail() {
    document.getElementById('order-detail-overlay').classList.remove('open');
    document.getElementById('order-detail-sheet').classList.remove('open');
    document.body.style.overflow = '';
  }

  document.addEventListener('DOMContentLoaded', function () {
    loadOrders();

    document.querySelectorAll('.orders-filter .filter-pill').forEach(function (pill) {
      pill.addEventListener('click', function () {
        document.querySelectorAll('.orders-filter .filter-pill').forEach(function (p) {
          p.classList.remove('active');
        });
        pill.classList.add('active');
        orderFilter = pill.dataset.filter;
        orderPage = 1;
        loadOrders();
      });
    });
  });
</script>
@endpush
