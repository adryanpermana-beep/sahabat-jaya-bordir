@extends('layouts.admin')

@section('content')
<div class="max-w-2xl bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <h2 class="text-xl font-bold text-slate-900 mb-4">Tambah Produk Baru</h2>
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        {{ csrf_field() }}
        <div>
            <label class="block text-sm font-medium">Nama Produk *</label>
            <input type="text" name="name" required class="mt-1 w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium">Kategori</label>
            <input type="text" name="category" placeholder="Contoh: Kemeja PDH, Kaos Polo, Emblem" class="mt-1 w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium">Harga Estimasi (Rp) *</label>
            <input type="number" name="price" required class="mt-1 w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium">Deskripsi Produk *</label>
            <textarea name="description" rows="4" required class="mt-1 w-full border rounded-lg px-3 py-2"></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium">Foto Produk</label>
            <input type="file" name="image" accept="image/*" class="mt-1 w-full text-sm">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-blue-900 text-white font-semibold px-5 py-2 rounded-lg">Simpan Produk</button>
            <a href="{{ route('admin.products.index') }}" class="bg-slate-200 text-slate-700 px-5 py-2 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection