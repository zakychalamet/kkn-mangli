<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - KKN Desa Mangli</title>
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
<body class="flex items-center justify-center min-h-screen">
    <div class="neon-border p-8 rounded-xl bg-slate-950/50 backdrop-blur-sm max-w-md w-full mx-4">
        <h1 class="text-3xl font-bold neon-text mb-2 text-center">Admin Panel</h1>
        <p class="text-gray-400 text-center mb-8">KKN Desa Mangli</p>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-950/50 border border-red-500 rounded-lg text-red-400 text-sm">
                {{ $errors->first('credentials') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            
            <div class="mb-6">
                <label class="block text-gray-300 font-semibold mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500" placeholder="admin@kkn.com">
            </div>

            <div class="mb-6">
                <label class="block text-gray-300 font-semibold mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-2 bg-slate-900/50 border border-cyan-500/30 rounded-lg text-gray-100 focus:outline-none focus:border-cyan-500" placeholder="Masukkan password">
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-cyan-500 to-blue-500 text-black font-bold py-2 px-4 rounded-lg hover:shadow-2xl transform hover:scale-105 transition">
                Login
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-cyan-500/30">
            <p class="text-gray-400 text-sm mb-2"><strong>Kredensial Demo:</strong></p>
            <p class="text-gray-500 text-xs mb-1">Email: <code class="bg-slate-900/50 px-2 py-1 rounded">admin@kkn.com</code></p>
            <p class="text-gray-500 text-xs">Password: <code class="bg-slate-900/50 px-2 py-1 rounded">admin123456</code></p>
        </div>
    </div>
</body>
</html>
