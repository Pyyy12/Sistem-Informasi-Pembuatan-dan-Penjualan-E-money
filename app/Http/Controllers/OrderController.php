<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Menampilkan halaman form pemesanan dan pengunggahan desain kartu.
     */
    public function create(Card $card)
    {
        return view('orders.create', compact('card'));
    }

    /**
     * Memproses dan menyimpan transaksi pemesanan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'card_id'          => 'required|exists:cards,id',
            'customer_name'    => 'required|string|max:255',
            'customer_email'   => 'required|email|max:255',
            'customer_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'quantity'         => 'required|integer|min:1',
            'design_file'      => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $card = Card::findOrFail($validated['card_id']);

        if ($card->stock < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Stok kartu tidak mencukupi untuk jumlah yang Anda minta.'])->withInput();
        }

        // Upload berkas gambar desain ke storage/app/public/designs
        $path = $request->file('design_file')->store('designs', 'public');

        // Kalkulasi Total Biaya
        $totalPrice = $card->price * $validated['quantity'];

        // Buat record order baru
        $order = Order::create([
            'order_number'     => 'EMN-' . strtoupper(Str::random(8)),
            'card_id'          => $card->id,
            'customer_name'    => $validated['customer_name'],
            'customer_email'   => $validated['customer_email'],
            'customer_phone'   => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'quantity'         => $validated['quantity'],
            'total_price'      => $totalPrice,
            'design_file'      => $path,
            'status'           => 'pending',
        ]);

        // Pengurangan Stok Kartu
        $card->decrement('stock', $validated['quantity']);

        return redirect()->route('orders.show', $order->order_number)
            ->with('success', 'Pesanan cetak e-Money berhasil dibuat!');
    }

    /**
     * Menampilkan detail ringkasan pesanan berdasarkan nomor order.
     */
    public function show($order_number)
    {
        $order = Order::with('card')->where('order_number', $order_number)->firstOrFail();

        return view('orders.show', compact('order'));
    }
}