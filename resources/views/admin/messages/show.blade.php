@extends('admin.layouts.app')

@section('title', 'Detail Pesan')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold neon-text mb-2">Detail Pesan</h1>
        <p class="text-gray-400">{{ $message->created_at->format('d/m/Y H:i') }}</p>
    </div>
    <a href="{{ route('admin.messages.index') }}" class="px-6 py-2 border border-gray-500 text-gray-300 font-semibold rounded-lg hover:border-gray-400 transition">
        Kembali
    </a>
</div>

<div class="neon-border p-8 rounded-lg bg-slate-950/50 max-w-3xl">
    <div class="mb-8">
        <h2 class="text-gray-400 font-semibold mb-2">Dari</h2>
        <p class="text-2xl font-bold text-gray-100">{{ $message->name }}</p>
        <p class="text-cyan-400">{{ $message->email }}</p>
    </div>

    <div class="border-b border-cyan-500/20 pb-8 mb-8">
        <h2 class="text-gray-400 font-semibold mb-4">Pesan</h2>
        <p class="text-gray-300 leading-relaxed whitespace-pre-wrap">{{ $message->message }}</p>
    </div>

    <div class="flex gap-4">
        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Yakin ingin menghapus?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition">
                Hapus Pesan
            </button>
        </form>
    </div>
</div>
@endsection
