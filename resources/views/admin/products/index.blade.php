@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-slate-900">Kelola Produk</h2>
    <a href="{{ route('admin.products.create') }}" class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">+ Tambah Produk</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 border-b">
            <tr>
                <th class="py-3 px-4">Foto</th>
                <th class="py-3 px-4">Nama Produk</th>
                <th class="py-3 px-4">Kategori</th>
                <th class="py-3 px-4">Harga</th>
                <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($products as $product)
            <tr>
                <td class="py-3 px-4">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-14 h-14 object-cover rounded">
                    @else
                        <span class="text-xs text-slate-400">No Image</span>
                    @endif
                </td>
                <td class="py-3 px-4 font-semibold">{{ $product->name }}</td>
                <td class="py-3 px-4">{{ $product->category ?: '-' }}</td>
                <td class="py-3 px-4">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td class="py-3 px-4 text-right space-x-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:underline font-medium">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        {{ csrf_field() }}
                        {{ method_field('DELETE') }}
                        <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection