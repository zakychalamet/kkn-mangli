<nav class="relative bg-gradient-to-r from-slate-950 via-purple-950 to-slate-950 border-b-2 border-cyan-500 sticky top-0 z-50 neon-glow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 rounded-full border-2 border-cyan-500 flex items-center justify-center neon-glow">
                    <span class="text-cyan-400 font-bold text-lg">LP</span>
                </div>
                <a href="{{ route('home') }}" class="text-2xl font-bold neon-text">KKN MANGLI</a>
            </div>
            
            <div class="hidden md:flex space-x-1">
                <a href="{{ route('home') }}" class="px-4 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('home') ? 'bg-cyan-500/20 neon-border text-cyan-300' : 'text-gray-300 hover:text-cyan-400' }}">Beranda</a>
                <a href="{{ route('profile') }}" class="px-4 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('profile') ? 'bg-cyan-500/20 neon-border text-cyan-300' : 'text-gray-300 hover:text-cyan-400' }}">Profil Desa</a>
                <a href="{{ route('program') }}" class="px-4 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('program') ? 'bg-cyan-500/20 neon-border text-cyan-300' : 'text-gray-300 hover:text-cyan-400' }}">Program</a>
                <a href="{{ route('gallery') }}" class="px-4 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('gallery') ? 'bg-cyan-500/20 neon-border text-cyan-300' : 'text-gray-300 hover:text-cyan-400' }}">Galeri</a>
                <a href="{{ route('team') }}" class="px-4 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('team') ? 'bg-cyan-500/20 neon-border text-cyan-300' : 'text-gray-300 hover:text-cyan-400' }}">Tim KKN</a>
                <a href="{{ route('contact') }}" class="px-4 py-2 rounded-md text-sm font-semibold {{ request()->routeIs('contact') ? 'bg-cyan-500/20 neon-border text-cyan-300' : 'text-gray-300 hover:text-cyan-400' }}">Kontak</a>
            </div>
        </div>
    </div>
</nav>
