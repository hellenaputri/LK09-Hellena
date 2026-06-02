@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Back Button -->
    <!-- Back Button & Actions Row -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('books.index') }}" class="group flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:border-pink-200 hover:text-pink-600 hover:bg-pink-50/50 transition-all duration-200" title="Kembali ke Daftar">
                <i class="fa-solid fa-chevron-left transition-transform duration-200 group-hover:-translate-x-0.5"></i>
            </a>
            <div>
                <span class="inline-flex items-center rounded-full bg-pink-50 px-2.5 py-0.5 text-xs font-semibold text-pink-600 border border-pink-100">
                    {{ $book->category }}
                </span>
                <h1 class="text-xl font-bold text-slate-900 mt-1 line-clamp-1">Detail Buku</h1>
            </div>
        </div>

        <!-- Quick Actions (Self-aligned on mobile) -->
        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a href="{{ route('books.edit', $book->id) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:border-pink-200 hover:text-pink-600 hover:bg-pink-50/20 transition-all duration-200">
                <i class="fa-solid fa-pen-to-square"></i> Ubah
            </a>
            <button type="button" 
                    onclick="confirmDelete('{{ $book->id }}', '{{ $book->title }}')" 
                    class="inline-flex items-center gap-1.5 rounded-xl border border-red-100 bg-red-50 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-100 hover:border-red-200 transition-all duration-200">
                <i class="fa-solid fa-trash-can"></i> Hapus
            </button>
            <form id="delete-form-{{ $book->id }}" action="{{ route('books.destroy', $book->id) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>

    <!-- Main Detail Card -->
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-3">
            <!-- Left Side: Cover Image -->
            <div class="relative bg-slate-50 flex items-center justify-center p-8 border-b md:border-b-0 md:border-r border-slate-100">
                <div class="aspect-[3/4] w-full max-w-[240px] overflow-hidden rounded-2xl shadow-xl shadow-slate-200/80 border border-slate-100 group relative">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" 
                             alt="Cover {{ $book->title }}" 
                             class="h-full w-full object-cover transition-transform duration-500 hover:scale-105">
                    @else
                        <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-tr from-pink-50 to-rose-50/30 text-pink-300">
                            <i class="fa-solid fa-image text-5xl mb-2"></i>
                            <span class="text-xs font-semibold text-pink-400">Tidak ada cover</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Side: Details Info -->
            <div class="md:col-span-2 p-6 sm:p-8 flex flex-col justify-between">
                <div class="space-y-6">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                            {{ $book->title }}
                        </h2>
                        <p class="text-sm font-semibold text-pink-600 mt-2">
                            <i class="fa-solid fa-user-pen mr-1.5"></i>Ditulis oleh {{ $book->author }}
                        </p>
                    </div>

                    <!-- Metadata Grid -->
                    <div class="grid grid-cols-2 gap-4 rounded-2xl bg-slate-50 p-4 border border-slate-100/50">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Penerbit</span>
                            <p class="text-sm font-bold text-slate-800 mt-0.5 flex items-center gap-1.5">
                                <i class="fa-solid fa-building-columns text-xs text-pink-400"></i>{{ $book->publisher }}
                            </p>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Tahun Terbit</span>
                            <p class="text-sm font-bold text-slate-800 mt-0.5 flex items-center gap-1.5">
                                <i class="fa-solid fa-calendar text-xs text-pink-400"></i>{{ $book->year }}
                            </p>
                        </div>
                        <div class="col-span-2 pt-2 border-t border-slate-200/50">
                            <span class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Kategori</span>
                            <p class="text-sm font-bold text-slate-800 mt-0.5 flex items-center gap-1.5">
                                <i class="fa-solid fa-tag text-xs text-pink-400"></i>{{ $book->category }}
                            </p>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-2">
                        <h3 class="text-sm font-bold text-slate-900 flex items-center gap-1.5">
                            <i class="fa-solid fa-align-left text-xs text-pink-500"></i> Sinopsis / Deskripsi
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line bg-white/50">
                            {{ $book->description }}
                        </p>
                    </div>
                </div>

                <!-- Footer details timestamps -->
                <div class="mt-8 pt-4 border-t border-slate-100 flex justify-between text-[10px] text-slate-400">
                    <span>Ditambahkan: {{ $book->created_at->translatedFormat('d M Y, H:i') }}</span>
                    <span>Terakhir diubah: {{ $book->updated_at->translatedFormat('d M Y, H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

