<?php

namespace App\Http\Controllers;

use App\Order;
use App\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $this->validate($request, [
            'product_id' => 'required|exists:products,id',
            'customer_name' => 'required|string|max:150',
            'whatsapp_number' => ['required', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,10}$/'],
            'quantity' => 'required|integer|min:1',
            'custom_description' => 'required|string|max:2000',
            'design_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'whatsapp_number.regex' => 'Format nomor WhatsApp tidak valid (contoh: 081234567890).',
        ]);

        $product = Product::findOrFail($request->product_id);
        $totalPrice = $product->price * $request->quantity;

        $designPath = null;
        if ($request->hasFile('design_file')) {
            $designPath = $request->file('design_file')->store('designs', 'public');
        }

        $wa = preg_replace('/[^0-9]/', '', $request->whatsapp_number);
        if (strpos($wa, '0') === 0) {
            $wa = '62' . substr($wa, 1);
        }

        $orderCode = 'SJB-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $order = Order::create([
            'order_code' => $orderCode,
            'product_id' => $product->id,
            'customer_name' => $request->customer_name,
            'whatsapp_number' => $wa,
            'quantity' => $request->quantity,
            'custom_description' => $request->custom_description,
            'design_file' => $designPath,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()->route('order.payment', $order->order_code)
            ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran dan unggah bukti transfer.');
    }

    public function payment($order_code)
    {
        $order = Order::with('product')->where('order_code', $order_code)->firstOrFail();
        $adminWa = config('services.admin_whatsapp');
        return view('customer.payment', compact('order', 'adminWa'));
    }

    public function uploadProof(Request $request, $order_code)
    {
        $order = Order::where('order_code', $order_code)->firstOrFail();

        $this->validate($request, [
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $path = $request->file('payment_proof')->store('payments', 'public');
        $order->update(['payment_proof' => $path]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah! Silakan klik tombol Konfirmasi WhatsApp di bawah.');
    }
}