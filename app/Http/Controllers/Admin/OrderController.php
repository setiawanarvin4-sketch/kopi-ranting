<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function destroy(Order $order)
    {
        $order->items()->delete();
        $order->delete();
        return redirect()->route('admin.orders.index')
                        ->with('success', 'Pesanan ' . $order->order_number . ' berhasil dihapus.');
    }

    public function index(Request $request)
    {
        $query = Order::with('items')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('order_number', 'like', '%'.$request->search.'%')
                  ->orWhere('customer_name', 'like', '%'.$request->search.'%');
            });
        }

        $orders = $query->paginate(500)->withQueryString(); // Ambil banyak untuk client-side filter

        $stats = [
            'pending'    => Order::where('status', 'pending')->count(),
            'confirmed'  => Order::where('status', 'confirmed')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'delivering' => Order::where('status', 'delivering')->count(),
            'done_today' => Order::where('status', 'done')->whereDate('updated_at', today())->count(),
            'revenue_today' => Order::where('status', 'done')->whereDate('updated_at', today())->sum('total'),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function show(Order $order)
    {
        $order->load('items');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,delivering,done,cancelled',
        ]);

        $oldStatus = $order->status;
        $order->update([
            'status'        => $request->status,
            'cancel_reason' => $request->cancel_reason,
        ]);

        // Kirim notifikasi WA ke customer jika ada nomor HP
        if ($order->customer_phone) {
            $waMsg = $this->buildStatusWaMessage($order);
            $waUrl = 'https://wa.me/' . $order->customer_phone . '?text=' . urlencode($waMsg);
            return response()->json([
                'success' => true,
                'wa_url'  => $waUrl,
                'message' => 'Status berhasil diupdate',
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Status berhasil diupdate']);
    }

    // API untuk polling pesanan baru
    public function poll()
    {
        $pending = Order::where('status', 'pending')
                        ->with('items')
                        ->latest()
                        ->take(5)
                        ->get()
                        ->map(function($o) {
                            return [
                                'id'           => $o->id,
                                'order_number' => $o->order_number,
                                'customer'     => $o->customer_name,
                                'total'        => 'Rp ' . number_format($o->total, 0, ',', '.'),
                                'method'       => $o->delivery_method,
                                'payment'      => $o->payment_method,
                                'items_count'  => $o->items->sum('qty'),
                                'created_at'   => $o->created_at->diffForHumans(),
                                'show_url'     => route('admin.orders.show', $o),
                            ];
                        });

        return response()->json([
            'pending_count' => Order::where('status', 'pending')->count(),
            'orders'        => $pending,
        ]);
    }

    private function buildStatusWaMessage(Order $order): string
    {
        $icon = $order->status_icon;
        $label = $order->status_label;

        $msg  = "{$icon} *Update Pesanan Kopi Ranting*\n";
        $msg .= "━━━━━━━━━━━━━━━\n";
        $msg .= "No. Order: *{$order->order_number}*\n";
        $msg .= "Status: *{$label}*\n\n";

        $msg .= match($order->status) {
            'confirmed'  => "✅ Pesanan kamu sudah dikonfirmasi!\nEstimasi: {$order->estimated_time}\n",
            'processing' => "👨‍🍳 Pesanan kamu sedang diproses barista kami!\n",
            'delivering' => "🛵 Pesanan kamu sedang dalam perjalanan!\nEstimasi tiba: {$order->estimated_time}\n",
            'done'       => "🎉 Pesanan kamu sudah tiba! Selamat menikmati ☕\nTerima kasih sudah memesan di Kopi Ranting!\n",
            'cancelled'  => "❌ Pesanan kamu dibatalkan.\nAlasan: {$order->cancel_reason}\nHubungi kami untuk info lebih lanjut.\n",
            default      => "",
        };

        $msg .= "\n🔍 Tracking: " . route('order.tracking', $order->order_number);
        return $msg;
    }
}