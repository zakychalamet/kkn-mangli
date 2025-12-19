@extends('layouts.app')

@section('title', 'Tim KKN')

@section('content')
<div class="relative min-h-screen pt-20">
    <div class="absolute top-20 right-0 w-96 h-96 bg-purple-500/5 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="mb-16">
            <h1 class="text-5xl font-bold neon-text mb-4">TIM KKN DESA MANGLI</h1>
            <p class="text-gray-400 text-lg">Mahasiswa berdedikasi untuk pemberdayaan masyarakat</p>
            <div class="h-1 w-32 bg-gradient-to-r from-cyan-500 to-blue-500 mt-4"></div>
        </div>

        @if($coordinator || $wakil)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-20">
            @if($coordinator)
            <div class="neon-border p-8 rounded-lg bg-gradient-to-br from-slate-950/70 to-purple-950/50 backdrop-blur-sm">
                <h2 class="text-2xl font-bold neon-text mb-6">{{ $coordinator->position }}</h2>
                <div class="flex items-center gap-6">
                    <div class="neon-border p-2 rounded-lg flex-shrink-0">
                        <img src="{{ $coordinator->photo ?? 'https://via.placeholder.com/100' }}" alt="{{ $coordinator->name }}" class="w-24 h-24 rounded-lg object-cover">
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-100 mb-2">{{ $coordinator->name }}</h3>
                        <p class="text-cyan-400 font-semibold mb-1">NIM: {{ $coordinator->nim }}</p>
                        <p class="text-gray-400 text-sm">{{ $coordinator->major }}</p>
                    </div>
                </div>
            </div>
            @endif

            @if($wakil)
            <div class="neon-border p-8 rounded-lg bg-gradient-to-br from-slate-950/70 to-purple-950/50 backdrop-blur-sm">
                <h2 class="text-2xl font-bold neon-text mb-6">{{ $wakil->position }}</h2>
                <div class="flex items-center gap-6">
                    <div class="neon-border p-2 rounded-lg flex-shrink-0">
                        <img src="{{ $wakil->photo ?? 'https://via.placeholder.com/100' }}" alt="{{ $wakil->name }}" class="w-24 h-24 rounded-lg object-cover">
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-100 mb-2">{{ $wakil->name }}</h3>
                        <p class="text-cyan-400 font-semibold mb-1">NIM: {{ $wakil->nim }}</p>
                        <p class="text-gray-400 text-sm">{{ $wakil->major }}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif

        @if($members->count() > 0)
        <div>
            <h2 class="text-3xl font-bold neon-text mb-8">ANGGOTA TIM</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @foreach($members as $member)
                <div class="neon-border p-6 rounded-lg bg-slate-950/50 backdrop-blur-sm hover:bg-slate-900/70 group text-center">
                    <div class="mb-4 overflow-hidden rounded-lg">
                        <img src="{{ $member->photo ?? 'https://via.placeholder.com/150' }}" alt="{{ $member->name }}" class="w-full h-40 object-cover group-hover:scale-110 transition duration-300">
                    </div>
                    <h3 class="text-lg font-bold text-gray-100 mb-2">{{ $member->name }}</h3>
                    <p class="text-cyan-400 font-semibold text-sm mb-2">NIM: {{ $member->nim }}</p>
                    <p class="text-gray-400 text-xs">{{ $member->major }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
