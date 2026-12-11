@extends('layouts.app')

@section('title', 'Pembayaran Invoice ' . $order->order_code)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 md:p-8">
        <div class="flex flex-wrap justify-between items-center border-b pb-4">
            <div>
                <span class="text-xs text-slate-500 uppercase">Kode Invoice Pesanan</span>
                <h1 class="text-2xl font-extrabold text-blue-900">{{ $order->order_code }}</h1>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                Status: {{ $order->status === 'pending' ? 'Menunggu Konfirmasi' : ($order->status === 'processing' ? 'Sedang Proses Pengerjaan' : 'Selesai Pengerjaan') }}
            </span>
        </div>

        <div class="mt-6 space-y-2 text-sm text-slate-700">
            <div class="flex justify-between"><span class="text-slate-500">Nama Pemesan:</span> <span class="font-semibold">{{ $order->customer_name }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">No. WhatsApp:</span> <span class="font-semibold">{{ $order->whatsapp_number }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Produk:</span> <span class="font-semibold">{{ $order->product->name }} ({{ $order->quantity }} pcs)</span></div>
            <div class="pt-2">
                <span class="text-slate-500 block">Deskripsi & Catatan Bordir:</span>
                <p class="bg-slate-50 p-3 rounded border mt-1 text-slate-800">{{ $order->custom_description }}</p>
            </div>
            <div class="flex justify-between items-center pt-4 border-t text-base">
                <span class="font-bold text-slate-800">Total Tagihan Estimasi:</span>
                <span class="text-2xl font-extrabold text-blue-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="font-bold text-blue-900 text-sm">Instruksi Pembayaran Transfer Bank / E-Wallet</h3>
            <p class="text-xs text-blue-800 mt-1">Silakan transfer sesuai nominal tagihan (atau DP minimal 50%) ke salah satu rekening berikut:</p>
            <ul class="mt-2 text-sm font-semibold text-slate-800 space-y-1">
                <li>🏦 BCA: 1234567890 a.n. Sahabat Jaya Bordir</li>
                <li>🏦 BRI: 0987654321098 a.n. Sahabat Jaya Bordir</li>
                <li>📱 DANA / GoPay: 0822-7879-7052</li>
            </ul>
        </div>

        <div class="mt-6 border-t pt-6">
            <h3 class="font-bold text-slate-900 mb-3">Upload Bukti Pembayaran</h3>

            @if($order->payment_proof)
                <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 rounded-lg">
                    <p class="text-sm font-semibold text-emerald-800 mb-2">✅ Bukti Pembayaran Telah Diunggah:</p>
                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer" class="max-h-64 rounded border">
                </div>
            @endif

            <form action="{{ route('order.uploadProof', $order->order_code) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                {{ csrf_field() }}
                <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png" required class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-900 file:text-white hover:file:bg-blue-800">
                @if($errors->has('payment_proof'))
                    <p class="text-xs text-red-600">{{ $errors->first('payment_proof') }}</p>
                @endif
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-lg text-sm transition">
                    {{ $order->payment_proof ? 'Perbarui Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}
                </button>
            </form>
        </div>

        @php
            $waMessage = urlencode("Halo Admin Sahabat Jaya Bordir, saya *{$order->customer_name}* telah melakukan pemesanan dengan kode invoice *{$order->order_code}* ({$order->product->name} - {$order->quantity} pcs) dan sudah mengunggah bukti pembayaran. Mohon diproses, terima kasih.");
        @endphp
        <div class="mt-8 pt-6 border-t text-center">
            <a href="https://wa.me/{{ $adminWa }}?text={{ $waMessage }}" target="_blank" class="inline-flex items-center justify-center w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow transition">
                💬 Konfirmasi Pesanan ke WhatsApp Admin
            </a>
        </div>
    </div>
</div>
@endsection