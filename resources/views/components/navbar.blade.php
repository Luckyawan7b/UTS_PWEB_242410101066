@props(['username'])
<nav class="bg-blue-800 text-white shadow-md p-4">
    <div class="container mx-auto flex justify-between items-center">
        <a href="{{ route('dashboard', ['username' => $username]) }}" class="text-xl font-bold">iki navbar</a>
        <div class="space-x-4 flex items-center">
            <a href="{{ route('dashboard', ['username' => $username]) }}" class="hover:text-blue-300">Dashboard</a>
            <a href="{{ route('pengelolaan', ['username' => $username]) }}" class="hover:text-blue-300">Buku</a>
            <a href="{{ route('profile', ['username' => $username]) }}" class="hover:text-blue-300">Profile</a>
            <a href="{{ route('login') }}" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600 transition ml-4">Logout</a>
        </div>
    </div>
</nav>
