@extends('admin.layouts.app')

@section('title', 'Edit Galeri')

@section('content')
<h1 class="text-3xl font-bold neon-text mb-8">Edit Galeri</h1>

<div class="neon-border p-8 rounded-lg bg-slate-950/50 max-w-2xl">
    <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label class="block text-gray-300 font-semibold mb-2">Judul Galeri</label>
            <input type="text" name="title" value="{{ old('title', $gallery->title) }}" required class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500">
            @error('title')<p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-300 font-semibold mb-2">URL Gambar</label>
            <input type="url" name="image" value="{{ old('image', $gallery->image) }}" required class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500">
            @error('image')<p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-300 font-semibold mb-2">Deskripsi</label>
            <textarea name="description" rows="4" class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500">{{ old('description', $gallery->description) }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-gray-300 font-semibold mb-2">Tanggal</label>
            <input type="date" name="date" value="{{ old('date', $gallery->date?->format('Y-m-d')) }}" class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500">
        </div>

        <div class="flex gap-4">
            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-black font-bold rounded-lg hover:shadow-lg transition">
                Perbarui
            </button>
            <a href="{{ route('admin.galleries.index') }}" class="px-6 py-2 border border-gray-500 text-gray-300 font-semibold rounded-lg hover:border-gray-400 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
