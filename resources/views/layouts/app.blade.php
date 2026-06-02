<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50/50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pustaka Digital') - Hellena</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col h-full text-slate-800 antialiased selection:bg-pink-500 selection:text-white"
      @if(session('success')) data-success="{{ session('success') }}" @endif>

    <!-- Header / Navbar -->
    <header class="sticky top-0 z-40 w-full border-b border-pink-100 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl h-16 items-center justify-between px-4 sm:px-6 lg:px-8">
            <!-- Logo -->
            <a href="{{ route('books.index') }}" class="flex items-center gap-2 group">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-tr from-pink-500 to-rose-400 text-white shadow-md shadow-pink-200 transition-transform duration-300 group-hover:scale-105">
                    <i class="fa-solid fa-book-bookmark text-base sm:text-lg"></i>
                </div>
                <span class="text-lg sm:text-xl font-bold tracking-tight bg-gradient-to-r from-pink-600 to-rose-500 bg-clip-text text-transparent">
                    Aksara<span class="text-slate-700">Pink</span>
                </span>
            </a>

            <!-- Quick Info / Nav Links -->
            <nav class="flex items-center gap-2 sm:gap-4">
                <a href="{{ route('books.index') }}" class="rounded-xl px-3 py-2 text-sm font-semibold transition-all duration-200 flex items-center {{ request()->routeIs('books.index') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <i class="fa-solid fa-house-chimney text-base sm:mr-1.5"></i> <span class="hidden sm:inline">Beranda</span>
                </a>
                <a href="{{ route('books.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-pink-500 to-rose-500 px-3.5 py-2 text-sm font-semibold text-white shadow-sm shadow-pink-100 hover:from-pink-600 hover:to-rose-600 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                    <i class="fa-solid fa-plus-circle text-base sm:mr-1.5"></i> <span class="hidden sm:inline">Tambah Buku</span>
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow py-6 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-pink-100 bg-white py-6">
        <div class="mx-auto flex flex-col items-center justify-between gap-4 px-4 sm:px-6 sm:flex-row lg:px-8">
            <p class="text-center text-sm text-slate-500">
                &copy; {{ date('Y') }} <span class="font-semibold text-pink-600">AksaraPink</span>. Dibuat khusus untuk Hellena.
            </p>
            <div class="flex items-center gap-4 text-xs text-slate-400">
                <span>Sistem Manajemen Data Buku Digital v1.0</span>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
