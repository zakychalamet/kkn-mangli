@extends('layouts.app')

@section('title', 'Program Kerja')

@section('content')
<div class="relative min-h-screen pt-20">
    <div class="absolute top-0 right-0 w-96 h-96 bg-purple-500/5 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="mb-16">
            <h1 class="text-5xl font-bold neon-text mb-4">PROGRAM KERJA KKN</h1>
            <div class="h-1 w-32 bg-gradient-to-r from-cyan-500 to-blue-500"></div>
        </div>

        <div class="space-y-8">
            @forelse($programs as $program)
            <div class="neon-border p-8 rounded-lg bg-gradient-to-r from-slate-950/50 to-purple-950/30 backdrop-blur-sm hover:from-slate-900/70 hover:to-purple-900/50 group">
                <div class="flex items-start gap-6">
                    <div class="text-6xl flex-shrink-0 group-hover:scale-110 transition">{{ $program->icon }}</div>
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold text-cyan-400 mb-3">{{ $program->title }}</h3>
                        <p class="text-gray-400 mb-4 leading-relaxed">{{ $program->description }}</p>
                        <div class="flex flex-wrap gap-6 text-sm">
                            <div class="flex gap-2 items-center">
                                <span class="w-2 h-2 bg-cyan-500 rounded-full"></span>
                                <span class="text-gray-300"><strong>Status:</strong></span>
                                <span class="text-cyan-400">{{ $program->status }}</span>
                            </div>
                            @if($program->start_date)
                            <div class="flex gap-2 items-center">
                                <span class="w-2 h-2 bg-cyan-500 rounded-full"></span>
                                <span class="text-gray-300"><strong>Periode:</strong></span>
                                <span class="text-gray-400">{{ $program->start_date->format('d/m/Y') }} - {{ $program->end_date->format('d/m/Y') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-12 neon-border p-8 rounded-lg">
                <p class="text-gray-400">Belum ada data program.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
