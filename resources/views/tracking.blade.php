@extends('layouts.app')
@section('title', 'Tracking Pesanan ' . $order->order_number)
@section('navbar_extra_class', 'navbar-solid')

@section('content')
<div class="min-h-screen bg-[#FAF6F1] pt-24 pb-16">
    <div class="max-w-lg mx-auto px-4">

        {{-- Header --}}
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-[#E8591A]/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <span class="text-3xl"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h1a4 4 0 010 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8zm5-4h.01M11 4h.01"/></svg></span>
            </div>
            <h1 class="font-bold text-2xl text-[#0D0D0D]"
                style="font-family:'Cormorant Garamond',serif;">
                Tracking Pesanan
            </h1>
            <p class="text-gray-500 text-sm mt-1">{{ $order->order_number }}</p>
        </div>

        {{-- Status Card --}}
        <div class="bg-white rounded-3xl border border-[#F0E9DF] shadow-sm overflow-hidden mb-5">
            <div class="p-6 border-b border-[#F0E9DF]">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Status Pesanan</p>
                        @php
                        $badgeDotHex = match($order->status) {
                            'pending'    => '#f59e0b',
                            'confirmed'  => '#3b82f6',
                            'processing' => '#a855f7',
                            'delivering' => '#f97316',
                            'done'       => '#22c55e',
                            'cancelled'  => '#ef4444',
                            default      => '#9ca3af',
                        };
                        @endphp
                        <div id="status-badge"
                             class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-bold {{ $order->status_color }}">
                            <span id="status-icon" class="w-2 h-2 rounded-full flex-shrink-0"
                                  style="background-color: {{ $badgeDotHex }}"></span>
                            <span id="status-label">{{ $order->status_label }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400">Terakhir update</p>
                        <p id="updated-at" class="text-xs font-medium text-gray-600 mt-0.5">
                            {{ $order->updated_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Progress Steps --}}
            <div class="p-6">
                @php
                if ($order->delivery_method === 'pickup') {
                    $steps = [
                        ['key' => 'pending',    'icon' => '<svg class="w-5 h-5" style="color:inherit" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0"/></svg>', 'label' => 'Pesanan Diterima'],
                        ['key' => 'confirmed',  'icon' => '<svg class="w-5 h-5" style="color:inherit" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0"/></svg>', 'label' => 'Dikonfirmasi'],
                        ['key' => 'processing', 'icon' => '<svg class="w-5 h-5" style="color:inherit" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>', 'label' => 'Sedang Dibuat'],
                        ['key' => 'done',       'icon' => '<svg class="w-5 h-5" style="color:inherit" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>', 'label' => 'Siap Diambil'],
                    ];
                    $statusOrder = ['pending', 'confirmed', 'processing', 'done'];
                    // Map 'delivering' to 'done' for pickup orders
                    $displayStatus = $order->status === 'delivering' ? 'done' : $order->status;
                } else {
                    $steps = [
                        ['key' => 'pending',    'icon' => '<svg class="w-5 h-5" style="color:inherit" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0"/></svg>', 'label' => 'Pesanan Diterima'],
                        ['key' => 'confirmed',  'icon' => '<svg class="w-5 h-5" style="color:inherit" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0"/></svg>', 'label' => 'Dikonfirmasi'],
                        ['key' => 'processing', 'icon' => '<svg class="w-5 h-5" style="color:inherit" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>', 'label' => 'Sedang Dibuat'],
                        ['key' => 'delivering', 'icon' => '<svg class="w-5 h-5" style="color:inherit" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>', 'label' => 'Dalam Pengiriman'],
                        ['key' => 'done',       'icon' => '<svg class="w-5 h-5" style="color:inherit" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>', 'label' => 'Selesai'],
                    ];
                    $statusOrder = ['pending', 'confirmed', 'processing', 'delivering', 'done'];
                    $displayStatus = $order->status;
                }
                $currentIdx = array_search($displayStatus, $statusOrder);
                if ($order->status === 'cancelled') $currentIdx = -1;
                @endphp

                @if($order->status === 'cancelled')
                <div class="text-center py-4">
                    <div class="text-4xl mb-2"><svg class="w-4 h-4 inline text-red-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></div>
                    <p class="font-bold text-red-600">Pesanan Dibatalkan</p>
                    @if($order->cancel_reason)
                    <p class="text-sm text-gray-500 mt-1">{{ $order->cancel_reason }}</p>
                    @endif
                </div>
                @else
                <div class="space-y-4">
                    @foreach($steps as $i => $step)
                    @php
                    $isDone   = $currentIdx >= $i;
                    $isCurrent = $currentIdx === $i;
                    @endphp
                    <div class="flex items-center gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center
                                    {{ $isDone ? 'bg-[#E8591A] shadow-lg shadow-[#E8591A]/30 text-white' : 'bg-gray-100 text-gray-400' }}
                                    {{ $isCurrent ? 'ring-4 ring-[#E8591A]/20' : '' }}">
                            {!! $step['icon'] !!}
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-sm {{ $isDone ? 'text-[#0D0D0D]' : 'text-gray-400' }}">
                                {{ $step['label'] }}
                            </p>
                            @if($isCurrent && $order->estimated_time)
                            <p class="text-xs text-[#E8591A] mt-0.5">⏱ {{ $order->estimated_time }}</p>
                            @endif
                        </div>
                        @if($isDone)
                        <svg class="w-5 h-5 text-[#E8591A] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        @endif
                    </div>
                    @if(!$loop->last)
                    <div class="ml-5 w-px h-4 {{ $isDone ? 'bg-[#E8591A]/30' : 'bg-gray-100' }}"></div>
                    @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- Order Detail --}}
        <div class="bg-white rounded-3xl border border-[#F0E9DF] shadow-sm p-6 mb-5">
            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Detail Pesanan</p>
            <div class="space-y-2 mb-4">
                @foreach($order->items as $item)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">
                        {{ $item->product_name }}
                        @if($item->variant)
                        <span class="text-xs text-gray-400">({{ $item->variant }})</span>
                        @endif
                        <span class="text-gray-400">×{{ $item->qty }}</span>
                    </span>
                    <span class="font-medium text-[#0D0D0D]">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </span>
                </div>
                @endforeach
            </div>
            <div class="border-t border-[#F0E9DF] pt-3 space-y-1.5">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->ongkir > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Ongkir</span>
                    <span>Rp {{ number_format($order->ongkir, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between font-bold pt-1 border-t border-[#F0E9DF]">
                    <span>Total</span>
                    <span class="text-[#E8591A] text-lg">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Info --}}
        <div class="bg-white rounded-3xl border border-[#F0E9DF] shadow-sm p-6 mb-5">
            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Info Pengiriman</p>
            <div class="space-y-3 text-sm">
                <div class="flex gap-3">
                    <span class="text-gray-400 w-24 flex-shrink-0">Nama</span>
                    <span class="font-medium text-[#0D0D0D]">{{ $order->customer_name }}</span>
                </div>
                <div class="flex gap-3">
                    <span class="text-gray-400 w-24 flex-shrink-0">Metode</span>
                    @if($order->delivery_method === 'delivery')
                    <span class="font-medium text-[#0D0D0D] flex items-center gap-1">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        Diantar
                    </span>
                    @else
                    <span class="font-medium text-[#0D0D0D] flex items-center gap-1">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Ambil Sendiri
                    </span>
                    @endif
                </div>
                @if($order->customer_address)
                <div class="flex gap-3">
                    <span class="text-gray-400 w-24 flex-shrink-0">Alamat</span>
                    <span class="font-medium text-[#0D0D0D]">{{ $order->customer_address }}</span>
                </div>
                @endif
                <div class="flex gap-3">
                    <span class="text-gray-400 w-24 flex-shrink-0">Pembayaran</span>
                    @php
                    $payIcons = [
                        'cod'      => '<svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg> COD',
                        'qris'     => '<svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg> QRIS',
                        'transfer' => '<svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg> Transfer',
                    ];
                    @endphp
                    <span class="font-medium text-[#0D0D0D]">{!! $payIcons[$order->payment_method] ?? e($order->payment_method) !!}</span>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="space-y-3">
            <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '6281234567890') }}?text=Halo%2C%20saya%20mau%20tanya%20pesanan%20{{ $order->order_number }}"
               target="_blank"
               class="flex items-center justify-center gap-2 w-full bg-green-500 hover:bg-green-600
                      text-white font-bold py-3.5 rounded-2xl transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                </svg>
                Hubungi Admin via WhatsApp
            </a>
            <a href="{{ route('menu') }}"
               class="flex items-center justify-center w-full border-2 border-[#E8591A] text-[#E8591A]
                      font-bold py-3.5 rounded-2xl hover:bg-[#E8591A]/5 transition-colors">
                Pesan Lagi
            </a>
        </div>

        <p class="text-center text-xs text-gray-400 mt-6">
            Halaman ini otomatis refresh setiap 15 detik
        </p>
    </div>
</div>

@push('scripts')
<script>
// Auto polling status setiap 15 detik
var orderNumber = '{{ $order->order_number }}';
var currentStatus = '{{ $order->status }}';

function checkStatus() {
    fetch('/api/order/status/' + orderNumber)
        .then(function(r){ return r.json(); })
        .then(function(data){
            if (data.status !== currentStatus) {
                currentStatus = data.status;
                // Reload halaman untuk update tampilan
                window.location.reload();
            }
            var el = document.getElementById('updated-at');
            if (el) el.textContent = data.updated_at;
        })
        .catch(function(){});
}

// Jangan polling kalau sudah done/cancelled
if (currentStatus !== 'done' && currentStatus !== 'cancelled') {
    setInterval(checkStatus, 15000);
}
</script>
@endpush

@endsection