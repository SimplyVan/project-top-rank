<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - University Talent Hub</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#f8fafc] text-gray-900">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        @include('partials.student-sidebar')

        {{-- Content --}}
        <main class="flex-1 lg:pl-64 min-h-screen bg-[#f8fafc]">
            <div class="max-w-7xl mx-auto px-6 lg:px-10 py-8">
                
                @yield('content')
                
            </div>
        </main>

    </div>

</body>
</html>