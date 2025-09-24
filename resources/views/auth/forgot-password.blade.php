<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skinalyze - Lupa Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#6b7280',
                        accent: '#3b82f6',
                        background: '#f1f5f9',
                        foreground: '#1f2937',
                        muted: '#6b7280',
                        card: 'rgba(255, 255, 255, 0.7)',
                        border: '#e5e7eb'
                    },
                    animation: {
                        'fade-in': 'fadeIn 1s ease-out forwards'
                    },
                    keyframes: {
                        fadeIn: { from: { opacity: 0, transform: 'translateY(20px)' }, to: { opacity: 1, transform: 'translateY(0)' } },
                    }
                }
            }
        }
    </script>
    <style>
        .form-input {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }
        .form-input:focus {
            outline: none;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
            background: rgba(255, 255, 255, 0.95);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-sky-50 flex items-center justify-center p-4">
    <!-- Animated background elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-gradient-to-r from-blue-500/20 to-sky-600/20 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-gradient-to-r from-cyan-400/20 to-blue-400/20 rounded-full blur-3xl opacity-50"></div>
    </div>

    <div class="w-full max-w-md">
        <div class="bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-2xl shadow-lg p-8 animate-fade-in">
            <div class="text-center mb-6">
                <a href="/" class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-sky-600 bg-clip-text text-transparent">Skinalyze</a>
                <h2 class="text-xl font-semibold text-gray-800 mt-2">Lupa Password Anda?</h2>
                <p class="text-gray-600 text-sm mt-2">
                    Jangan khawatir. Masukkan email Anda dan kami akan mengirimkan tautan untuk mengatur ulang password Anda.
                </p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg text-sm" role="alert">
                    <p>{{ session('status') }}</p>
                </div>
            @endif


            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block mb-2 text-sm font-medium text-gray-700">Email</label>
                    <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus />
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3 text-center transition-colors">
                        Kirim Tautan Reset
                    </button>
                </div>
            </form>

            <div class="text-center mt-6">
                <a href="{{ route('login') }}" class="text-sm font-medium text-blue-600 hover:underline">
                    ← Kembali ke Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
