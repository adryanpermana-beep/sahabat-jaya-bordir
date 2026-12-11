<?php

namespace App\Http\Controllers;

use App\Product;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|max:200',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        try {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $this->uploadToSupabase($request->file('image'));
            }

            Product::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name) . '-' . Str::random(4),
                'category' => $request->category,
                'price' => $request->price,
                'description' => $request->description,
                'image' => $imagePath,
            ]);

            return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return response(
                "DETAIL ERROR STORE:\n" . get_class($e) . ": " . $e->getMessage() . "\nFile: " . $e->getFile() . " (Line " . $e->getLine() . ")",
                500,
                ['Content-Type' => 'text/plain; charset=utf-8']
            );
        }
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->validate($request, [
            'name' => 'required|string|max:200',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        try {
            if ($request->hasFile('image')) {
                if ($product->image) {
                    $this->deleteImage($product->image);
                }
                $product->image = $this->uploadToSupabase($request->file('image'));
            }

            $product->update([
                'name' => $request->name,
                'category' => $request->category,
                'price' => $request->price,
                'description' => $request->description,
                'image' => $product->image,
            ]);

            return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
        } catch (\Throwable $e) {
            return response(
                "DETAIL ERROR UPDATE:\n" . get_class($e) . ": " . $e->getMessage() . "\nFile: " . $e->getFile() . " (Line " . $e->getLine() . ")",
                500,
                ['Content-Type' => 'text/plain; charset=utf-8']
            );
        }
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            $this->deleteImage($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function uploadToSupabase(UploadedFile $file)
    {
        $supabaseUrl = rtrim(env('SUPABASE_URL', ''), '/');
        $supabaseKey = env('SUPABASE_KEY', '');
        $bucket = env('SUPABASE_BUCKET', 'sahabat-jaya');

        if (empty($supabaseUrl) || empty($supabaseKey)) {
            throw new \RuntimeException('Konfigurasi SUPABASE_URL atau SUPABASE_KEY belum terbaca di environment Vercel.');
        }

        $ext = $file->getClientOriginalExtension() ?: 'jpg';
        $objectPath = 'products/' . date('YmdHis') . '-' . Str::random(8) . '.' . strtolower($ext);
        $uploadEndpoint = "{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}";

        $binary = file_get_contents($file->getRealPath());
        $mime = $file->getMimeType() ?: 'application/octet-stream';

        $ch = curl_init($uploadEndpoint);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $binary,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                (!\Illuminate\Support\Str::startsWith($supabaseKey, "sb_secret_") ? "Authorization: Bearer {$supabaseKey}" : "X-Client-Info: laravel"),
                "apikey: {$supabaseKey}",
                "Content-Type: {$mime}",
                "x-upsert: true",
            ],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($curlErr || $httpCode >= 400) {
            throw new \RuntimeException("Gagal upload ke Supabase Storage (HTTP {$httpCode}): {$response} {$curlErr}");
        }

        return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
    }

    private function deleteImage($imagePath)
    {
        if (Str::startsWith($imagePath, ['http://', 'https://'])) {
            $supabaseUrl = rtrim(env('SUPABASE_URL', ''), '/');
            $supabaseKey = env('SUPABASE_KEY', '');
            $bucket = env('SUPABASE_BUCKET', 'sahabat-jaya');
            $publicPrefix = "{$supabaseUrl}/storage/v1/object/public/{$bucket}/";

            if ($supabaseUrl && $supabaseKey && Str::startsWith($imagePath, $publicPrefix)) {
                $objectPath = substr($imagePath, strlen($publicPrefix));
                $deleteEndpoint = "{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}";

                $ch = curl_init($deleteEndpoint);
                curl_setopt_array($ch, [
                    CURLOPT_CUSTOMREQUEST => 'DELETE',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_HTTPHEADER => [
                        (!\Illuminate\Support\Str::startsWith($supabaseKey, "sb_secret_") ? "Authorization: Bearer {$supabaseKey}" : "X-Client-Info: laravel"),
                        "apikey: {$supabaseKey}",
                    ],
                ]);
                curl_exec($ch);
                curl_close($ch);
            }
            return;
        }

        Storage::disk('public')->delete($imagePath);
    }
}