@extends('layouts.app')

@section('title', 'Pesan ' . $product->name)

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <a href="{{ route('home') }}" class="text-sm text-blue-700 hover:underline">&larr; Kembali ke Katalog</a>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 mt-4 overflow-hidden grid grid-cols-1 md:grid-cols-2">
        <div class="p-6 bg-slate-50 border-b md:border-b-0 md:border-r border-slate-200">
            <div class="rounded-lg overflow-hidden bg-slate-200 h-64 mb-4">
                @if($product->image)
                    <img src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : (\Illuminate\Support\Str::startsWith($product->image, ['images/', '/images/']) ? asset(ltrim($product->image, '/')) : asset('storage/' . $product->image)) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @elseif(stripos($product->name, 'kemeja') !== false || stripos($product->name, 'pdh') !== false)
                    <img src="{{ asset('images/produk/kemeja-pdh.jpg') }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @elseif(stripos($product->name, 'polo') !== false || stripos($product->name, 'kaos') !== false)
                    <img src="{{ asset('images/produk/kaos-polo.jpg') }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @elseif(stripos($product->name, 'emblem') !== false || stripos($product->name, 'patch') !== false)
                    <img src="{{ asset('images/produk/emblem-patch.jpg') }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400">Tidak ada gambar</div>
                @endif
            </div>
            <h1 class="text-2xl font-bold text-slate-900">{{ $product->name }}</h1>
            <p class="text-xl font-bold text-blue-900 mt-2">Rp {{ number_format($product->price, 0, ',', '.') }} <span class="text-xs font-normal text-slate-500">/ pcs</span></p>
            <p class="text-slate-600 text-sm mt-4 leading-relaxed">{{ $product->description }}</p>
        </div>

        <div class="p-6">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Form Pemesanan & Kustomisasi</h2>

            @if($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-700 text-sm p-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                {{ csrf_field() }}
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div>
                    <label class="block text-sm font-medium text-slate-700">Nama Lengkap / Instansi *</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Nomor WhatsApp Aktif *</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="Contoh: 081234567890" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Jumlah Pesanan (Qty) *</label>
                    <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Informasi Deskripsi Produk / Catatan Bordir *</label>
                    <textarea name="custom_description" rows="4" required placeholder="Tuliskan rincian ukuran (S/M/L/XL), warna kain, tulisan bordir nama, posisi logo, dll." class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">{{ old('custom_description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Upload File Desain / Logo Bordir (Opsional)</label>
                    <input type="file" name="design_file" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-slate-500 mt-1">Format: JPG, PNG, atau PDF (Maks. 5MB).</p>
                </div>

                <button type="submit" class="w-full bg-blue-900 hover:bg-blue-800 text-white font-bold py-3 rounded-lg shadow transition">
                    Lanjut ke Pembayaran &rarr;
                </button>
            </form>
        </div>
    </div>
</div>
@endsection