<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Simpan pesanan & redirect ke WA
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'   => 'required|string|max:100',
            'customer_phone'  => ['required', 'string', 'regex:/^(\+?62|0)8[0-9]{8,12}$/'],
            'delivery_method' => 'required|in:delivery,pickup',
            'payment_method'  => 'required|in:qris',
            'items'           => 'required|json',
            'subtotal'        => 'required|integer|min:0',
            'ongkir'          => 'required|integer|min:0',
            'total'           => 'required|integer|min:0',
        ], [
            'customer_phone.required' => 'Nomor HP wajib diisi.',
            'customer_phone.regex'    => 'Format nomor HP tidak valid. Gunakan format 08xxxxxxxxxx.',
        ]);

        $items = json_decode($request->items, true);
        if (empty($items)) {
            return response()->json(['error' => 'Keranjang kosong'], 422);
        }

        // Validasi stok sebelum order dibuat
        foreach ($items as $item) {
            $product = Product::whereRaw('LOWER(name) = ?', [strtolower($item['name'])])->first();
            if ($product) {
                $qty = (int) $item['qty'];
                if ($product->stock < $qty) {
                    return response()->json([
                        'success' => false,
                        'error'   => "Stok *{$product->name}* tidak cukup. Stok tersedia: {$product->stock}.",
                    ], 422);
                }
            }
        }

        // Hitung estimasi
        $km  = (float) $request->distance_km;
        $est = $this->getEstimasi($km);

        // Buat order
        $order = Order::create([
            'order_number'    => Order::generateOrderNumber(),
            'customer_name'   => $request->customer_name,
            'customer_phone'  => $request->customer_phone,
            'customer_address'=> $request->customer_address,
            'distance_km'     => $km,
            'subtotal'        => $request->subtotal,
            'ongkir'          => $request->ongkir,
            'total'           => $request->total,
            'payment_method'  => $request->payment_method,
            'delivery_method' => $request->delivery_method,
            'status'          => 'pending',
            'estimated_time'  => $est,
            'notes'           => trim(($request->notes ?? '') . ($request->patokan ? "\nPatokan: " . $request->patokan : '')),
        ]);

        // Simpan items & kurangi stok
        foreach ($items as $item) {
            OrderItem::create([
                'order_id'     => $order->id,
                'product_name' => $item['name'],
                'variant'      => $item['variant'] ?? null,
                'price'        => $item['price'],
                'qty'          => $item['qty'],
                'subtotal'     => $item['price'] * $item['qty'],
            ]);

            // Kurangi stok produk (cari by nama, case-insensitive)
            $product = Product::whereRaw('LOWER(name) = ?', [strtolower($item['name'])])->first();
            if ($product && $product->stock > 0) {
                $qty = (int) $item['qty'];
                $product->stock = max(0, $product->stock - $qty);
                $product->save();
            }
        }

        // Build WA message
        $waMsg = $this->buildWaMessage($order);
        $waNumber = Setting::get('whatsapp_number', '6281234567890');
        $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode($waMsg);

        return response()->json([
            'success'      => true,
            'order_number' => $order->order_number,
            'tracking_url' => route('order.tracking', $order->order_number),
            'wa_url'       => $waUrl,
        ]);
    }

    // Halaman tracking
    public function tracking(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
                      ->with('items')
                      ->firstOrFail();
        return view('tracking', compact('order'));
    }

    // API cek status (untuk polling)
    public function status(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        return response()->json([
            'status'       => $order->status,
            'status_label' => $order->status_label,
            'status_icon'  => $order->status_icon,
            'updated_at'   => $order->updated_at->diffForHumans(),
        ]);
    }

    private function getEstimasi(float $km): string
    {
        $t1km = (float) Setting::get('ongkir_1_km_max', 2);
        $t2km = (float) Setting::get('ongkir_2_km_max', 5);
        if ($km <= $t1km) return Setting::get('ongkir_1_estimasi', '10 – 15 menit');
        if ($km <= $t2km) return Setting::get('ongkir_2_estimasi', '20 – 30 menit');
        return Setting::get('ongkir_3_estimasi', '30 – 60 menit');
    }

    private function buildWaMessage(Order $order): string
    {
        $msg  = "🛒 *PESANAN BARU — Kopi Ranting*\n";
        $msg .= "━━━━━━━━━━━━━━━━━━━━\n";
        $msg .= "📋 *No. Order:* `{$order->order_number}`\n\n";

        $msg .= "🧾 *Detail Pesanan:*\n";
        foreach ($order->items as $item) {
            $variant = $item->variant ? " ({$item->variant})" : '';
            $sub     = 'Rp ' . number_format($item->subtotal, 0, ',', '.');
            $msg .= "• {$item->product_name}{$variant} ×{$item->qty} = {$sub}\n";
        }

        $msg .= "\n📦 *Metode:* ";
        $msg .= $order->delivery_method === 'delivery' ? "Diantar ke Rumah 🛵" : "Ambil di Tempat 🏪";
        $msg .= "\n👤 *Nama:* {$order->customer_name}\n";

        if ($order->delivery_method === 'delivery') {
            $msg .= "📍 *Alamat:* {$order->customer_address}\n";
            // Ambil patokan dari notes
            $patokan = '';
            if ($order->notes) {
                if (preg_match('/Patokan:\s*(.+)/u', $order->notes, $m)) {
                    $patokan = trim($m[1]);
                }
            }
            if ($patokan) $msg .= "🏠 *Patokan:* {$patokan}\n";
            $msg .= "📏 *Jarak:* {$order->distance_km} km\n";
            $msg .= "⏱ *Estimasi:* {$order->estimated_time}\n";
        }

        $msg .= "\n💳 *Pembayaran:* QRIS (bukti transfer dilampirkan)";
        
        $msg .= "\n\n💰 *Rincian Biaya:*\n";
        $msg .= "Subtotal : Rp " . number_format($order->subtotal, 0, ',', '.') . "\n";
        if ($order->ongkir > 0) {
            $msg .= "Ongkir   : Rp " . number_format($order->ongkir, 0, ',', '.') . "\n";
        }
        $msg .= "━━━━━━━━━━━━━━━━━━━━\n";
        $msg .= "*Total: Rp " . number_format($order->total, 0, ',', '.') . "* ☕\n\n";
        $msg .= "🔍 *Tracking:* " . route('order.tracking', $order->order_number) . "\n\n";
        $msg .= "Terima kasih! 🙏";

        return $msg;
    }
}