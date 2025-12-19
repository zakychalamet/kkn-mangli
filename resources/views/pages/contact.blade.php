@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<div class="relative min-h-screen pt-20">
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-cyan-500/5 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="mb-16">
            <h1 class="text-5xl font-bold neon-text mb-4">HUBUNGI KAMI</h1>
            <div class="h-1 w-32 bg-gradient-to-r from-cyan-500 to-blue-500"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div>
                <h2 class="text-2xl font-bold text-gray-100 mb-8">INFORMASI KONTAK</h2>
                
                <div class="neon-border p-6 rounded-lg bg-slate-950/50 mb-6">
                    <h3 class="text-xl font-bold text-cyan-400 mb-3">📍 Alamat</h3>
                    <p class="text-gray-400">Desa Mangli, Kecamatan Kuwarasan<br>Kabupaten Kebumen, Jawa Tengah</p>
                </div>

                <div class="neon-border p-6 rounded-lg bg-slate-950/50 mb-6">
                    <h3 class="text-xl font-bold text-cyan-400 mb-3">📞 Telepon</h3>
                    <p class="text-gray-400">+62 xxx-xxx-xxxx</p>
                </div>

                <div class="neon-border p-6 rounded-lg bg-slate-950/50 mb-6">
                    <h3 class="text-xl font-bold text-cyan-400 mb-3">✉️ Email</h3>
                    <p class="text-gray-400">info@kknmangli.com</p>
                </div>

                <div class="neon-border p-6 rounded-lg bg-slate-950/50">
                    <h3 class="text-xl font-bold text-cyan-400 mb-3">⏰ Jam Kerja</h3>
                    <p class="text-gray-400">Senin - Jumat: 08:00 - 17:00 WIB<br>Sabtu - Minggu: Tutup</p>
                </div>
            </div>

            <div>
                @if($errors->any())
                    <div class="mb-4 neon-border p-4 bg-red-950/50 rounded-lg text-red-400">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 neon-border p-4 bg-cyan-950/50 rounded-lg text-cyan-400">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="neon-border p-8 rounded-lg bg-slate-950/50 backdrop-blur-sm">
                    @csrf
                    <h2 class="text-2xl font-bold text-cyan-400 mb-6">KIRIM PESAN</h2>

                    <div class="mb-4">
                        <label class="block text-gray-300 font-semibold mb-2">Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500 focus:bg-slate-900 placeholder-gray-500" placeholder="Nama Anda" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 font-semibold mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500 focus:bg-slate-900 placeholder-gray-500" placeholder="Email Anda" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-300 font-semibold mb-2">Pesan</label>
                        <textarea name="message" rows="5" class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500 focus:bg-slate-900 placeholder-gray-500 resize-none" placeholder="Pesan Anda" required>{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-cyan-500 to-blue-500 text-black font-bold py-3 px-4 rounded-lg neon-glow hover:shadow-2xl transform hover:scale-105 transition">
                        KIRIM PESAN
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
