@extends('layouts.app')

@section('title', 'Pengelolaan Buku')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Daftar Inventaris Buku</h2>
        </div>
        <div class="bg-blue-50 px-4 py-2 rounded-lg border border-blue-100">
            <p class="text-gray-600 text-sm">Atmin perpus: <span class="font-bold text-blue-700">{{ $username }}</span></p>
        </div>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
        <table class="w-full text-left border-collapse bg-white">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="p-4 text-sm font-semibold text-gray-600 w-16 text-center">No</th>
                    <th class="p-4 text-sm font-semibold text-gray-600">Judul Buku</th>
                    <th class="p-4 text-sm font-semibold text-gray-600">Penulis</th>
                    <th class="p-4 text-sm font-semibold text-gray-600 text-center w-32">Stok</th>
                    <th class="p-4 text-sm font-semibold text-gray-600 text-center w-32">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($books as $index => $book)
                <tr class="hover:bg-blue-50/50 transition duration-200">
                    <td class="p-4 text-center text-gray-600">{{ $index + 1 }}</td>
                    <td class="p-4 font-semibold text-gray-800">{{ $book['judul'] }}</td>
                    <td class="p-4 text-gray-600">{{ $book['penulis'] }}</td>
                    <td class="p-4 text-center">
                        <span class="inline-block bg-gray-100 text-gray-800 font-bold py-1 px-3 rounded-md text-sm border border-gray-200">
                            {{ $book['stok'] }}
                        </span>
                    </td>
                    <td class="p-4 text-center">
                        @if($book['stok'] > 5)
                            <span class="bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-bold border border-green-200">Tersedia</span>
                        @elseif($book['stok'] > 0)
                            <span class="bg-yellow-100 text-yellow-700 py-1 px-3 rounded-full text-xs font-bold border border-yellow-200">Menipis</span>
                        @else
                            <span class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold border border-red-200">Habis</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
