@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="relative min-h-screen flex items-center justify-center pt-20">
    <!-- Animated Background Elements -->
    <div class="absolute top-20 left-10 w-64 h-64 bg-cyan-500/10 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-20 right-10 w-64 h-64 bg-purple-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-20">
            <h1 class="text-6xl md:text-7xl font-black mb-6">
                <span class="gradient-text">COMING SOON</span>
            </h1>
            <h2 class="text-3xl md:text-4xl font-bold neon-text mb-6">KKN DESA MANGLI</h2>
            <p class="text-xl text-gray-400 mb-12 max-w-2xl mx-auto">
                Melabangkan keteguhan, kedaliaman, dan fokus, serta mengeri tentungan acakan.
            </p>
            <a href="{{ route('program') }}" class="inline-block px-8 py-4 bg-gradient-to-r from-cyan-500 to-blue-500 text-black font-bold rounded-lg neon-glow hover:shadow-2xl transform hover:scale-105">
                Lihat Program Kami
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Our Location Card -->
            <div class="neon-border p-8 rounded-xl bg-slate-950/50 backdrop-blur-sm">
                <h3 class="text-2xl font-bold neon-text mb-6">OUR LOCATION</h3>
                <div class="flex gap-6 mb-6">
                    <div class="w-32 h-32 rounded-lg border-2 border-cyan-500 overflow-hidden">
                        <img src="https://via.placeholder.com/150x150" alt="Map" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <p class="text-cyan-400 font-bold text-sm mb-2">Mangli</p>
                        <p class="text-gray-300 font-bold text-xl mb-4">
                            DESA MANGLI, KECAMATAN KUWARASAN, KABUPATEN KEBUMEN, JAWA TENGAH
                        </p>
                        <p class="text-gray-400 text-sm">Recently viewed</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm">
                    Situasi dusun: melabangkan kesejahteraan alam, harapan baru, dan kepedulian terhadap kelestarian lingkungan...
                </p>
            </div>

            <!-- Release Info Card -->
            <div class="neon-border p-8 rounded-xl bg-slate-950/50 backdrop-blur-sm">
                <h3 class="text-2xl font-bold neon-text mb-6">RELEASE INFO</h3>
                <div class="space-y-4">
                    <div class="flex gap-4">
                        <div class="w-4 h-4 bg-cyan-500 rounded-full mt-2 flex-shrink-0"></div>
                        <div>
                            <p class="text-gray-300 font-semibold mb-1">Melabangkan keteguhan</p>
                            <p class="text-gray-400 text-sm">Kedaliaman, dan fokus, serta mengeri tentungan acakan.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-4 h-4 bg-cyan-500 rounded-full mt-2 flex-shrink-0"></div>
                        <div>
                            <p class="text-gray-300 font-semibold mb-1">Pisang: melabangkan potensi unggulan</p>
                            <p class="text-gray-400 text-sm">Desa Mangli, yaitu usaha sale pisang sebagai sumber ekonomi mayarakat.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-4 h-4 bg-cyan-500 rounded-full mt-2 flex-shrink-0"></div>
                        <div>
                            <p class="text-gray-300 font-semibold mb-1">Padi: melabangkan potensi utama</p>
                            <p class="text-gray-400 text-sm">Desa Mangli di bidang pertanian serta keseluakan dan kerendahan hati masyarakat...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Programs Overview -->
        <div class="mt-20">
            <h2 class="text-4xl font-bold text-center neon-text mb-12">PROGRAM KKN</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="neon-border p-6 rounded-lg bg-slate-950/50 hover:bg-slate-900/50 cursor-pointer group">
                    <div class="text-4xl mb-4 group-hover:scale-110 transition">🏗️</div>
                    <h3 class="text-lg font-bold text-cyan-400 mb-2">Infrastruktur</h3>
                    <p class="text-gray-400 text-sm">Pengembangan energi dan inovasi, serta memberi sentuhan futuristik.</p>
                </div>
                <div class="neon-border p-6 rounded-lg bg-slate-950/50 hover:bg-slate-900/50 cursor-pointer group">
                    <div class="text-4xl mb-4 group-hover:scale-110 transition">📚</div>
                    <h3 class="text-lg font-bold text-cyan-400 mb-2">Pendidikan</h3>
                    <p class="text-gray-400 text-sm">Pelatihan dan pengembangan sumber daya manusia berkualitas tinggi.</p>
                </div>
                <div class="neon-border p-6 rounded-lg bg-slate-950/50 hover:bg-slate-900/50 cursor-pointer group">
                    <div class="text-4xl mb-4 group-hover:scale-110 transition">💰</div>
                    <h3 class="text-lg font-bold text-cyan-400 mb-2">Ekonomi</h3>
                    <p class="text-gray-400 text-sm">Bulan tabit: melabangkan harapan baru dan kepedulian terhadap kelestarian.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
