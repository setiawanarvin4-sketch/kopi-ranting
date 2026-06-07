@extends('layouts.admin')
@section('title', 'Pesanan')
@section('subtitle', 'Kelola semua pesanan masuk')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="acard">
        <p class="text-2xl font-black text-amber-600" id="pending-count">{{ $stats['pending'] }}</p>
        <p class="text-xs text-gray-400 mt-1"><span class="inline-block w-2 h-2 rounded-full bg-amber-400 mr-1"></span> Menunggu</p>
    </div>
    <div class="acard">
        <p class="text-2xl font-black text-purple-600">{{ $stats['processing'] }}</p>
        <p class="text-xs text-gray-400 mt-1"><svg class="w-4 h-4 inline text-purple-600"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg> Diproses</p>
    </div>
    <div class="acard">
        <p class="text-2xl font-black text-green-600">{{ $stats['done_today'] }}</p>
        <p class="text-xs text-gray-400 mt-1"><svg class="w-4 h-4 inline text-green-600"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Selesai Hari Ini</p>
    </div>
    <div class="acard">
        <p class="text-2xl font-black text-[#E8591A]">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Pendapatan Hari Ini</p>
    </div>
</div>

{{-- Filter (pure client-side, no reload) --}}
<div class="bg-white rounded-2xl border border-[#F0E9DF] p-4 mb-5">
    <div class="flex gap-3 flex-wrap">
        {{-- Dropdown status --}}
        <div class="relative">
            <select id="order-status-filter"
                    onchange="filterOrders()"
                    style="-webkit-appearance:none;-moz-appearance:none;appearance:none;"
                    class="pl-4 pr-10 py-2.5 border-2 border-gray-200 rounded-xl text-sm font-medium
                           focus:outline-none focus:border-[#E8591A] transition-colors bg-white cursor-pointer min-w-[160px]">
                <option value="">Semua Status</option>
                <option value="pending">Menunggu Konfirmasi</option>
                <option value="confirmed">Dikonfirmasi</option>
                <option value="processing">Sedang Diproses</option>
                <option value="delivering">Dalam Pengiriman</option>
                <option value="done">Selesai</option>
                <option value="cancelled">Dibatalkan</option>
            </select>
            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
        {{-- Search realtime --}}
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
            </svg>
            <input type="text" id="order-search"
                   placeholder="Cari nama / no. order..."
                   oninput="filterOrders()"
                   class="w-full pl-10 pr-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm
                          focus:outline-none focus:border-[#E8591A] transition-colors">
        </div>
    </div>
    <p id="order-count" class="text-xs text-gray-400 mt-2"></p>
</div>

{{-- Tabel --}}
<div class="bg-white rounded-2xl border border-[#F0E9DF] overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-[#FAF6F1] border-b border-[#F0E9DF]">
            <tr>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-400 uppercase">No. Order</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-400 uppercase">Customer</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-400 uppercase hidden md:table-cell">Metode</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-400 uppercase hidden md:table-cell">Total</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-400 uppercase">Status</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-400 uppercase hidden md:table-cell">Waktu</th>
                <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-400 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#FAF6F1]">
            @forelse($orders as $order)
            <tr class="order-row hover:bg-[#FAF6F1] transition-colors {{ $order->status === 'pending' ? 'bg-amber-50/50' : '' }}"
                data-customer="{{ strtolower($order->customer_name) }}"
                data-order="{{ strtolower($order->order_number) }}"
                data-status="{{ $order->status }}">
                <td class="px-5 py-4">
                    <span class="font-mono text-xs font-bold text-[#E8591A]">{{ $order->order_number }}</span>
                </td>
                <td class="px-5 py-4">
                    <p class="font-semibold text-[#0D0D0D]">{{ $order->customer_name }}</p>
                    <p class="text-xs text-gray-400">{{ $order->items->sum('qty') }} item</p>
                </td>
                <td class="px-5 py-4 hidden md:table-cell">
                    <span class="text-xs">
                        {!! $order->delivery_method === 'delivery' ? '<svg class="w-4 h-4 inline text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg> Delivery' : '<svg class="w-4 h-4 inline text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg> Pickup' !!}
                    </span>
                </td>
                <td class="px-5 py-4 hidden md:table-cell font-bold text-[#0D0D0D]">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                </td>
                <td class="px-5 py-4">
                    @php
                    $dotHex = match($order->status) {
                        'pending'    => '#f59e0b',
                        'confirmed'  => '#3b82f6',
                        'processing' => '#a855f7',
                        'delivering' => '#f97316',
                        'done'       => '#22c55e',
                        'cancelled'  => '#ef4444',
                        default      => '#9ca3af',
                    };
                    @endphp
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $order->status_color }}">
                        <span class="w-2 h-2 rounded-full flex-shrink-0" style="background-color: {{ $dotHex }}"></span>
                        {{ $order->status_label }}
                    </span>
                </td>
                <td class="px-5 py-4 hidden md:table-cell text-xs text-gray-400">
                    {{ $order->created_at->diffForHumans() }}
                </td>
                <td class="px-5 py-4 text-right">
                    <a href="{{ route('admin.orders.show', $order) }}"
                       class="text-xs bg-[#E8591A]/10 hover:bg-[#E8591A] hover:text-white text-[#E8591A]
                              px-3 py-1.5 rounded-xl transition-colors font-semibold">
                        Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-5 py-16 text-center text-gray-400">
                    <div class="text-4xl mb-2"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
                    <p>Belum ada pesanan</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-4 border-t border-[#F0E9DF]" id="pagination-wrap">
        {{ $orders->links() }}
    </div>
</div>

{{-- Notifikasi pesanan baru --}}
<div id="new-order-alert"
     class="hidden fixed top-20 right-4 z-50 bg-white rounded-2xl shadow-2xl border border-[#F0E9DF] p-4 max-w-sm">
    <div class="flex items-start gap-3">
        <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0 text-xl"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg></div>
        <div class="flex-1">
            <p class="font-bold text-sm text-[#0D0D0D]">Pesanan Baru Masuk!</p>
            <p id="new-order-info" class="text-xs text-gray-500 mt-0.5"></p>
        </div>
        <button onclick="document.getElementById('new-order-alert').classList.add('hidden')"
                class="text-gray-400 hover:text-gray-600">&times;</button>
    </div>
    <button onclick="window.location.reload()"
            class="mt-3 w-full bg-[#E8591A] text-white text-xs font-bold py-2 rounded-xl">
        Lihat Pesanan
    </button>
</div>

@push('scripts')
<script>
var lastPendingCount = {{ $stats['pending'] }};
var lastOrderIds     = [];
var notifPermission  = false;

// Minta izin notifikasi browser saat halaman dibuka
if ('Notification' in window) {
    Notification.requestPermission().then(function(p) {
        notifPermission = (p === 'granted');
    });
}

// Bunyi notifikasi: dua nada pendek (ding-dong)
function playNotifSound() {
    try {
        var ctx  = new (window.AudioContext || window.webkitAudioContext)();

        function beep(freq, start, dur) {
            var osc  = ctx.createOscillator();
            var gain = ctx.createGain();
            osc.type = 'sine';
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.setValueAtTime(freq, ctx.currentTime + start);
            gain.gain.setValueAtTime(0, ctx.currentTime + start);
            gain.gain.linearRampToValueAtTime(0.35, ctx.currentTime + start + 0.01);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + start + dur);
            osc.start(ctx.currentTime + start);
            osc.stop(ctx.currentTime + start + dur);
        }

        beep(1047, 0,    0.18); // C6 — ding
        beep(784,  0.22, 0.28); // G5 — dong
    } catch(e) {}
}

// Tampilkan toast notifikasi di halaman
function showToast(customer, total, orderUrl) {
    var toast = document.getElementById('new-order-alert');
    var info  = document.getElementById('new-order-info');
    if (info)  info.textContent = customer + ' — ' + total;
    if (toast) {
        toast.classList.remove('hidden');
        // Auto hide after 8 detik
        clearTimeout(window._toastTimer);
        window._toastTimer = setTimeout(function() {
            toast.classList.add('hidden');
        }, 8000);
    }
}

// Browser notification
function showBrowserNotif(customer, total) {
    if (!notifPermission) return;
    try {
        new Notification('Pesanan Baru! — Kopi Ranting', {
            body: customer + '  |  ' + total,
            icon: '/favicon.ico',
            tag:  'new-order',
        });
    } catch(e) {}
}

// ── Filter pesanan (pure client-side, no reload) ──────────────────────────
function filterOrders() {
    var search = (document.getElementById('order-search').value || '').toLowerCase().trim();
    var status = (document.getElementById('order-status-filter').value || '').toLowerCase();
    var rows   = document.querySelectorAll('tbody tr.order-row');
    var visible = 0;

    rows.forEach(function(row) {
        var name = (row.dataset.customer || '').toLowerCase();
        var num  = (row.dataset.order || '').toLowerCase();
        var st   = (row.dataset.status || '').toLowerCase();

        var matchSearch = !search || name.includes(search) || num.includes(search);
        var matchStatus = !status || st === status;

        if (matchSearch && matchStatus) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });

    // Update counter dan sembunyikan pagination saat filter aktif
    var total = rows.length;
    var countEl = document.getElementById('order-count');
    var pagEl   = document.getElementById('pagination-wrap');
    var isFiltered = search || status;

    if (countEl) countEl.textContent = isFiltered ? ('Menampilkan ' + visible + ' dari ' + total + ' pesanan') : '';
    if (pagEl)   pagEl.style.display = isFiltered ? 'none' : '';
}

// Polling setiap 8 detik
setInterval(function() {
    fetch('{{ route('admin.orders.poll') }}')
        .then(function(r){ return r.json(); })
        .then(function(data){
            // Update pending badge di sidebar/header
            var badge = document.getElementById('pending-count');
            if (badge) badge.textContent = data.pending_count;

            // Cek apakah ada order baru (bukan hanya pending count bertambah)
            var newIds = (data.orders || []).map(function(o){ return o.id || o.order_number; });
            var isNew  = data.pending_count > lastPendingCount;

            // Fallback cek ID baru
            if (!isNew && newIds.length > 0 && lastOrderIds.length > 0) {
                isNew = newIds.some(function(id){ return lastOrderIds.indexOf(id) === -1; });
            }

            if (isNew && data.orders && data.orders.length > 0) {
                var latest = data.orders[0];
                playNotifSound();
                showToast(latest.customer, latest.total, latest.show_url || '#');
                showBrowserNotif(latest.customer, latest.total);
            }

            lastPendingCount = data.pending_count;
            lastOrderIds     = newIds;
        })
        .catch(function(){});
}, 8000);
</script>
@endpush

@endsection