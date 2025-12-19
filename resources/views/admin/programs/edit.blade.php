@extends('admin.layouts.app')

@section('title', 'Edit Program')

@section('content')
<h1 class="text-3xl font-bold neon-text mb-8">Edit Program</h1>

<div class="neon-border p-8 rounded-lg bg-slate-950/50 max-w-2xl">
    <form method="POST" action="{{ route('admin.programs.update', $program) }}">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label class="block text-gray-300 font-semibold mb-2">Judul Program</label>
            <input type="text" name="title" value="{{ old('title', $program->title) }}" required class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500">
            @error('title')<p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-300 font-semibold mb-2">Deskripsi</label>
            <textarea name="description" rows="4" required class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500">{{ old('description', $program->description) }}</textarea>
            @error('description')<p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-300 font-semibold mb-2">Icon (Emoji)</label>
            <input type="text" name="icon" value="{{ old('icon', $program->icon) }}" class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500">
            @error('icon')<p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-300 font-semibold mb-2">Status</label>
            <select name="status" required class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500">
                <option value="Sedang Berjalan" {{ $program->status === 'Sedang Berjalan' ? 'selected' : '' }}>Sedang Berjalan</option>
                <option value="Selesai" {{ $program->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Direncanakan" {{ $program->status === 'Direncanakan' ? 'selected' : '' }}>Direncanakan</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-gray-300 font-semibold mb-2">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ old('start_date', $program->start_date?->format('Y-m-d')) }}" class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500">
            </div>
            <div>
                <label class="block text-gray-300 font-semibold mb-2">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ old('end_date', $program->end_date?->format('Y-m-d')) }}" class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500">
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-black font-bold rounded-lg hover:shadow-lg transition">
                Perbarui
            </button>
            <a href="{{ route('admin.programs.index') }}" class="px-6 py-2 border border-gray-500 text-gray-300 font-semibold rounded-lg hover:border-gray-400 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
