@extends('layouts.app')

@section('title', 'Galeri Kegiatan')

@section('content')
<div class="relative min-h-screen pt-20">
    <div class="absolute top-0 left-0 w-96 h-96 bg-cyan-500/5 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="mb-16">
            <h1 class="text-5xl font-bold neon-text mb-4">GALERI KEGIATAN</h1>
            <div class="h-1 w-32 bg-gradient-to-r from-cyan-500 to-blue-500"></div>
        </div>

        @if($galleries->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            @foreach($galleries as $gallery)
            <div class="group relative overflow-hidden rounded-lg neon-border bg-slate-950/50 cursor-pointer">
                <img src="{{ $gallery->image }}" alt="{{ $gallery->title }}" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col items-center justify-end p-4">
                    <p class="text-white font-bold text-center mb-2">{{ $gallery->title }}</p>
                    <p class="text-gray-300 text-xs text-center">{{ $gallery->date?->format('d/m/Y') ?? 'Tanpa tanggal' }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="flex justify-center">
            {{ $galleries->links() }}
        </div>
        @else
        <div class="text-center py-12 neon-border p-8 rounded-lg">
            <p class="text-gray-400">Belum ada galeri kegiatan.</p>
        </div>
        @endif
    </div>
</div>
@endsection
