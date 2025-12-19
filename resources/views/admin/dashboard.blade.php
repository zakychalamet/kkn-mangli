@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold neon-text mb-2">Dashboard</h1>
    <p class="text-gray-400">Selamat datang di Panel Admin KKN Desa Mangli</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
    <div class="neon-border p-6 rounded-lg bg-slate-950/50">
        <p class="text-gray-400 mb-2">Total Anggota</p>
        <p class="text-4xl font-bold neon-text">{{ $totalMembers }}</p>
    </div>
    <div class="neon-border p-6 rounded-lg bg-slate-950/50">
        <p class="text-gray-400 mb-2">Total Program</p>
        <p class="text-4xl font-bold neon-text">{{ $totalPrograms }}</p>
    </div>
    <div class="neon-border p-6 rounded-lg bg-slate-950/50">
        <p class="text-gray-400 mb-2">Total Galeri</p>
        <p class="text-4xl font-bold neon-text">{{ $totalGalleries }}</p>
    </div>
    <div class="neon-border p-6 rounded-lg bg-slate-950/50">
        <p class="text-gray-400 mb-2">Pesan Masuk</p>
        <p class="text-4xl font-bold text-red-400">{{ $unreadMessages }}</p>
        <p class="text-xs text-gray-500 mt-2">dari {{ $totalMessages }} pesan</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <a href="{{ route('admin.members.index') }}" class="neon-border p-6 rounded-lg bg-slate-950/50 hover:bg-slate-900/50 transition group">
        <p class="text-2xl font-bold neon-text mb-2">👥</p>
        <h3 class="text-lg font-bold text-gray-100 mb-2">Kelola Anggota</h3>
        <p class="text-gray-400 text-sm">Tambah, edit, atau hapus anggota KKN</p>
        <p class="text-cyan-400 text-sm mt-4 group-hover:translate-x-2 transition">Buka →</p>
    </a>

    <a href="{{ route('admin.programs.index') }}" class="neon-border p-6 rounded-lg bg-slate-950/50 hover:bg-slate-900/50 transition group">
        <p class="text-2xl font-bold neon-text mb-2">📋</p>
        <h3 class="text-lg font-bold text-gray-100 mb-2">Kelola Program</h3>
        <p class="text-gray-400 text-sm">Kelola program kerja dan kegiatan</p>
        <p class="text-cyan-400 text-sm mt-4 group-hover:translate-x-2 transition">Buka →</p>
    </a>

    <a href="{{ route('admin.galleries.index') }}" class="neon-border p-6 rounded-lg bg-slate-950/50 hover:bg-slate-900/50 transition group">
        <p class="text-2xl font-bold neon-text mb-2">🖼️</p>
        <h3 class="text-lg font-bold text-gray-100 mb-2">Kelola Galeri</h3>
        <p class="text-gray-400 text-sm">Kelola foto dan dokumentasi kegiatan</p>
        <p class="text-cyan-400 text-sm mt-4 group-hover:translate-x-2 transition">Buka →</p>
    </a>

    <a href="{{ route('admin.messages.index') }}" class="neon-border p-6 rounded-lg bg-slate-950/50 hover:bg-slate-900/50 transition group">
        <p class="text-2xl font-bold neon-text mb-2">💬</p>
        <h3 class="text-lg font-bold text-gray-100 mb-2">Kelola Pesan</h3>
        <p class="text-gray-400 text-sm">Lihat dan kelola pesan dari pengunjung</p>
        <p class="text-cyan-400 text-sm mt-4 group-hover:translate-x-2 transition">Buka →</p>
    </a>
</div>
@endsection
