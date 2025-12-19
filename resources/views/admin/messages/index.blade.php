@extends('admin.layouts.app')

@section('title', 'Kelola Pesan')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold neon-text mb-2">Kelola Pesan</h1>
    <p class="text-gray-400">Total: {{ $messages->total() }} pesan ({{ $messages->where('is_read', false)->count() ?? 0 }} belum dibaca)</p>
</div>

<div class="neon-border rounded-lg overflow-hidden bg-slate-950/50">
    <table class="w-full">
        <thead>
            <tr class="border-b border-cyan-500/30 bg-slate-900/50">
                <th class="px-6 py-3 text-left text-sm font-semibold">Nama</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Email</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Tanggal</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $message)
            <tr class="border-b border-cyan-500/20 hover:bg-slate-900/50 transition {{ !$message->is_read ? 'bg-slate-900/30' : '' }}">
                <td class="px-6 py-3 font-semibold">{{ $message->name }}</td>
                <td class="px-6 py-3 text-gray-400">{{ $message->email }}</td>
                <td class="px-6 py-3 text-gray-400 text-sm">{{ $message->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-6 py-3">
                    @if($message->is_read)
                        <span class="px-3 py-1 bg-green-500/20 text-green-400 rounded-full text-xs font-semibold">Dibaca</span>
                    @else
                        <span class="px-3 py-1 bg-red-500/20 text-red-400 rounded-full text-xs font-semibold">Belum Dibaca</span>
                    @endif
                </td>
                <td class="px-6 py-3 text-sm">
                    <a href="{{ route('admin.messages.show', $message) }}" class="text-cyan-400 hover:text-cyan-300 mr-3">Lihat</a>
                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="inline" onsubmit="return confirm('Yakin?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-400">Tidak ada pesan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6 flex justify-center">
    {{ $messages->links() }}
</div>
@endsection
