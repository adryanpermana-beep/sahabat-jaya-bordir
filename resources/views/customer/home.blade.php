@extends('layouts.app')

@section('content')
<section class="bg-gradient-to-r from-blue-900 to-blue-800 text-white py-16 px-4">
    <div class="max-w-5xl mx-auto text-center">
        <span class="bg-amber-500/20 text-amber-300 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">Kualitas & Presisi Tinggi</span>
        <h1 class="text-3xl md:text-5xl font-extrabold mt-4 leading-tight">Sahabat Jaya Bordir Komputer & Konveksi</h1>
        <p class="mt-4 text-blue-100 max-w-2xl mx-auto text-base md:text-lg">
            Melayani pembuatan seragam PDH/PDL, kaos polo, jaket, topi, dan emblem bordir komputer untuk instansi, perusahaan, sekolah, maupun komunitas.
        </p>
        <a href="#katalog" class="inline-block mt-8 bg-amber-500 hover:bg-amber-400 text-slate-900 font-bold px-6 py-3 rounded-lg shadow-lg transition">
            Lihat Katalog & Pesan Sekarang
        </a>
    </div>
</section>

<section id="katalog" class="max-w-7xl mx-auto px-4 py-12">
    <div class="text-center mb-10">
        <h2 class="text-2xl md:text-3xl font-bold text-slate-900">Katalog Produk & Layanan</h2>
        <p class="text-slate-600 mt-1">Pilih produk yang Anda butuhkan dan lengkapi detail bordir/konveksi Anda</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($products as $product)
            @php
                $imgSrc = null;
                if ($product->image) {
                    if (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://'])) {
                        $imgSrc = $product->image;
                    } elseif (\Illuminate\Support\Str::startsWith($product->image, ['images/', '/images/'])) {
                        $imgSrc = asset(ltrim($product->image, '/'));
                    } else {
                        $imgSrc = asset('storage/' . $product->image);
                    }
                } else {
                    $lowerName = strtolower($product->name);
                    if (strpos($lowerName, 'kemeja') !== false || strpos($lowerName, 'pdh') !== false) {
                        $imgSrc = asset('images/produk/kemeja-pdh.jpg');
                    } elseif (strpos($lowerName, 'polo') !== false || strpos($lowerName, 'kaos') !== false) {
                        $imgSrc = asset('images/produk/kaos-polo.jpg');
                    } elseif (strpos($lowerName, 'emblem') !== false || strpos($lowerName, 'patch') !== false) {
                        $imgSrc = asset('images/produk/emblem-patch.jpg');
                    }
                }
            @endphp
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col hover:shadow-md transition">
                <div class="h-56 bg-slate-200 overflow-hidden">
                    @if($imgSrc)
                        <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">Belum ada foto produk</div>
                    @endif
                </div>
                <div class="p-5 flex-grow flex flex-col justify-between">
                    <div>
                        @if($product->category)
                            <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded">{{ $product->category }}</span>
                        @endif
                        <h3 class="text-lg font-bold text-slate-900 mt-2">{{ $product->name }}</h3>
                        <p class="text-slate-600 text-sm mt-2 line-clamp-3">{{ $product->description }}</p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 block">Harga mulai dari</span>
                            <span class="text-lg font-bold text-blue-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('product.show', $product->slug) }}" class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-3 text-center text-slate-500 py-10">Belum ada produk tersedia.</p>
        @endforelse
    </div>
</section>
@endsection