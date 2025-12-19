@extends('layouts.app')

@section('title', 'Profil Desa')

@section('content')
<div class="relative min-h-screen pt-20">
    <div class="absolute top-0 left-0 w-96 h-96 bg-cyan-500/5 rounded-full blur-3xl"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="mb-16">
            <h1 class="text-5xl font-bold neon-text mb-4">PROFIL DESA MANGLI</h1>
            <div class="h-1 w-32 bg-gradient-to-r from-cyan-500 to-blue-500"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-20">
            <div>
                <h2 class="text-3xl font-bold text-gray-100 mb-6">Tentang Desa Kami</h2>
                <p class="text-gray-400 mb-4 leading-relaxed">
                    Desa Mangli adalah sebuah desa yang kaya akan potensi alam dan budaya lokal. 
                    Dengan penduduk yang ramah dan gotong royong, desa ini menjadi tempat yang 
                    sempurna untuk pelaksanaan program KKN.
                </p>
                <p class="text-gray-400 leading-relaxed">
                    Potensi pertanian, perkebunan, dan kerajinan tangan menjadi fokus utama 
                    pengembangan ekonomi desa.
                </p>
            </div>
            <div class="neon-border p-4 rounded-lg overflow-hidden bg-slate-950/50">
                <img src="https://via.placeholder.com/500x400" alt="Desa Mangli" class="rounded-lg w-full h-full object-cover">
            </div>
        </div>

        <h2 class="text-3xl font-bold neon-text mb-12">INFORMASI DESA</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-20">
            <div class="neon-border p-8 rounded-lg bg-slate-950/50 backdrop-blur-sm">
                <h3 class="text-2xl font-bold text-cyan-400 mb-6">📊 Demografi</h3>
                <ul class="space-y-4 text-gray-400">
                    <li class="flex gap-3">
                        <span class="text-cyan-500">▸</span>
                        <span><strong class="text-gray-300">Jumlah Penduduk:</strong> ~5,000 orang</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="text-cyan-500">▸</span>
                        <span><strong class="text-gray-300">Luas Wilayah:</strong> ~25 km²</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="text-cyan-500">▸</span>
                        <span><strong class="text-gray-300">Mata Pencaharian Utama:</strong> Pertanian</span>
                    </li>
                </ul>
            </div>
            <div class="neon-border p-8 rounded-lg bg-slate-950/50 backdrop-blur-sm">
                <h3 class="text-2xl font-bold text-cyan-400 mb-6">🏛️ Fasilitas</h3>
                <ul class="space-y-4 text-gray-400">
                    <li class="flex gap-3">
                        <span class="text-cyan-500">✓</span>
                        <span>Sekolah Dasar & Menengah</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="text-cyan-500">✓</span>
                        <span>Puskesmas</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="text-cyan-500">✓</span>
                        <span>Kantor Desa</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
