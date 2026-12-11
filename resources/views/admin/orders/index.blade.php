@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-bold text-slate-900 mb-6">Daftar Pesanan Masuk</h2>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 border-b">
            <tr>
                <th class="py-3 px-4">Invoice & Tanggal</th>
                <th class="py-3 px-4">Customer & WA</th>
                <th class="py-3 px-4">Detail Pesanan & Catatan</th>
                <th class="py-3 px-4">File & Bukti Bayar</th>
                <th class="py-3 px-4">Status Pengerjaan</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($orders as $order)
            <tr class="align-top">
                <td class="py-4 px-4">
                    <span class="font-bold text-blue-900 block">{{ $order->order_code }}</span>
                    <span class="text-xs text-slate-500">{{ $order->created_at->format('d M Y H:i') }}</span>
                </td>
                <td class="py-4 px-4">
                    <span class="font-semibold block">{{ $order->customer_name }}</span>
                    <a href="https://wa.me/{{ $order->whatsapp_number }}" target="_blank" class="inline-block mt-1 text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded hover:bg-green-200">
                        💬 {{ $order->whatsapp_number }}
                    </a>
                </td>
                <td class="py-4 px-4 max-w-xs">
                    <span class="font-semibold">{{ $order->product->name }} ({{ $order->quantity }} pcs)</span>
                    <span class="block text-xs font-bold text-slate-700 mt-0.5">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    <p class="text-xs text-slate-600 bg-slate-50 p-2 rounded border mt-2">{{ $order->custom_description }}</p>
                </td>
                <td class="py-4 px-4 space-y-2">
                    @if($order->payment_proof)
                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="block text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1.5 rounded hover:bg-emerald-100">
                            🧾 Lihat Bukti Transfer
                        </a>
                    @else
                        <span class="block text-xs text-red-500">Belum upload bukti bayar</span>
                    @endif

                    @if($order->design_file)
                        <a href="{{ asset('storage/' . $order->design_file) }}" target="_blank" class="block text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 px-2.5 py-1.5 rounded hover:bg-blue-100">
                            🎨 Lihat File Desain
                        </a>
                    @endif
                </td>
                <td class="py-4 px-4">
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                        {{ csrf_field() }}
                        {{ method_field('PATCH') }}
                        <select name="status" onchange="this.form.submit()" class="text-xs font-semibold rounded-lg border border-slate-300 px-2.5 py-2 focus:ring-2 focus:ring-blue-600
                            {{ $order->status === 'pending' ? 'bg-amber-50 text-amber-800' : ($order->status === 'processing' ? 'bg-blue-50 text-blue-800' : 'bg-emerald-50 text-emerald-800') }}">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Sedang Proses Pengerjaan</option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai Pengerjaan</option>
                        </select>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection