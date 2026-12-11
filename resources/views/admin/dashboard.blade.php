@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-bold text-slate-900 mb-6">Ringkasan Dashboard</h2>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <span class="text-xs text-slate-500 uppercase font-semibold">Total Produk</span>
        <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['total_products'] }}</p>
    </div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <span class="text-xs text-amber-600 uppercase font-semibold">Menunggu Konfirmasi</span>
        <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $stats['pending_orders'] }}</p>
    </div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <span class="text-xs text-blue-600 uppercase font-semibold">Sedang Pengerjaan</span>
        <p class="text-3xl font-extrabold text-blue-600 mt-2">{{ $stats['processing_orders'] }}</p>
    </div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <span class="text-xs text-emerald-600 uppercase font-semibold">Selesai Pengerjaan</span>
        <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $stats['completed_orders'] }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-slate-800">Pesanan Terbaru</h3>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-blue-700 hover:underline">Lihat Semua &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 border-b">
                <tr>
                    <th class="py-3 px-4">Kode</th>
                    <th class="py-3 px-4">Customer</th>
                    <th class="py-3 px-4">Produk</th>
                    <th class="py-3 px-4">Total</th>
                    <th class="py-3 px-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($recentOrders as $order)
                <tr>
                    <td class="py-3 px-4 font-semibold">{{ $order->order_code }}</td>
                    <td class="py-3 px-4">{{ $order->customer_name }}</td>
                    <td class="py-3 px-4">{{ $order->product->name }} ({{ $order->quantity }})</td>
                    <td class="py-3 px-4">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td class="py-3 px-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                            {{ $order->status === 'pending' ? 'bg-amber-100 text-amber-800' : ($order->status === 'processing' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800') }}">
                            {{ $order->status === 'pending' ? 'Menunggu' : ($order->status === 'processing' ? 'Proses Pengerjaan' : 'Selesai') }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection