<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        return view('admin.order.index');
    }

    public function list(Request $request)
    {
        $query = Order::with('items')->latest();

        if ($request->filled('payment_status') && $request->payment_status !== 'all') {
            $query->where('payment_status', $request->payment_status);
        }

        $paginator = $query->paginate(20);

        $data = $paginator->getCollection()->map(function (Order $order) {
                return [
                    'id'             => $order->id,
                    'order_id'       => $order->order_id,
                    'order_status'   => $order->order_status instanceof OrderStatus
                        ? $order->order_status->value
                        : $order->order_status,
                    'payment_status' => $order->payment_status instanceof PaymentStatus
                        ? $order->payment_status->value
                        : $order->payment_status,
                'total_amount'   => $order->total_amount,
                'paid_amount'    => $order->paid_amount,
                'due_amount'     => round((float) $order->total_amount - (float) $order->paid_amount, 2),
                'items_count'    => $order->items->sum('qty'),
                'items'          => $order->items->map(fn ($i) => [
                    'title'    => $i->title,
                    'price'    => $i->price,
                    'qty'      => $i->qty,
                    'subtotal' => $i->subtotal,
                ])->values(),
                'time'           => $order->created_at?->diffForHumans() ?? '',
                'created_at'     => $order->created_at?->format('d M Y, h:i A') ?? '',
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data'    => $data,
            'meta'    => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_status'  => ['required', Rule::enum(PaymentStatus::class)],
            'paid_amount'     => 'nullable|numeric|min:0',
            'items'           => 'required|array|min:1',
            'items.*.menu_id' => 'required|integer|exists:menus,id',
            'items.*.qty'     => 'required|integer|min:1',
        ]);

        try {
            $order = DB::transaction(function () use ($request) {
                $lines = [];
                $total = 0;

                foreach ($request->items as $row) {
                    $menu = Menu::findOrFail($row['menu_id']);
                    $qty = (int) $row['qty'];
                    $subtotal = round((float) $menu->price * $qty, 2);
                    $total += $subtotal;

                    $lines[] = [
                        'menu_id'  => $menu->id,
                        'title'    => $menu->title,
                        'price'    => $menu->price,
                        'qty'      => $qty,
                        'subtotal' => $subtotal,
                    ];
                }

                $total = round($total, 2);
                $paymentStatus = PaymentStatus::from($request->payment_status);
                $paidAmount = 0;

                if ($paymentStatus === PaymentStatus::Paid) {
                    $paidAmount = $total;
                } elseif ($paymentStatus === PaymentStatus::Partial) {
                    $paidAmount = round((float) $request->paid_amount, 2);
                    if ($paidAmount <= 0 || $paidAmount >= $total) {
                        throw ValidationException::withMessages([
                            'paid_amount' => ['Partial amount must be greater than 0 and less than total'],
                        ]);
                    }
                }

                $order = Order::create([
                    'order_id'       => $this->generateOrderId(),
                    'order_status'   => OrderStatus::Confirmed,
                    'payment_status' => $paymentStatus,
                    'total_amount'   => $total,
                    'paid_amount'    => $paidAmount,
                ]);

                foreach ($lines as $line) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id'  => $line['menu_id'],
                        'title'    => $line['title'],
                        'price'    => $line['price'],
                        'qty'      => $line['qty'],
                        'subtotal' => $line['subtotal'],
                    ]);
                }

                return $order->fresh('items');
            });

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data'    => [
                    'id'             => $order->id,
                    'order_id'       => $order->order_id,
                    'order_status'   => $order->order_status instanceof OrderStatus
                        ? $order->order_status->value
                        : $order->order_status,
                    'payment_status' => $order->payment_status instanceof PaymentStatus
                        ? $order->payment_status->value
                        : $order->payment_status,
                    'total_amount'   => $order->total_amount,
                    'paid_amount'    => $order->paid_amount,
                    'items'          => $order->items->map(fn ($i) => [
                        'id'       => $i->menu_id,
                        'name'     => $i->title,
                        'title'    => $i->title,
                        'price'    => $i->price,
                        'qty'      => $i->qty,
                        'subtotal' => $i->subtotal,
                        'emoji'    => '🍽️',
                    ]),
                ],
            ]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        if (strtolower((string) Auth::user()?->role) !== 'super admin') {
            return response()->json([
                'success' => false,
                'message' => 'Only super admin can delete orders',
            ], 403);
        }

        $order = Order::findOrFail($id);
        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Order deleted',
        ]);
    }

    private function generateOrderId(): string
    {
        do {
            $code = 'SBH-'.str_pad((string) random_int(10000, 99999), 5, '0', STR_PAD_LEFT);
        } while (Order::where('order_id', $code)->exists());

        return $code;
    }
}
