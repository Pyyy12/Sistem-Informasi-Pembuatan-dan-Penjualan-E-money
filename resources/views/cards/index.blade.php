@extends('layouts.app')

@section('content')
<div class="text-center mb-10">
    <h1 class="text-3xl font-extrabold text-gray-800">Layanan Cetak E-Money Custom</h1>
    <p class="text-gray-600 mt-2">Pilih jenis kartu e-Money pilihan Anda dan cetak dengan foto/desain custom secara instan.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @forelse($cards as $card)
        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 flex flex-col justify-between">
            <div class="p-6">
                <span class="inline-block px-3 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full mb-3">
                    Provider: {{ $card->provider }}
                </span>
                <h2 class="text-xl font-bold text-gray-800">{{ $card->name }}</h2>
                <p class="text-gray-600 text-sm mt-2 leading-relaxed">{{ $card->description }}</p>
            </div>
            
            <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                <div>
                    <p class="text-xs text-gray-500">Harga / pcs</p>
                    <p class="text-lg font-bold text-green-600">Rp {{ number_format($card->price, 0, ',', '.') }}</p>
                </div>
                <a href="{{ route('orders.create', $card->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-md text-sm transition">
                    Pesan Sekarang
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-3 text-center py-12 bg-white rounded-lg border border-dashed border-gray-300">
            <p class="text-gray-500 text-base">Belum ada stok varian kartu yang tersedia saat ini.</p>
        </div>
    @endforelse
</div>
@endsection