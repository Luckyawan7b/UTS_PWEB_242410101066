<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Web')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">

    @if(isset($username) && request()->route()->getName() !== 'login')
        <x-navbar :username="$username" />
    @endif

    <main class="grow container mx-auto px-4 py-8">
        @yield('content')
    </main>

    @include('components.footer')

</body>
</html>


