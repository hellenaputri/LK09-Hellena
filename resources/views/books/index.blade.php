@extends('layouts.app')

@section('title', 'Koleksi Buku Digital')

@section('content')
<div class="space-y-8">
    <!-- Header Section with Search -->
    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Koleksi Buku <span class="bg-gradient-to-r from-pink-600 to-rose-500 bg-clip-text text-transparent">Digital</span>
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Kelola data perpustakaan digital Anda dengan mudah, cepat, dan modern.
            </p>
        </div>

        <!-- Search Bar -->
        <form action="{{ route('books.index') }}" method="GET" class="w-full md:w-96">
            <div class="relative flex items-center">
                <input type="text" 
                       name="search" 
                       value="{{ $search }}" 
                       placeholder="Cari judul, penulis, atau kategori..." 
                       class="w-full rounded-2xl border border-pink-100 bg-white py-3 pl-11 pr-4 text-sm shadow-sm placeholder:text-slate-400 focus:border-pink-500 focus:outline-none focus:ring-4 focus:ring-pink-500/10 transition-all duration-200">
                <div class="absolute left-4 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                @if($search)
                    <a href="{{ route('books.index') }}" class="absolute right-4 text-slate-400 hover:text-pink-600 transition-colors duration-150">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Active Search Info -->
    @if($search)
        <div class="flex items-center gap-2 rounded-xl bg-pink-50/50 border border-pink-100/50 px-4 py-2 text-sm text-pink-700">
            <span>Menampilkan hasil pencarian untuk: <strong>"{{ $search }}"</strong></span>
            <a href="{{ route('books.index') }}" class="ml-2 font-semibold underline hover:text-pink-900">Bersihkan</a>
        </div>
    @endif

    <!-- Books Grid -->
    @if($books->count() > 0)
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @foreach($books as $book)
                <div class="group relative flex flex-col overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-sm hover:shadow-xl hover:border-pink-100 hover:-translate-y-1 transition-all duration-300">
                    <!-- Category Badge -->
                    <span class="absolute top-4 left-4 z-10 rounded-full bg-white/90 backdrop-blur-sm px-3 py-1 text-xs font-semibold text-pink-600 shadow-sm border border-pink-50">
                        {{ $book->category }}
                    </span>

                    <!-- Book Cover Container -->
                    <div class="relative aspect-[3/4] w-full overflow-hidden bg-slate-100">
                        @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" 
                                 alt="Cover {{ $book->title }}" 
                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-103">
                        @else
                            <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-tr from-pink-50 to-rose-50/30 text-pink-300">
                                <i class="fa-solid fa-image text-4xl mb-2"></i>
                                <span class="text-xs text-pink-400 font-medium">Tidak ada cover</span>
                            </div>
                        @endif
                    </div>

                    <!-- Book Info -->
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex-1">
                            <h3 class="font-bold text-slate-900 group-hover:text-pink-600 transition-colors duration-200 line-clamp-1">
                                {{ $book->title }}
                            </h3>
                            <p class="mt-1 text-xs font-medium text-slate-400">
                                Oleh <span class="text-slate-600">{{ $book->author }}</span>
                            </p>
                            <p class="mt-3 text-xs text-slate-500 line-clamp-2">
                                {{ $book->description }}
                            </p>
                        </div>
                        
                        <!-- Divider & Footer Info -->
                        <div class="mt-4 pt-4 border-t border-slate-50 flex items-center justify-between text-[11px] text-slate-400">
                            <span>
                                <i class="fa-regular fa-building mr-1"></i>{{ $book->publisher }}
                            </span>
                            <span class="font-semibold bg-slate-100 text-slate-600 rounded-md px-1.5 py-0.5">
                                {{ $book->year }}
                            </span>
                        </div>

                        <!-- Action Buttons Row (Completely responsive, always accessible) -->
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-end gap-1.5">
                            <a href="{{ route('books.show', $book->id) }}" 
                               class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-slate-50 text-slate-500 hover:bg-pink-50 hover:text-pink-600 transition-all duration-200"
                               title="Lihat Detail">
                                <i class="fa-solid fa-eye text-sm"></i>
                            </a>
                            <a href="{{ route('books.edit', $book->id) }}" 
                               class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-slate-50 text-slate-500 hover:bg-pink-50 hover:text-pink-600 transition-all duration-200"
                               title="Edit Buku">
                                <i class="fa-solid fa-pen-to-square text-sm"></i>
                            </a>
                            <button type="button"
                                    onclick="confirmDelete('{{ $book->id }}', '{{ $book->title }}')"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-red-50/50 text-red-500 hover:bg-red-50 hover:text-red-600 transition-all duration-200"
                                    title="Hapus Buku">
                                <i class="fa-solid fa-trash-can text-sm"></i>
                            </button>
                            <form id="delete-form-{{ $book->id }}" action="{{ route('books.destroy', $book->id) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Custom styled pagination -->
        <div class="mt-12">
            {{ $books->appends(['search' => $search])->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-pink-200 bg-white py-16 px-4 text-center">
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-pink-50 text-pink-500 mb-4">
                <i class="fa-solid fa-book-open text-3xl"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Belum Ada Buku</h3>
            <p class="mt-2 max-w-sm text-sm text-slate-500">
                @if($search)
                    Tidak dapat menemukan buku dengan kata kunci "{{ $search }}". Coba cari kata kunci lain.
                @else
                    Koleksi perpustakaan digital Anda masih kosong. Mulai tambahkan buku pertama Anda sekarang!
                @endif
            </p>
            <div class="mt-6 flex gap-4">
                @if($search)
                    <a href="{{ route('books.index') }}" class="rounded-xl border border-pink-200 px-4 py-2.5 text-sm font-semibold text-pink-600 hover:bg-pink-50 transition-colors duration-150">
                        Lihat Semua Buku
                    </a>
                @else
                    <a href="{{ route('books.create') }}" class="rounded-xl bg-gradient-to-r from-pink-500 to-rose-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-pink-100 hover:from-pink-600 hover:to-rose-600 transition-all duration-200 hover:shadow-md">
                        <i class="fa-solid fa-plus mr-1.5"></i> Tambah Buku Baru
                    </a>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
