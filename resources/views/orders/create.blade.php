@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md border border-gray-200">
    <div class="border-b pb-4 mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Form Pemesanan Custom {{ $card->name }}</h2>
        <p class="text-sm text-gray-500 mt-1">Provider: {{ $card->provider }} | Harga per pcs: <span class="font-bold text-green-600">Rp {{ number_format($card->price, 0, ',', '.') }}</span></p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-md mb-6 text-sm">
            <div class="font-bold mb-1">Terjadi kesalahan validasi:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <input type="hidden" name="card_id" value="{{ $card->id }}">

        <div>
            <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Masukkan nama lengkap Anda" class="w-full mt-1 p-2.5 border rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Email Active</label>
                <input type="email" name="customer_email" value="{{ old('customer_email') }}" required placeholder="contoh@email.com" class="w-full mt-1 p-2.5 border rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Nomor Telepon / WhatsApp</label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required placeholder="08123456789" class="w-full mt-1 p-2.5 border rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Alamat Pengiriman Lengkap</label>
            <textarea name="shipping_address" rows="3" required placeholder="Tuliskan jalan, nomor rumah, RT/RW, kecamatan, kota, dan kode pos..." class="w-full mt-1 p-2.5 border rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm">{{ old('shipping_address') }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Jumlah Lembar Kartu</label>
                <input type="number" name="quantity" min="1" max="{{ $card->stock }}" value="{{ old('quantity', 1) }}" required class="w-full mt-1 p-2.5 border rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm">
                <span class="text-xs text-gray-500">Stok tersisa: {{ $card->stock }} pcs</span>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Upload Desain Custom (JPG/PNG)</label>
                <input type="file" name="design_file" accept="image/png, image/jpeg, image/jpg" required class="w-full mt-1 p-1 border rounded-md text-sm file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <span class="text-xs text-gray-500">Maksimal ukuran file: 5MB</span>
            </div>
        </div>

        <div class="pt-4 border-t mt-6">
            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-md transition text-sm">
                Submit & Lanjutkan Pemesanan
            </button>
        </div>
    </form>
</div>
@endsection