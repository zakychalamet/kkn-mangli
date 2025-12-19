@extends('admin.layouts.app')

@section('title', 'Kelola Anggota')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold neon-text mb-2">Kelola Anggota</h1>
        <p class="text-gray-400">Total: {{ count($members) }} anggota</p>
    </div>
    <a href="{{ route('admin.members.create') }}" class="px-6 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-black font-bold rounded-lg hover:shadow-lg transition">
        + Tambah Anggota
    </a>
</div>

<div class="neon-border rounded-lg overflow-hidden bg-slate-950/50">
    <table class="w-full">
        <thead>
            <tr class="border-b border-cyan-500/30 bg-slate-900/50">
                <th class="px-6 py-3 text-left text-sm font-semibold">Nama</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">NIM</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Posisi</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Jurusan</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $member)
            <tr class="border-b border-cyan-500/20 hover:bg-slate-900/50 transition">
                <td class="px-6 py-3">{{ $member->name }}</td>
                <td class="px-6 py-3">{{ $member->nim }}</td>
                <td class="px-6 py-3 text-cyan-400">{{ $member->position }}</td>
                <td class="px-6 py-3 text-gray-400">{{ $member->major }}</td>
                <td class="px-6 py-3 text-sm">
                    <a href="{{ route('admin.members.edit', $member) }}" class="text-cyan-400 hover:text-cyan-300 mr-3">Edit</a>
                    <form method="POST" action="{{ route('admin.members.destroy', $member) }}" class="inline" onsubmit="return confirm('Yakin?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-400">Tidak ada data anggota</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
