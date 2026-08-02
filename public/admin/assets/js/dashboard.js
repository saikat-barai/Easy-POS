/* ============================================================
   Sumaiya Biriyani House — POS Dashboard JS
   ============================================================ */

const menuItems = [
  { id:1, emoji:'🍛', name:'Beef Biriyani',     sub:'Special recipe, full plate',     price:180, status:'available' },
  { id:2, emoji:'🍗', name:'Chicken Biriyani',  sub:'Aromatic basmati, half plate',   price:140, status:'available' },
  { id:3, emoji:'🥩', name:'Mutton Biriyani',   sub:'Premium cut, full plate',        price:220, status:'available' },
  { id:4, emoji:'🍖', name:'Mixed Biriyani',    sub:'Beef + Chicken combo',           price:200, status:'available' },
  { id:5, emoji:'🍲', name:'Kacchi Biriyani',   sub:'Traditional dum style',          price:250, status:'available' },
  { id:6, emoji:'🥗', name:'Vegetable Biriyani',sub:'Garden fresh veggies',           price:100, status:'unavailable' },
  { id:7, emoji:'🍜', name:'Pulao',             sub:'Plain basmati rice',             price:80,  status:'available' },
  { id:8, emoji:'🥣', name:'Khichuri',          sub:'Comfort food classic',           price:90,  status:'available' },
];

const recentOrders = [
  { id:'#1042', name:'Beef + Chicken Biriyani',  items:3, amount:520, status:'paid',    time:'2m ago' },
  { id:'#1041', name:'Kacchi Biriyani x2',       items:2, amount:500, status:'unpaid',  time:'15m ago' },
  { id:'#1040', name:'Mixed Biriyani + Pulao',   items:3, amount:280, status:'paid',    time:'32m ago' },
  { id:'#1039', name:'Mutton Biriyani x3',       items:3, amount:660, status:'pending', time:'1h ago' },
  { id:'#1038', name:'Chicken Biriyani',         items:1, amount:140, status:'paid',    time:'1h ago' },
];

let cart = {};
let paymentStatus = 'paid';
let partialAmount = '';
let currentNav = document.body?.dataset?.page || 'dashboard';
let orderSheetMode = 'checkout'; // checkout | confirmed
let lastOrder = null;

const $  = id  => document.getElementById(id);
const $$ = sel => document.querySelectorAll(sel);
const isDesktop = () => window.innerWidth >= 1024;

/* Stop browser scroll restore — mobile reload e section "upore" jump thame */
if ('scrollRestoration' in history) {
  history.scrollRestoration = 'manual';
}

function resetMainScroll() {
  window.scrollTo(0, 0);
  document.documentElement.scrollTop = 0;
  document.body.scrollTop = 0;
  const main = document.querySelector('.pos-main');
  if (main) main.scrollTop = 0;
}

resetMainScroll();
window.addEventListener('pageshow', function () {
  resetMainScroll();
});
document.addEventListener('DOMContentLoaded', resetMainScroll);

/* Scrollbar only while actively scrolling */
(function bindScrollHint() {
  let hideTimer = null;
  function pulse(el) {
    if (!el) return;
    el.classList.add('is-scrolling');
    clearTimeout(hideTimer);
    hideTimer = setTimeout(function () {
      el.classList.remove('is-scrolling');
      document.documentElement.classList.remove('is-scrolling');
      document.body.classList.remove('is-scrolling');
    }, 900);
  }
  function wire() {
    const main = document.querySelector('.pos-main');
    if (main && !main.dataset.scrollHintBound) {
      main.dataset.scrollHintBound = '1';
      main.addEventListener('scroll', function () { pulse(main); }, { passive: true });
    }
    if (!window.__sbhScrollHint) {
      window.__sbhScrollHint = true;
      window.addEventListener('scroll', function () {
        document.documentElement.classList.add('is-scrolling');
        document.body.classList.add('is-scrolling');
        pulse(main || document.documentElement);
      }, { passive: true });
    }
  }
  wire();
  document.addEventListener('DOMContentLoaded', wire);
})();

function formatBDT(n) {
  return '৳ ' + Number(n || 0).toFixed(0);
}

function showToast(msg, type='success') {
  const container = $('toast-container');
  if (!container) return;
  const t = document.createElement('div');
  t.className = `toast toast-${type}`;
  t.innerHTML = `<i class="ri-${type==='success'?'checkbox-circle':'error-warning'}-line" style="color:var(--${type==='success'?'success':'danger'});font-size:18px"></i>${msg}`;
  container.appendChild(t);
  setTimeout(() => {
    t.style.opacity = '0';
    t.style.transform = 'translateY(-10px)';
    t.style.transition = 'all .3s';
    setTimeout(() => t.remove(), 300);
  }, 2500);
}

/* -------- POS Menu Grid -------- */
function renderMenuGrid(filter='all') {
  const grid = $('pos-menu-grid');
  if (!grid) return;
  const items = filter==='all' ? menuItems : menuItems.filter(i => i.status==='available');
  if (!items.length) {
    grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1"><i class="ri-restaurant-line"></i><p>No items found</p></div>`;
    return;
  }
  grid.innerHTML = items.map(item => `
    <div class="menu-item-card ${cart[item.id] ? 'selected' : ''} ${item.status!=='available'?'is-unavailable':''}"
         id="menu-card-${item.id}"
         data-id="${item.id}"
         data-name="${item.name}"
         data-sub="${item.sub}"
         onclick="toggleMenuItem(${item.id})">
      <div class="menu-item-img-placeholder">${item.emoji}</div>
      <div class="menu-item-body">
        <div class="menu-item-name">${item.name}</div>
        <div class="menu-item-sub">${item.sub}</div>
        <div class="menu-item-price">${formatBDT(item.price)}</div>
        <span class="menu-item-status ${item.status==='available'?'status-available':'status-unavailable'}">
          ${item.status==='available'?'Available':'Unavailable'}
        </span>
      </div>
    </div>
  `).join('');
}

function toggleMenuItem(id) {
  const item = menuItems.find(m => m.id===id);
  if (!item || item.status==='unavailable') {
    showToast('Item is currently unavailable', 'error');
    return;
  }

  // New selection after confirm → start fresh cart
  if (orderSheetMode === 'confirmed') {
    orderSheetMode = 'checkout';
    lastOrder = null;
    cart = {};
    $$('.menu-item-card, #pos-menu-grid .menu-manage-card').forEach(c => c.classList.remove('selected'));
  }

  if (cart[id]) delete cart[id];
  else cart[id] = { ...item, qty: 1 };

  document.getElementById(`menu-card-${id}`)?.classList.toggle('selected', !!cart[id]);
  updateCartBar();
  if (isDesktop()) renderDesktopCart();
}

function updateCartBar() {
  const bar = $('cart-bar');
  if (!bar) return;
  const count = Object.keys(cart).length;
  const total = Object.values(cart).reduce((s,i) => s + i.price * i.qty, 0);
  if (count === 0 || currentNav !== 'pos' || isDesktop()) {
    bar.classList.add('hidden');
  } else {
    bar.classList.remove('hidden');
    $('cart-count').textContent = count;
    $('cart-total-label').textContent = formatBDT(total);
  }
}

function renderDesktopCart() {
  const body   = $('desktop-cart-body');
  const footer = $('desktop-cart-footer');
  const countBadge = $('desktop-cart-count');
  if (!body || !footer) return;

  const confirmed = orderSheetMode === 'confirmed' && lastOrder;
  const items = confirmed ? lastOrder.items : Object.values(cart);
  const count = items.length;
  if (countBadge) countBadge.textContent = count;

  if (!count) {
    body.innerHTML = `
      <div class="desktop-cart-empty">
        <i class="ri-shopping-cart-line"></i>
        <div>No items selected.<br>Tap a menu item to add.</div>
      </div>`;
    footer.style.display = 'none';
    return;
  }

  const subtotal = confirmed
    ? lastOrder.total
    : items.reduce((s,i) => s + i.price * i.qty, 0);
  const status = confirmed ? lastOrder.status : paymentStatus;

  body.innerHTML = items.map(item => `
    <div class="cart-item">
      <div class="cart-item-emoji">${item.emoji || '🍽️'}</div>
      <div class="cart-item-info">
        <div class="cart-item-name">${item.name}</div>
        <div class="cart-item-price">${formatBDT(item.price)} each</div>
      </div>
      ${confirmed ? `
        <div class="qty-value qty-value--locked">x${item.qty}</div>
      ` : `
        <div class="qty-control">
          <button type="button" class="qty-btn" onclick="changeQty(${item.id},-1)">−</button>
          <span class="qty-value" id="dqty-${item.id}">${item.qty}</span>
          <button type="button" class="qty-btn" onclick="changeQty(${item.id},+1)">+</button>
        </div>
      `}
    </div>
  `).join('');

  footer.style.display = 'block';
  footer.innerHTML = confirmed ? `
    <div class="order-status-banner ${status==='paid'?'is-paid':(status==='partial'?'is-partial':'is-unpaid')}">
      <i class="ri-${status==='paid'?'checkbox-circle':(status==='partial'?'pie-chart':'time')}-line"></i>
      ${status==='paid'?'Paid':(status==='partial'?'Partial':'Unpaid')}
      ${status==='partial' && lastOrder.paid != null ? ` · ${formatBDT(lastOrder.paid)} / ${formatBDT(lastOrder.total)}` : ''}
    </div>
    <div style="margin-top:14px">
      <div class="order-total-row"><span>Order</span><span>${lastOrder.id}</span></div>
      <div class="order-total-row grand">
        <span>Total</span>
        <span class="val">${formatBDT(subtotal)}</span>
      </div>
    </div>
    <div class="action-btns" style="margin-top:12px">
      <button type="button" class="btn btn-outline" onclick="showOrderDetails()"><i class="ri-file-list-3-line"></i> Details</button>
      <button type="button" class="btn btn-print" onclick="printReceipt()"><i class="ri-printer-line"></i> Print</button>
    </div>
    <button type="button" class="btn btn-outline btn-full" style="margin-top:8px" onclick="clearCart()"><i class="ri-add-line"></i> New Order</button>
  ` : `
    <div class="pay-toggle">
      <button type="button" class="pay-opt ${paymentStatus==='paid'?'selected-paid':''}" id="dpay-paid" onclick="setPayment('paid')">
        <i class="ri-checkbox-circle-line"></i> Paid
      </button>
      <button type="button" class="pay-opt ${paymentStatus==='partial'?'selected-partial':''}" id="dpay-partial" onclick="setPayment('partial')">
        <i class="ri-pie-chart-line"></i> Partial
      </button>
      <button type="button" class="pay-opt ${paymentStatus==='unpaid'?'selected-unpaid':''}" id="dpay-unpaid" onclick="setPayment('unpaid')">
        <i class="ri-time-line"></i> Unpaid
      </button>
    </div>
    <div class="partial-amount-wrap ${paymentStatus==='partial'?'':'is-hidden'}" id="dpartial-wrap">
      <label for="dpartial-amount">Paid Amount (৳)</label>
      <input type="number" id="dpartial-amount" min="1" step="1" placeholder="e.g. 100" value="${partialAmount}"
             oninput="partialAmount=this.value">
    </div>
    <div style="margin-top:14px">
      <div class="order-total-row grand">
        <span>Total</span>
        <span class="val">${formatBDT(subtotal)}</span>
      </div>
    </div>
    <div class="action-btns" style="margin-top:12px">
      <button type="button" class="btn btn-primary" id="confirm-order-btn" onclick="placeOrder()"><i class="ri-check-line"></i> Confirm</button>
      <button type="button" class="btn btn-print" onclick="printReceipt()"><i class="ri-printer-line"></i> Print</button>
    </div>
  `;
}

function openOrderSheet() {
  if (!$('order-overlay') || !$('order-sheet')) return;
  if (!Object.keys(cart).length && orderSheetMode !== 'confirmed') return;
  if (Object.keys(cart).length) orderSheetMode = 'checkout';
  renderOrderSheet();
  $('order-overlay').classList.add('open');
  $('order-sheet').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeOrderSheet() {
  $('order-overlay')?.classList.remove('open');
  $('order-sheet')?.classList.remove('open');
  document.body.style.overflow = '';
  if (orderSheetMode === 'confirmed') {
    orderSheetMode = 'checkout';
    lastOrder = null;
  }
}

function cancelOrderSheet() {
  closeOrderSheet();
}

function showOrderDetails() {
  if (!lastOrder) {
    showToast('No confirmed order', 'error');
    return;
  }
  const body = $('token-preview-body');
  if (!body) {
    showToast('Token preview not available', 'error');
    return;
  }
  body.innerHTML = buildThermalTokenHtml();
  $('token-overlay')?.classList.add('open');
  $('token-sheet')?.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeTokenPreview() {
  $('token-overlay')?.classList.remove('open');
  $('token-sheet')?.classList.remove('open');
  if (!$('order-sheet')?.classList.contains('open')) {
    document.body.style.overflow = '';
  }
}

function escHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function getReceiptPayload() {
  const items = lastOrder?.items || Object.values(cart);
  if (!items.length) return null;

  const total = lastOrder?.total ?? items.reduce((s, i) => s + Number(i.price) * Number(i.qty), 0);
  const paid = lastOrder?.paid != null
    ? Number(lastOrder.paid)
    : (paymentStatus === 'paid' ? total : (paymentStatus === 'partial' ? Number(partialAmount || 0) : 0));
  const status = (lastOrder?.status || paymentStatus || 'unpaid').toUpperCase();

  return {
    orderId: lastOrder?.id || 'DRAFT',
    items: items.map(i => ({
      name: i.name || i.title || 'Item',
      qty: Number(i.qty || 1),
      price: Number(i.price || 0),
      line: Number(i.price || 0) * Number(i.qty || 1),
    })),
    total: Number(total),
    paid: Number(paid),
    due: Math.max(0, Number(total) - Number(paid)),
    status,
    time: lastOrder?.time || new Date().toLocaleString('en-GB', {
      timeZone: 'Asia/Dhaka',
      day: '2-digit', month: 'short', year: 'numeric',
      hour: '2-digit', minute: '2-digit', hour12: true,
    }),
  };
}

function buildThermalTokenHtml() {
  const data = getReceiptPayload();
  if (!data) return '';

  const lines = data.items.map(i => `
    <div class="tk-item">
      <div class="tk-item-left">
        <span class="tk-name">${escHtml(i.name)}</span>
        <span class="tk-x"> x${i.qty}</span>
      </div>
      <div class="tk-amt">৳${i.line.toFixed(0)}</div>
    </div>
  `).join('');

  return `
    <div class="thermal-token">
      <div class="tk-shop">সুমাইয়া বিরানী হাউজ</div>
      <div class="tk-shop-en">Sumaiya Biriyani House</div>
      <div class="tk-phone">Phone : 01888-230145</div>
      <div class="tk-dash"></div>
      <div class="tk-row"><span>Token</span><span class="tk-strong">${escHtml(data.orderId)}</span></div>
      <div class="tk-row"><span>Date</span><span>${escHtml(data.time)}</span></div>
      <div class="tk-dash"></div>
      <div class="tk-items">${lines}</div>
      <div class="tk-dash"></div>
      <div class="tk-row tk-total"><span>TOTAL</span><span>৳${data.total.toFixed(0)}</span></div>
      <div class="tk-row"><span>Paid</span><span>৳${data.paid.toFixed(0)}</span></div>
      <div class="tk-row"><span>Due</span><span>৳${data.due.toFixed(0)}</span></div>
      <div class="tk-row"><span>Pay</span><span class="tk-strong">${escHtml(data.status)}</span></div>
      <div class="tk-dash"></div>
      <div class="tk-thanks">Thank you</div>
      <div class="tk-dev">Developed by SAIKAT (01516533608)</div>
      <div class="tk-feed" aria-hidden="true">&nbsp;</div>
    </div>
  `;
}

function renderOrderSheet() {
  const body = $('order-sheet-body');
  if (!body) return;

  const confirmed = orderSheetMode === 'confirmed' && lastOrder;
  const items = confirmed ? lastOrder.items : Object.values(cart);

  if (!items.length) { closeOrderSheet(); return; }

  const subtotal = confirmed
    ? lastOrder.total
    : items.reduce((s,i) => s + i.price * i.qty, 0);
  const status = confirmed ? lastOrder.status : paymentStatus;

  const titleEl = document.querySelector('#order-sheet .sheet-title');
  if (titleEl) titleEl.textContent = confirmed ? 'Order Confirmed' : 'Your Order';

  body.innerHTML = `
    <div class="order-sheet-items">
      ${items.map(item => `
        <div class="cart-item cart-item--lg">
          <div class="cart-item-emoji">${item.emoji}</div>
          <div class="cart-item-info">
            <div class="cart-item-name">${item.name}</div>
            <div class="cart-item-price">${formatBDT(item.price)} each</div>
          </div>
          ${confirmed ? `
            <div class="qty-value qty-value--locked">x${item.qty}</div>
          ` : `
            <div class="qty-control">
              <button type="button" class="qty-btn" onclick="changeQty(${item.id},-1)">−</button>
              <span class="qty-value" id="qty-${item.id}">${item.qty}</span>
              <button type="button" class="qty-btn" onclick="changeQty(${item.id},+1)">+</button>
            </div>
          `}
        </div>
      `).join('')}
    </div>
    ${confirmed ? `
      <div class="order-status-banner ${status==='paid'?'is-paid':(status==='partial'?'is-partial':'is-unpaid')}">
        <i class="ri-${status==='paid'?'checkbox-circle':(status==='partial'?'pie-chart':'time')}-line"></i>
        ${status==='paid'?'Paid':(status==='partial'?'Partial':'Unpaid')}
        ${status==='partial' && lastOrder.paid != null ? ` · ${formatBDT(lastOrder.paid)} / ${formatBDT(lastOrder.total)}` : ''}
      </div>
    ` : `
      <div class="pay-toggle">
        <button type="button" class="pay-opt ${paymentStatus==='paid'?'selected-paid':''}" id="pay-paid" onclick="setPayment('paid')">
          <i class="ri-checkbox-circle-line"></i> Paid
        </button>
        <button type="button" class="pay-opt ${paymentStatus==='partial'?'selected-partial':''}" id="pay-partial" onclick="setPayment('partial')">
          <i class="ri-pie-chart-line"></i> Partial
        </button>
        <button type="button" class="pay-opt ${paymentStatus==='unpaid'?'selected-unpaid':''}" id="pay-unpaid" onclick="setPayment('unpaid')">
          <i class="ri-time-line"></i> Unpaid
        </button>
      </div>
      <div class="partial-amount-wrap ${paymentStatus==='partial'?'':'is-hidden'}" id="partial-wrap">
        <label for="partial-amount">Paid Amount (৳)</label>
        <input type="number" id="partial-amount" min="1" step="1" placeholder="e.g. 100" value="${partialAmount}"
               oninput="partialAmount=this.value">
      </div>
    `}
    <div style="margin-top:16px">
      <div class="order-total-row"><span>Subtotal</span><span>${formatBDT(subtotal)}</span></div>
      <div class="order-total-row grand"><span>Total</span><span class="val">${formatBDT(subtotal)}</span></div>
    </div>
    <div class="action-btns">
      ${confirmed ? `
        <button type="button" class="btn btn-outline" onclick="showOrderDetails()"><i class="ri-file-list-3-line"></i> Details</button>
        <button type="button" class="btn btn-print" onclick="printReceipt()"><i class="ri-printer-line"></i> Print</button>
      ` : `
        <button type="button" class="btn btn-primary" id="confirm-order-btn-mobile" onclick="placeOrder()"><i class="ri-check-line"></i> Confirm</button>
        <button type="button" class="btn btn-outline" onclick="cancelOrderSheet()"><i class="ri-close-line"></i> Cancel</button>
      `}
    </div>
  `;
}

function changeQty(id, delta) {
  if (!cart[id] || orderSheetMode === 'confirmed') return;
  cart[id].qty += delta;
  if (cart[id].qty < 1) {
    delete cart[id];
    document.getElementById(`menu-card-${id}`)?.classList.remove('selected');
  }
  updateCartBar();
  if (isDesktop()) renderDesktopCart();
  else if ($('order-sheet')?.classList.contains('open')) renderOrderSheet();
}

function setPayment(status) {
  if (orderSheetMode === 'confirmed') return;
  paymentStatus = status;

  $$('.pay-opt').forEach(b => b.classList.remove('selected-paid', 'selected-unpaid', 'selected-partial'));
  const cls = status === 'paid' ? 'selected-paid' : (status === 'partial' ? 'selected-partial' : 'selected-unpaid');
  $(`pay-${status}`)?.classList.add(cls);
  $(`dpay-${status}`)?.classList.add(cls);

  const showPartial = status === 'partial';
  $('partial-wrap')?.classList.toggle('is-hidden', !showPartial);
  $('dpartial-wrap')?.classList.toggle('is-hidden', !showPartial);

  if (showPartial) {
    setTimeout(() => {
      ($('partial-amount') || $('dpartial-amount'))?.focus();
    }, 50);
  }
}

function clearCart() {
  cart = {};
  orderSheetMode = 'checkout';
  lastOrder = null;
  paymentStatus = 'paid';
  partialAmount = '';
  $$('.menu-item-card, #pos-menu-grid .menu-manage-card').forEach(c => c.classList.remove('selected'));
  updateCartBar();
  if (isDesktop()) renderDesktopCart();
  closeOrderSheet();
  showToast('Cart cleared');
}

function placeOrder() {
  const items = Object.values(cart);
  if (!items.length) return;

  if ($('confirm-order-btn')?.classList.contains('is-loading')
    || $('confirm-order-btn-mobile')?.classList.contains('is-loading')) {
    return;
  }

  if (typeof axios === 'undefined') {
    showToast('Axios not loaded', 'error');
    return;
  }

  const total = items.reduce((s, i) => s + i.price * i.qty, 0);
  let paid = 0;

  if (paymentStatus === 'paid') {
    paid = total;
  } else if (paymentStatus === 'partial') {
    const raw = partialAmount !== '' ? partialAmount : (($('partial-amount') || $('dpartial-amount'))?.value || '');
    paid = Number(raw);
    if (!paid || paid <= 0 || paid >= total) {
      showToast('Partial amount must be > 0 and < total', 'error');
      return;
    }
  }

  const btns = [$('confirm-order-btn'), $('confirm-order-btn-mobile')].filter(Boolean);
  const btnHtml = {};
  btns.forEach(b => {
    btnHtml[b.id] = b.innerHTML;
    b.disabled = true;
    b.classList.add('is-loading');
    b.innerHTML = '<i class="ri-loader-4-line btn-spin"></i> Confirming...';
  });

  axios.post('/order/store', {
    payment_status: paymentStatus,
    paid_amount: paid,
    items: items.map(i => ({ menu_id: i.id, qty: i.qty })),
  })
  .then(function (res) {
    const data = res.data.data;
    lastOrder = {
      id: data.order_id,
      items: (data.items || []).map(i => ({
        id: i.id,
        name: i.name || i.title,
        price: Number(i.price),
        qty: i.qty,
        emoji: i.emoji || '🍽️',
      })),
      total: Number(data.total_amount),
      paid: Number(data.paid_amount),
      status: data.payment_status,
      order_status: data.order_status,
    };

    addToRecentOrders(items);
    cart = {};
    paymentStatus = 'paid';
    partialAmount = '';
    $$('.menu-item-card, #pos-menu-grid .menu-manage-card').forEach(c => c.classList.remove('selected'));
    updateCartBar();
    showToast((res.data.message || 'Order created') + ' · ' + lastOrder.id, 'success');

    if (isDesktop()) {
      orderSheetMode = 'confirmed';
      renderDesktopCart();
      closeOrderSheet();
      return;
    }

    orderSheetMode = 'confirmed';
    renderOrderSheet();
  })
  .catch(function (err) {
    const msg = err.response?.data?.message
      || err.response?.data?.errors?.paid_amount?.[0]
      || err.response?.data?.errors?.items?.[0]
      || 'Order failed';
    showToast(msg, 'error');
    btns.forEach(b => {
      if (!document.body.contains(b)) return;
      b.disabled = false;
      b.classList.remove('is-loading');
      if (btnHtml[b.id]) b.innerHTML = btnHtml[b.id];
    });
  });
}

function addToRecentOrders(items) {
  const total = items.reduce((s,i) => s + i.price * i.qty, 0);
  recentOrders.unshift({
    id:     lastOrder?.id || ('#' + (1043 + recentOrders.length)),
    name:   items[0].name + (items.length>1 ? ` +${items.length-1} more` : ''),
    items:  items.length,
    amount: total,
    status: lastOrder?.status || paymentStatus || 'unpaid',
    time:   'Just now'
  });
  renderRecentOrders();
  renderAllOrders();
}

function printReceipt() {
  const data = getReceiptPayload();
  if (!data) {
    showToast('Nothing to print', 'error');
    return;
  }

  const printEl = $('print-receipt');
  if (!printEl) return;

  // Hidden thermal token → direct system print (pick Bluetooth printer)
  printEl.innerHTML = buildThermalTokenHtml();
  printEl.setAttribute('data-ready', '1');

  setTimeout(() => {
    window.print();
    setTimeout(() => {
      printEl.removeAttribute('data-ready');
    }, 400);
  }, 50);
}

function printSavedOrder(order) {
  if (!order) {
    showToast('Nothing to print', 'error');
    return;
  }
  lastOrder = order;
  printReceipt();
}

function renderRecentOrders() {
  const list = $('recent-order-list');
  if (!list) return;
  list.innerHTML = recentOrders.slice(0,5).map(orderCardHtml).join('');
}

function renderAllOrders(filter='all') {
  const list = $('all-order-list');
  if (!list) return;
  if (document.body.dataset.page === 'orders') return;
  const filtered = filter==='all' ? recentOrders : recentOrders.filter(o => o.status===filter);
  if (!filtered.length) {
    list.innerHTML = `<div class="empty-state"><i class="ri-file-list-3-line"></i><p>No ${filter==='all'?'':filter+' '}orders found</p></div>`;
    return;
  }
  list.innerHTML = filtered.map(orderCardHtml).join('');
}

function orderCardHtml(o) {
  return `
    <div class="order-card" data-status="${o.status}">
      <div class="order-avatar" style="background:${statusBg(o.status)}">${statusEmoji(o.status)}</div>
      <div class="order-info">
        <div class="order-id">${o.id} · ${o.time}</div>
        <div class="order-name">${o.name}</div>
        <div class="order-meta">${o.items} item${o.items>1?'s':''}</div>
      </div>
      <div class="order-right">
        <div class="order-amount">${formatBDT(o.amount)}</div>
        <div class="order-badge ${badgeClass(o.status)}">${o.status.toUpperCase()}</div>
      </div>
    </div>
  `;
}

function statusBg(s)  { return { paid:'rgba(34,197,94,.15)', unpaid:'rgba(239,68,68,.15)', pending:'rgba(234,179,8,.15)' }[s]||'rgba(234,179,8,.15)'; }
function statusEmoji(s){ return s==='paid'?'✅':s==='unpaid'?'❌':'⏳'; }
function badgeClass(s) { return s==='paid'?'badge-paid':s==='unpaid'?'badge-unpaid':'badge-pending'; }


function posSearch(val) {
  const q = val.toLowerCase().trim();
  $$('#pos-menu-grid .menu-item-card, #pos-menu-grid .menu-manage-card').forEach(c => {
    const name = (c.dataset.name || '').toLowerCase();
    const sub  = (c.dataset.sub || '').toLowerCase();
    c.style.display = !q || name.includes(q) || sub.includes(q) ? '' : 'none';
  });
}

function animateCounter(el, target, prefix='') {
  if (!el) return;
  let cur = 0;
  const step = Math.max(1, Math.ceil(target / 40));
  const timer = setInterval(() => {
    cur = Math.min(cur + step, target);
    el.textContent = prefix + cur.toLocaleString();
    if (cur >= target) clearInterval(timer);
  }, 30);
}

/* -------- Profile menu -------- */
function toggleProfileMenu(e) {
  e?.stopPropagation();
  const wrap = $('header-profile');
  if (!wrap) return;
  const open = wrap.classList.toggle('open');
  wrap.querySelector('.avatar-btn')?.setAttribute('aria-expanded', open ? 'true' : 'false');
}

function closeProfileMenu() {
  const wrap = $('header-profile');
  if (!wrap) return;
  wrap.classList.remove('open');
  wrap.querySelector('.avatar-btn')?.setAttribute('aria-expanded', 'false');
}

function onProfileClick() {
  closeProfileMenu();
  window.location.href = '/profile';
}

function onLogoutClick() {
  closeProfileMenu();
  document.getElementById('logout-form')?.submit();
}

document.addEventListener('click', (e) => {
  const wrap = $('header-profile');
  if (wrap && !wrap.contains(e.target)) closeProfileMenu();
});

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') closeProfileMenu();
});

window.addEventListener('resize', () => {
  updateCartBar();
  if (isDesktop() && currentNav === 'pos') renderDesktopCart();
});

document.addEventListener('DOMContentLoaded', () => {
  currentNav = document.body.dataset.page || 'dashboard';

  if (currentNav === 'pos') {
    if (isDesktop()) renderDesktopCart();
  }
  if (currentNav === 'dashboard') {
    // Blade already rendered list; keep JS data in sync only for counters
  }
  if (currentNav === 'menu') {
    // Blade already rendered; re-bind via render only after edits
  }
  if (currentNav === 'orders') {
    // Blade already rendered; filter uses renderAllOrders
  }

  if ($('stat-orders')) {
    // Dashboard live poll owns hero values — skip fake counter wipe
  }

  $$('.cat-pill').forEach(pill => {
    pill.addEventListener('click', () => {
      // POS page handles its own filter via blade script
      if (document.body.dataset.page === 'pos') return;
      $$('.cat-pill').forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      if (typeof renderMenuGrid === 'function') renderMenuGrid(pill.dataset.filter);
    });
  });

  $$('.orders-filter .filter-pill').forEach(pill => {
    pill.addEventListener('click', () => {
      if (document.body.dataset.page === 'orders') return;
      $$('.orders-filter .filter-pill').forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      renderAllOrders(pill.dataset.filter);
    });
  });
});
