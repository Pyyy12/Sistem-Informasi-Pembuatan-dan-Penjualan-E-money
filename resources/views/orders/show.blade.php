@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-md border border-gray-200">
    <div class="text-center mb-6">
        <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto text-3xl font-bold">
            ✓
        </div>
        <h2 class="text-2xl font-bold mt-3 text-gray-800">Pesanan Berhasil Dibuat</h2>
        <p class="text-sm text-gray-500 mt-1">Nomor Pesanan: <span class="font-mono font-bold text-gray-800">{{ $order->order_number }}</span></p>
    </div>

    <div class="space-y-3 border-t border-b py-4 text-sm">
        <div class="flex justify-between">
            <span class="text-gray-500">Tipe Kartu:</span>
            <span class="font-semibold text-gray-800">{{ $order->card->name }} ({{ $order->card->provider }})</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Nama Pemesan:</span>
            <span class="font-semibold text-gray-800">{{ $order->customer_name }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Nomor Telepon:</span>
            <span class="font-semibold text-gray-800">{{ $order->customer_phone }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Jumlah Kartu:</span>
            <span class="font-semibold text-gray-800">{{ $order->quantity }} pcs</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Status Pesanan:</span>
            <span class="uppercase font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded text-xs">{{ $order->status }}</span>
        </div>
        <div class="flex justify-between items-center pt-2 border-t border-dashed">
            <span class="text-gray-700 font-medium">Total Pembayaran:</span>
            <span class="text-xl font-bold text-green-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="mt-6">
        <p class="text-xs font-semibold text-gray-500 mb-2">Pratinjau File Desain yang Diunggah:</p>
        <div class="border rounded-md p-2 bg-gray-50">
            <img src="{{ asset('storage/' . $order->design_file) }}" alt="Desain Custom E-Money" class="w-full rounded border object-contain max-h-56">
        </div>
    </div>

    <div class="mt-8 text-center">
        <a href="{{ route('cards.index') }}" class="text-blue-600 hover:underline text-sm font-medium">
            ← Kembali ke Katalog Kartu
        </a>
    </div>
</div>
@endsection