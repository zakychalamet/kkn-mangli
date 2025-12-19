<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin KKN Desa Mangli</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #0f0a1e 0%, #1a0f3d 50%, #0f1a3d 100%);
            background-attachment: fixed;
        }
        .neon-text {
            color: #00ffff;
            text-shadow: 0 0 10px #00ffff, 0 0 20px #00ffff, 0 0 30px #0099ff;
        }
        .neon-border {
            border: 2px solid #00ffff;
            box-shadow: inset 0 0 10px rgba(0, 255, 255, 0.2), 0 0 15px rgba(0, 255, 255, 0.5);
        }
    </style>
</head>
<body class="text-gray-100">
    <nav class="relative bg-gradient-to-r from-slate-950 via-purple-950 to-slate-950 border-b-2 border-cyan-500 neon-glow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold neon-text">KKN ADMIN</a>
                <div class="flex items-center gap-4">
                    <p class="text-gray-300">{{ session('admin_email') }}</p>
                    <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 rounded-lg transition text-sm font-semibold">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-950/50 border border-green-500 rounded-lg text-green-400">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
