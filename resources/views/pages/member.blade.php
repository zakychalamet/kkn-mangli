@extends('layouts.app')

@section('title', 'Anggota')

@section('content')
<div class="bg-blue-600 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold">Anggota KKN</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($members as $member)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <img src="{{ $member->photo ?? 'https://via.placeholder.com/300x300' }}" alt="{{ $member->name }}" class="w-full h-64 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $member->name }}</h3>
                <p class="text-blue-600 font-semibold mb-2">{{ $member->position }}</p>
                <p class="text-gray-600 text-sm mb-2">NIM: {{ $member->nim }}</p>
                <p class="text-gray-600 text-sm">{{ $member->major }}</p>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-8">
            <p class="text-gray-600">Belum ada data anggota.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
