@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-md text-center mt-6">
    <div class="w-32 h-32 bg-blue-600 rounded-full mx-auto flex items-center justify-center text-white text-5xl font-bold mb-6 shadow-inner overflow-hidden">
        <img src="{{ asset('assets/images/pp.jpeg') }}" alt="pp atmin" class="w-full h-full object-cover rounded-full">
    </div>
    <h2 class="text-3xl font-bold text-gray-800 mb-2">{{ $username }}</h2>
    <p class="text-blue-500 font-medium mb-6">Atmin Besar</p>

    <div class="text-left border-t pt-6 text-gray-700 space-y-3">
        <div class="flex justify-between">
            <span class="font-semibold">Role Sistem:</span>
            <span>Admin</span>
        </div>
        <div class="flex justify-between">
            <span class="font-semibold">Status:</span>
            <span class="text-red-600 font-semibold">Karbit</span>
        </div>
        <div class="flex justify-between">
            <span class="font-semibold">Terakhir Login:</span>
            <span>{{ date('d F Y, H:i') }}</span>
        </div>
    </div>
</div>
@endsection
