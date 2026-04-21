@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="bg-white p-8 rounded-lg shadow-md text-center">
    <h1 class="text-4xl font-bold mb-4 text-gray-800">Selamat Datang, <span class="text-blue-600">{{ $username }}</span>!</h1>
    <p class="text-gray-600 mb-8">iki dashboard</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded shadow-sm text-left">
            <h3 class="font-bold text-gray-700">Server Unej</h3>
            <p class="text-3xl font-semibold text-blue-600 mt-2">⭐🏢🌠💥🔥</p>
        </div>
        <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded shadow-sm text-left">
            <h3 class="font-bold text-gray-700">Koleksi Buku</h3>
            <p class="text-3xl font-semibold text-green-600 mt-2">{{ count($books ?? []) }}</p>
        </div>
        <div class="bg-yellow-50 border-l-4 border-red-500 p-6 rounded shadow-sm text-left">
            <h3 class="font-bold text-gray-700">Kualitas Server</h3>
            <p class="text-3xl font-semibold text-red-600 mt-2">Mbledos 🔥</p>
        </div>
    </div>
</div>

<div class="mt-8 bg-white p-8 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2">Katalog Buku</h2>

    @if(empty($books) || count($books) == 0)
        <div class="text-center py-8">
            <p class="text-gray-500 italic">Buku kosong. Silakan tambahkan buku dulu le.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($books as $book)
            <div class="border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition duration-300 bg-gray-50 flex flex-col">
                <div class="aspect-square overflow-hidden bg-white border-b border-gray-200 flex justify-center items-center">
                    @php
                        $nomor_gambar = ($loop->index % 4) + 1;
                    @endphp
                    <img src="{{ asset('assets/images/buku_' . $nomor_gambar . '.jpg')}}" alt="Cover {{ $book['judul'] }}" class="w-full h-full object-contain p-2">
                </div>

                <div class="p-4 flex flex-col grow">
                    <h3 class="font-bold text-lg text-gray-800 line-clamp-2" title="{{ $book['judul'] }}">
                        {{ $book['judul'] }}
                    </h3>
                    <p class="text-gray-600 text-sm mt-1">Oleh: {{ $book['penulis'] }}</p>

                    <div class="mt-auto pt-4 flex justify-between items-center">
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-1 rounded">
                            Stok: {{ $book['stok'] }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<div class="mt-8 bg-white p-6 rounded-lg shadow-md border-t-4 border-red-600 flex flex-col">
    <h2 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2 flex items-center">
        <span class="text-red-500 mr-2">🔴</span> LIVE REACTION
    </h2>
    <div class="grow flex flex-col justify-center items-center bg-gray-50 p-4 rounded-lg border border-gray-200">
        <p class="text-gray-600 mb-4 italic font-medium text-center">"Pencapaian Error Redis 2 Miliar"</p>
        <div class="w-full max-w-4xl overflow-hidden rounded shadow-sm">
            <img src="{{ asset('assets/images/error.jpeg') }}" alt="Live Reaction Pencapaian Error" class="w-full h-auto object-contain border border-gray-300">
        </div>
    </div>
</div>


@endsection
