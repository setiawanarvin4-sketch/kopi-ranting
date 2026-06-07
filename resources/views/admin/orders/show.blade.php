@extends('layouts.admin')
@section('title', 'Detail Pesanan')
@section('subtitle', $order->order_number)

@section('content')
<div class="max-w-2xl">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('admin.orders.index') }}"
           class="flex items-center gap-2 text-sm text-gray-500 hover:text-[#E8591A] transition-colors">
            ← Kembali
        </a>
        @php
        $statusSvg = match($order->status) {
            'pending'    => '<circle cx="12" cy="12" r="3"/>',
            'confirmed'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
            'processing' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>',
            'delivering' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>',
            'done'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            'cancelled'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            default      => '<circle cx="12" cy="12" r="3"/>',
        };
        @endphp
        <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-bold {{ $order->status_color }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $statusSvg !!}</svg>
            {{ $order->status_label }}
        </span>
    </div>

    {{-- Info Pesanan --}}
    <div class="acard mb-5">
        <div class="flex items-center justify-between mb-5">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider">No. Order</p>
                <p class="font-mono font-bold text-[#E8591A] text-lg">{{ $order->order_number }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400">Dipesan</p>
                <p class="text-sm font-medium text-gray-600">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>

        {{-- Items --}}
        <div class="bg-[#FAF6F1] rounded-2xl p-4 mb-4">
            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">Item Pesanan</p>
            <div class="space-y-2">
                @foreach($order->items as $item)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">
                        {{ $item->product_name }}
                        @if($item->variant)<span class="text-xs text-gray-400">({{ $item->variant }})</span>@endif
                        ×{{ $item->qty }}
                    </span>
                    <span class="font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>
            <div class="border-t border-[#F0E9DF] mt-3 pt-3 space-y-1.5 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Subtotal</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->ongkir > 0)
                <div class="flex justify-between">
                    <span class="text-gray-500">Ongkir</span>
                    <span>Rp {{ number_format($order->ongkir, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between font-bold text-base pt-1 border-t border-[#F0E9DF]">
                    <span>Total</span>
                    <span class="text-[#E8591A]">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Customer Info --}}
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div>
                <p class="text-xs text-gray-400 mb-1">Nama</p>
                <p class="font-medium">{{ $order->customer_name }}</p>
            </div>
            @if($order->customer_phone)
            <div>
                <p class="text-xs text-gray-400 mb-1">No. HP</p>
                @php
                    $cleanPhone = preg_replace('/[^0-9]/', '', $order->customer_phone);
                    if (str_starts_with($cleanPhone, '0')) $cleanPhone = '62' . substr($cleanPhone, 1);
                @endphp
                <a href="https://wa.me/{{ $cleanPhone }}" target="_blank"
                   class="font-medium text-green-600 hover:underline flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    </svg>
                    {{ $order->customer_phone }}
                </a>
            </div>
            @endif
            <div>
                <p class="text-xs text-gray-400 mb-1">Pembayaran</p>
                <p class="font-medium">
                    {!! match($order->payment_method) {
                        'qris' => '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg> QRIS',
                        'transfer' => '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg> Transfer',
                        'cod' => '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg> COD',
                        default => $order->payment_method
                    } !!}
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Metode</p>
                <p class="font-medium">{!! $order->delivery_method === 'delivery' ? '<svg class="w-4 h-4 inline text-orange-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg> Delivery' : '<svg class="w-4 h-4 inline text-blue-600"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg> Pickup' !!}</p>
            </div>
            @if($order->estimated_time)
            <div>
                <p class="text-xs text-gray-400 mb-1">Estimasi</p>
                <p class="font-medium">{{ $order->estimated_time }}</p>
            </div>
            @endif
            @if($order->customer_address)
            <div class="col-span-2">
                <p class="text-xs text-gray-400 mb-1">Alamat</p>
                <p class="font-medium">{{ $order->customer_address }}</p>
            </div>
            @endif
            @if($order->notes)
            <div class="col-span-2">
                <p class="text-xs text-gray-400 mb-1">Catatan / Patokan</p>
                <p class="font-medium text-gray-600 whitespace-pre-line">{!! nl2br(e(str_replace('
', "
", $order->notes))) !!}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Update Status --}}
    @if(!in_array($order->status, ['done', 'cancelled']))
    <div class="acard mb-5" id="update-status-card">
        <h3 class="font-bold text-sm text-[#0D0D0D] mb-4">Update Status Pesanan</h3>
        <div class="grid grid-cols-2 gap-2">
            @php
            $isPickup = $order->delivery_method === 'pickup';
            if ($isPickup) {
                $nextStatuses = match($order->status) {
                    'pending'    => [['confirmed','Konfirmasi'],['cancelled','Batalkan']],
                    'confirmed'  => [['processing','Mulai Proses'],['cancelled','Batalkan']],
                    'processing' => [['done','Siap Diambil']],
                    default      => [],
                };
            } else {
                $nextStatuses = match($order->status) {
                    'pending'    => [['confirmed','Konfirmasi'],['cancelled','Batalkan']],
                    'confirmed'  => [['processing','Mulai Proses'],['cancelled','Batalkan']],
                    'processing' => [['delivering','Kirim'],['cancelled','Batalkan']],
                    'delivering' => [['done','Selesai']],
                    default      => [],
                };
            }
            @endphp

            @foreach($nextStatuses as $s)
            <button onclick="updateOrderStatus('{{ $s[0] }}')"
                    class="flex items-center justify-center gap-2 py-3 px-4 rounded-2xl text-sm font-bold transition-all
                           {{ $s[0] === 'cancelled' ? 'bg-red-50 text-red-600 hover:bg-red-100' : 'bg-[#E8591A]/10 text-[#E8591A] hover:bg-[#E8591A] hover:text-white' }}">
                @if($s[0] === 'confirmed')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                @elseif($s[0] === 'processing')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                @elseif($s[0] === 'delivering')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                @elseif($s[0] === 'done')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @elseif($s[0] === 'cancelled')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                @endif
                {{ $s[1] }}
            </button>
            @endforeach
        </div>

        {{-- Cancel reason --}}
        <div id="cancel-reason-wrap" class="hidden mt-3">
            <textarea id="cancel-reason" rows="2" placeholder="Alasan pembatalan..."
                      class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm resize-none focus:outline-none focus:border-red-400"></textarea>
        </div>
    </div>
    @endif

    {{-- Hapus Order --}}
    <div class="acard mb-5 border border-red-100">
        <h3 class="font-bold text-sm text-red-600 mb-3"><svg class="w-4 h-4 inline text-red-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg> Danger Zone</h3>
        <p class="text-xs text-gray-400 mb-3">
            Menghapus pesanan akan menghapus semua data permanen dan tidak bisa dikembalikan.
        </p>
        <form method="POST" action="{{ route('admin.orders.destroy', $order) }}"
              onsubmit="return confirm('YAKIN hapus pesanan {{ $order->order_number }}? Tidak bisa dikembalikan!')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="w-full bg-red-50 hover:bg-red-500 hover:text-white text-red-600
                           font-bold text-sm py-2.5 rounded-xl border border-red-200 transition-all">
                <svg class="w-4 h-4 inline text-red-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg> Hapus Pesanan Permanen
            </button>
        </form>
    </div>

    {{-- Tracking link --}}
    <div class="acard">
        <p class="text-xs text-gray-400 mb-2">Link Tracking Customer</p>
        <div class="flex gap-2">
            <input type="text" readonly
                   value="{{ route('order.tracking', $order->order_number) }}"
                   class="flex-1 bg-[#FAF6F1] border border-[#F0E9DF] rounded-xl px-3 py-2 text-xs font-mono">
            <button onclick="navigator.clipboard.writeText('{{ route('order.tracking', $order->order_number) }}')"
                    class="bg-[#E8591A]/10 text-[#E8591A] px-4 py-2 rounded-xl text-xs font-bold hover:bg-[#E8591A]/20 transition-colors">
                Copy
            </button>
        </div>
    </div>
</div>

<script>
// Data pesanan
var ORDER_METHOD = @json($order->delivery_method);
var ORDER_PHONE  = @json($order->customer_phone ?? '');
var ORDER_NAME   = @json($order->customer_name);
var ORDER_NUMBER = @json($order->order_number);
var ORDER_TRACK  = @json(route('order.tracking', $order->order_number));
var UPDATE_URL   = @json(route('admin.orders.update-status', $order));
var CSRF_TOKEN   = document.querySelector('meta[name="csrf-token"]').content;

function updateOrderStatus(status) {
    if (status === 'cancelled') {
        document.getElementById('cancel-reason-wrap').classList.remove('hidden');
        if (!confirm('Yakin batalkan pesanan ini?')) return;
    }

    var cancelReason = document.getElementById('cancel-reason') ? document.getElementById('cancel-reason').value : '';

    // Disable semua button
    document.querySelectorAll('#update-status-card button').forEach(function(b){ b.disabled = true; });

    fetch(UPDATE_URL, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
        body: JSON.stringify({ status: status, cancel_reason: cancelReason })
    })
    .then(function(r){ return r.json(); })
    .then(function(data){
        if (data.success) {
            // Auto WA ke customer untuk status penting
            var shouldNotify = (ORDER_METHOD === 'pickup' && status === 'done') ||
                               (ORDER_METHOD === 'delivery' && (status === 'delivering' || status === 'done')) ||
                               status === 'cancelled';

            if (shouldNotify && ORDER_PHONE) {
                var msg = buildWaMsg(status);
                var cleanPhone = ORDER_PHONE.replace(/[^0-9]/g, '');
                if (cleanPhone.startsWith('0')) cleanPhone = '62' + cleanPhone.substring(1);
                window.open('https://wa.me/' + cleanPhone + '?text=' + encodeURIComponent(msg), '_blank');
            }
            window.location.reload();
        } else {
            alert('Gagal update status.');
            document.querySelectorAll('#update-status-card button').forEach(function(b){ b.disabled = false; });
        }
    })
    .catch(function(e){
        alert('Error: ' + e.message);
        document.querySelectorAll('#update-status-card button').forEach(function(b){ b.disabled = false; });
    });
}

function buildWaMsg(status) {
    var icons  = { confirmed:'✅', processing:'👨‍🍳', delivering:'🛵', done:'🎉', cancelled:'❌' };
    var labels = { confirmed:'Dikonfirmasi', processing:'Sedang Diproses', delivering:'Dalam Pengiriman', done:'Selesai', cancelled:'Dibatalkan' };
    var msg = (icons[status] || '📋') + ' *Update Pesanan Kopi Ranting*\n';
    msg += '━━━━━━━━━━━━━━━\n';
    msg += 'Halo ' + ORDER_NAME + '! 👋\n';
    msg += 'No. Order: *' + ORDER_NUMBER + '*\n';
    msg += 'Status: *' + (labels[status] || status) + '*\n\n';
    if (ORDER_METHOD === 'pickup' && status === 'done') {
        msg += '☕ Pesanan kamu sudah siap!\nSilakan datang ke toko untuk mengambil pesanan.\nKami tunggu di Kopi Ranting! 🏪\n';
    } else if (status === 'delivering') {
        msg += '🛵 Pesanan kamu sedang dalam perjalanan!\nPesanan akan segera tiba di lokasi kamu.\n';
    } else if (status === 'done') {
        msg += '🎉 Pesanan kamu sudah tiba!\nSelamat menikmati ☕\nTerima kasih sudah memesan di Kopi Ranting!\n';
    } else if (status === 'cancelled') {
        msg += '❌ Maaf, pesanan kamu dibatalkan.\nHubungi kami untuk info lebih lanjut.\n';
    }
    msg += '\n🔍 Tracking: ' + ORDER_TRACK;
    return msg;
}
</script>

@endsection
