<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hour = (int) now()->format('G');
        $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
        $greetingIcon = $hour < 17 ? '☀️' : '🌙';
        $adminName = auth()->user()?->name ?: 'Admin';

        $payload = $this->buildDashboardData();

        return view('admin.dashboard.index', array_merge($payload, compact(
            'greeting',
            'greetingIcon',
            'adminName'
        )));
    }

    public function live()
    {
        return response()->json([
            'success' => true,
            'data'    => $this->buildDashboardData(),
        ]);
    }

    private function buildDashboardData(): array
    {
        $todayStart = now()->copy()->startOfDay();
        $todayEnd = now()->copy()->endOfDay();
        $yesterdayStart = now()->copy()->subDay()->startOfDay();
        $yesterdayEnd = now()->copy()->subDay()->endOfDay();

        $todayOrders = Order::query()
            ->where('order_status', '!=', OrderStatus::Cancelled)
            ->whereBetween('created_at', [$todayStart, $todayEnd]);

        $ordersCount = (clone $todayOrders)->count();
        $revenue = (float) (clone $todayOrders)->sum('paid_amount');
        $paidCount = (clone $todayOrders)->where('payment_status', PaymentStatus::Paid)->count();
        $unpaidCount = (clone $todayOrders)->where('payment_status', PaymentStatus::Unpaid)->count();
        $partialCount = (clone $todayOrders)->where('payment_status', PaymentStatus::Partial)->count();

        $itemsSold = (int) OrderItem::query()
            ->whereHas('order', function ($q) use ($todayStart, $todayEnd) {
                $q->where('order_status', '!=', OrderStatus::Cancelled)
                    ->whereBetween('created_at', [$todayStart, $todayEnd]);
            })
            ->sum('qty');

        $yesterdayOrdersCount = Order::query()
            ->where('order_status', '!=', OrderStatus::Cancelled)
            ->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])
            ->count();

        $yesterdayRevenue = (float) Order::query()
            ->where('order_status', '!=', OrderStatus::Cancelled)
            ->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])
            ->sum('paid_amount');

        $menuCount = Menu::count();
        $menuAvailable = Menu::where('status', true)->count();

        $paidRate = $ordersCount > 0 ? round(($paidCount / $ordersCount) * 100, 1) : 0;
        $unpaidRate = $ordersCount > 0 ? round(($unpaidCount / $ordersCount) * 100, 1) : 0;

        $stats = [
            'orders'         => $ordersCount,
            'revenue'        => $revenue,
            'items_sold'     => $itemsSold,
            'paid'           => $paidCount,
            'unpaid'         => $unpaidCount,
            'partial'        => $partialCount,
            'menu_count'     => $menuCount,
            'menu_available' => $menuAvailable,
            'paid_rate'      => $paidRate,
            'unpaid_rate'    => $unpaidRate,
            'orders_trend'   => $this->percentChange($ordersCount, $yesterdayOrdersCount),
            'revenue_trend'  => $this->percentChange($revenue, $yesterdayRevenue),
        ];

        $allOrders = Order::query()->where('order_status', '!=', OrderStatus::Cancelled);
        $lifeOrders = (clone $allOrders)->count();
        $lifeRevenue = (float) (clone $allOrders)->sum('paid_amount');
        $lifePaid = (clone $allOrders)->where('payment_status', PaymentStatus::Paid)->count();
        $lifeUnpaid = (clone $allOrders)->where('payment_status', PaymentStatus::Unpaid)->count();
        $lifePartial = (clone $allOrders)->where('payment_status', PaymentStatus::Partial)->count();
        $lifeItems = (int) OrderItem::query()
            ->whereHas('order', fn ($q) => $q->where('order_status', '!=', OrderStatus::Cancelled))
            ->sum('qty');

        $lifetime = [
            'orders'      => $lifeOrders,
            'revenue'     => $lifeRevenue,
            'paid'        => $lifePaid,
            'unpaid'      => $lifeUnpaid,
            'partial'     => $lifePartial,
            'items_sold'  => $lifeItems,
            'paid_rate'   => $lifeOrders > 0 ? round(($lifePaid / $lifeOrders) * 100, 1) : 0,
            'unpaid_rate' => $lifeOrders > 0 ? round(($lifeUnpaid / $lifeOrders) * 100, 1) : 0,
        ];

        $recentOrders = Order::with('items')
            ->latest()
            ->limit(5)
            ->get()
            ->map(function (Order $order) {
                $items = $order->items;
                $first = $items->first();
                $extra = max(0, $items->count() - 1);
                $name = $first
                    ? ($first->title.($extra > 0 ? " +{$extra} more" : ''))
                    : 'Empty order';

                $status = $order->payment_status instanceof PaymentStatus
                    ? $order->payment_status->value
                    : (string) $order->payment_status;

                return [
                    'id'     => $order->order_id,
                    'name'   => $name,
                    'items'  => (int) $items->sum('qty'),
                    'amount' => (float) $order->total_amount,
                    'status' => $status,
                    'time'   => $order->created_at?->diffForHumans() ?? '',
                ];
            })
            ->values();

        $popularRows = OrderItem::query()
            ->select(
                'order_items.menu_id',
                'order_items.title',
                DB::raw('MAX(order_items.price) as price'),
                DB::raw('SUM(order_items.qty) as sold_qty')
            )
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.order_status', '!=', OrderStatus::Cancelled->value)
            ->whereBetween('orders.created_at', [$todayStart, $todayEnd])
            ->groupBy('order_items.menu_id', 'order_items.title')
            ->orderByDesc('sold_qty')
            ->limit(5)
            ->get();

        $menusById = Menu::whereIn('id', $popularRows->pluck('menu_id')->filter())->get()->keyBy('id');

        $popularItems = $popularRows->map(function ($row) use ($menusById) {
            $menu = $row->menu_id ? ($menusById[$row->menu_id] ?? null) : null;

            return [
                'title' => $row->title,
                'price' => (float) $row->price,
                'sold'  => (int) $row->sold_qty,
                'image' => $menu?->image ? asset('admin/images/'.$menu->image) : null,
            ];
        })->values();

        $fingerprint = md5(json_encode([
            'orders' => $ordersCount,
            'revenue' => $revenue,
            'paid' => $paidCount,
            'unpaid' => $unpaidCount,
            'partial' => $partialCount,
            'items' => $itemsSold,
            'life' => $lifeOrders.'-'.$lifeRevenue.'-'.$lifePaid.'-'.$lifeUnpaid,
            'recent' => $recentOrders->pluck('id')->implode(','),
            'popular' => $popularItems->map(fn ($i) => $i['title'].':'.$i['sold'])->implode(','),
            'menu' => $menuCount,
        ]));

        return [
            'stats'         => $stats,
            'lifetime'      => $lifetime,
            'recentOrders'  => $recentOrders,
            'popularItems'  => $popularItems,
            'fingerprint'   => $fingerprint,
            'server_time'   => now()->format('l, F j · h:i A'),
        ];
    }

    private function percentChange(float|int $today, float|int $yesterday): array
    {
        if ($yesterday <= 0) {
            return [
                'value' => $today > 0 ? 100 : 0,
                'up'    => $today >= 0,
            ];
        }

        $change = round((($today - $yesterday) / $yesterday) * 100, 1);

        return [
            'value' => abs($change),
            'up'    => $change >= 0,
        ];
    }
}
