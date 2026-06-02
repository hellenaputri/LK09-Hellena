@extends('layouts.app')

@section('title', 'Ubah Buku: ' . $book->title)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Back Button & Title -->
    <div class="flex items-center gap-4">
        <a href="{{ route('books.index') }}" class="group flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:border-pink-200 hover:text-pink-600 hover:bg-pink-50/50 transition-all duration-200" title="Kembali ke Daftar">
            <i class="fa-solid fa-chevron-left transition-transform duration-200 group-hover:-translate-x-0.5"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Ubah Data Buku</h1>
            <p class="text-xs text-slate-500 mt-1">Sesuaikan informasi buku digital <span class="font-semibold text-pink-600">"{{ $book->title }}"</span>.</p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">
        <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Form Validation Alert -->
            @if($errors->any())
                <div class="rounded-2xl bg-red-50 border border-red-100 p-4 text-sm text-red-700 flex items-start gap-3">
                    <i class="fa-solid fa-circle-exclamation text-base mt-0.5 text-red-500"></i>
                    <div>
                        <span class="font-bold">Ada kesalahan input!</span> Silakan periksa kembali formulir di bawah ini.
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Title -->
                <div class="space-y-2 sm:col-span-2">
                    <label for="title" class="text-sm font-semibold text-slate-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-heading text-xs text-pink-500"></i> Judul Buku <span class="text-pink-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" 
                           placeholder="Masukkan judul lengkap buku..."
                           class="w-full rounded-xl border @error('title') border-red-300 focus:ring-red-500/10 focus:border-red-400 @else border-slate-200 focus:border-pink-500 focus:ring-pink-500/10 @enderror bg-white py-3 px-4 text-sm focus:outline-none focus:ring-4 transition-all duration-150">
                    @error('title')
                        <p class="text-xs font-medium text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Author -->
                <div class="space-y-2">
                    <label for="author" class="text-sm font-semibold text-slate-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-user-pen text-xs text-pink-500"></i> Penulis <span class="text-pink-500">*</span>
                    </label>
                    <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}" 
                           placeholder="Nama penulis..."
                           class="w-full rounded-xl border @error('author') border-red-300 focus:ring-red-500/10 focus:border-red-400 @else border-slate-200 focus:border-pink-500 focus:ring-pink-500/10 @enderror bg-white py-3 px-4 text-sm focus:outline-none focus:ring-4 transition-all duration-150">
                    @error('author')
                        <p class="text-xs font-medium text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Publisher -->
                <div class="space-y-2">
                    <label for="publisher" class="text-sm font-semibold text-slate-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-building-columns text-xs text-pink-500"></i> Penerbit <span class="text-pink-500">*</span>
                    </label>
                    <input type="text" name="publisher" id="publisher" value="{{ old('publisher', $book->publisher) }}" 
                           placeholder="Nama penerbit..."
                           class="w-full rounded-xl border @error('publisher') border-red-300 focus:ring-red-500/10 focus:border-red-400 @else border-slate-200 focus:border-pink-500 focus:ring-pink-500/10 @enderror bg-white py-3 px-4 text-sm focus:outline-none focus:ring-4 transition-all duration-150">
                    @error('publisher')
                        <p class="text-xs font-medium text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Year -->
                <div class="space-y-2">
                    <label for="year" class="text-sm font-semibold text-slate-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-calendar text-xs text-pink-500"></i> Tahun Terbit <span class="text-pink-500">*</span>
                    </label>
                    <input type="number" name="year" id="year" value="{{ old('year', $book->year) }}" 
                           placeholder="Contoh: 2024" min="1000" max="{{ date('Y') + 1 }}"
                           class="w-full rounded-xl border @error('year') border-red-300 focus:ring-red-500/10 focus:border-red-400 @else border-slate-200 focus:border-pink-500 focus:ring-pink-500/10 @enderror bg-white py-3 px-4 text-sm focus:outline-none focus:ring-4 transition-all duration-150">
                    @error('year')
                        <p class="text-xs font-medium text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div class="space-y-2">
                    <label for="category" class="text-sm font-semibold text-slate-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-tags text-xs text-pink-500"></i> Kategori <span class="text-pink-500">*</span>
                    </label>
                    <input type="text" name="category" id="category" value="{{ old('category', $book->category) }}" 
                           placeholder="Contoh: Fiksi, Sains, Sejarah..."
                           class="w-full rounded-xl border @error('category') border-red-300 focus:ring-red-500/10 focus:border-red-400 @else border-slate-200 focus:border-pink-500 focus:ring-pink-500/10 @enderror bg-white py-3 px-4 text-sm focus:outline-none focus:ring-4 transition-all duration-150">
                    @error('category')
                        <p class="text-xs font-medium text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="space-y-2 sm:col-span-2">
                    <label for="description" class="text-sm font-semibold text-slate-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-align-left text-xs text-pink-500"></i> Deskripsi Buku <span class="text-pink-500">*</span>
                    </label>
                    <textarea name="description" id="description" rows="4" 
                              placeholder="Masukkan deskripsi atau sinopsis singkat buku..."
                              class="w-full rounded-xl border @error('description') border-red-300 focus:ring-red-500/10 focus:border-red-400 @else border-slate-200 focus:border-pink-500 focus:ring-pink-500/10 @enderror bg-white py-3 px-4 text-sm focus:outline-none focus:ring-4 transition-all duration-150">{{ old('description', $book->description) }}</textarea>
                    @error('description')
                        <p class="text-xs font-medium text-red-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Book Cover Upload with Client Preview -->
                <div class="space-y-2 sm:col-span-2">
                    <label class="text-sm font-semibold text-slate-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-image text-xs text-pink-500"></i> Cover Buku <span class="text-xs text-slate-400">(Kosongkan jika tidak ingin mengubah)</span>
                    </label>
                    
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                        <!-- Cover Preview Box -->
                        <div id="cover-preview-wrapper" class="relative flex aspect-[3/4] w-32 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-pink-100 bg-slate-50 text-slate-400">
                            @if($book->cover)
                                <img id="cover-preview-img" src="{{ asset('storage/' . $book->cover) }}" alt="Pratinjau Cover" class="h-full w-full object-cover">
                                <div id="cover-placeholder" class="hidden flex flex-col items-center text-center p-2 text-slate-400">
                                    <i class="fa-solid fa-file-image text-2xl mb-1 text-pink-300"></i>
                                    <span class="text-[10px] font-medium leading-tight">Belum ada gambar</span>
                                </div>
                            @else
                                <img id="cover-preview-img" src="" alt="Pratinjau Cover" class="hidden h-full w-full object-cover">
                                <div id="cover-placeholder" class="flex flex-col items-center text-center p-2 text-slate-400">
                                    <i class="fa-solid fa-file-image text-2xl mb-1 text-pink-300"></i>
                                    <span class="text-[10px] font-medium leading-tight">Belum ada gambar</span>
                                </div>
                            @endif
                        </div>

                        <!-- Upload Zone -->
                        <div class="flex-grow">
                            <label for="cover" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed @error('cover') border-red-300 bg-red-50/20 hover:bg-red-50/50 @else border-slate-200 bg-white hover:bg-pink-50/10 hover:border-pink-300 @enderror rounded-2xl cursor-pointer transition-all duration-200 group">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4">
                                    <i class="fa-solid fa-cloud-arrow-up text-2xl mb-2 text-slate-400 group-hover:text-pink-500 transition-colors duration-150"></i>
                                    <p class="mb-1 text-sm text-slate-600"><span class="font-bold text-pink-500">Klik untuk ganti cover</span> atau seret file</p>
                                    <p class="text-[10px] text-slate-400">PNG, JPG, JPEG, atau WEBP (Maksimal 2MB)</p>
                                </div>
                                <input id="cover" name="cover" type="file" accept="image/*" class="hidden" onchange="previewImage(event)">
                            </label>
                            @error('cover')
                                <p class="text-xs font-medium text-red-500 mt-1.5"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button Section -->
            <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('books.index') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors duration-150">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-gradient-to-r from-pink-500 to-rose-500 px-6 py-3 text-sm font-semibold text-white shadow-sm shadow-pink-100 hover:from-pink-600 hover:to-rose-600 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                    <i class="fa-solid fa-circle-check mr-1.5"></i> Perbarui Buku
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

