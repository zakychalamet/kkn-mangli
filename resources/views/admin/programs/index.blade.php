@extends('admin.layouts.app')

@section('title', 'Kelola Program')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold neon-text mb-2">Kelola Program</h1>
        <p class="text-gray-400">Total: {{ count($programs) }} program</p>
    </div>
    <a href="{{ route('admin.programs.create') }}" class="px-6 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-black font-bold rounded-lg hover:shadow-lg transition">
        + Tambah Program
    </a>
</div>

<div class="neon-border rounded-lg overflow-hidden bg-slate-950/50">
    <table class="w-full">
        <thead>
            <tr class="border-b border-cyan-500/30 bg-slate-900/50">
                <th class="px-6 py-3 text-left text-sm font-semibold">Judul</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Tanggal Mulai</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($programs as $program)
            <tr class="border-b border-cyan-500/20 hover:bg-slate-900/50 transition">
                <td class="px-6 py-3">
                    <div class="flex items-center gap-2">
                        <span class="text-2xl">{{ $program->icon }}</span>
                        {{ $program->title }}
                    </div>
                </td>
                <td class="px-6 py-3">
                    <span class="px-3 py-1 bg-cyan-500/20 text-cyan-400 rounded-full text-xs font-semibold">{{ $program->status }}</span>
                </td>
                <td class="px-6 py-3 text-gray-400">{{ $program->start_date?->format('d/m/Y') ?? '-' }}</td>
                <td class="px-6 py-3 text-sm">
                    <a href="{{ route('admin.programs.edit', $program) }}" class="text-cyan-400 hover:text-cyan-300 mr-3">Edit</a>
                    <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" class="inline" onsubmit="return confirm('Yakin?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-8 text-center text-gray-400">Tidak ada data program</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
