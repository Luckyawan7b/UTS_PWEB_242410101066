@extends('layouts.app')

@section('title', 'Login - Perpustakaan')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 border rounded-lg shadow-lg mt-12">
    <div class="text-center mb-6">
        <h2 class="text-3xl font-bold text-blue-800">Login Perpustakaan</h2>
        <p class="text-gray-500">Silakan masukkan username Anda</p>
    </div>
    <form action="{{ route('login.process') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="username" class="block text-gray-700 font-medium mb-2">Username</label>
            <input type="text" name="username" id="username" class="w-full border-gray-300 border p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan Username" required>
        </div>
        <button type="submit" class="w-full bg-blue-700 text-white font-bold py-3 px-4 rounded hover:bg-blue-800 transition">Login</button>
    </form>
</div>
@endsection
