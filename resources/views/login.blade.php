<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Login - Ara Book Store</title>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-md">
        <!-- Logo & Branding -->
        <div class="text-center mb-7">
            <div class="w-14 h-14 rounded-2xl bg-pink-600 text-white flex items-center justify-center mx-auto mb-3 shadow-md shadow-pink-600/20">
                <span class="material-icons text-3xl">menu_book</span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                Ara <span class="text-pink-600">Book Store</span>
            </h1>
            <p class="text-sm text-slate-500 mt-1">Silakan masuk untuk mengelola toko dan transaksi.</p>
        </div>

        <!-- Card Login -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-8">
            <!-- Alert Error -->
            @error('login_error')
                <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-r-xl mb-5 shadow-sm flex items-center gap-3">
                    <span class="material-icons text-red-500 text-[20px] shrink-0">error_outline</span>
                    <span class="text-sm font-medium">{{ $message }}</span>
                </div>
            @enderror

            <!-- Form Login -->
            <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Input Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <div class="relative">
                        <span class="material-icons text-slate-400 text-[20px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                            mail_outline
                        </span>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="nama@email.com"
                            class="w-full pl-11 pr-4 py-2.5 text-sm border border-slate-300 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 transition-all"
                        >
                    </div>
                </div>

                <!-- Input Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="material-icons text-slate-400 text-[20px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                            lock_outline
                        </span>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            required
                            placeholder="••••••••"
                            class="w-full pl-11 pr-11 py-2.5 text-sm border border-slate-300 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 transition-all"
                        >
                        <button
                            type="button"
                            onclick="toggle_password()"
                            title="Tampilkan/Sembunyikan Password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-1 rounded-lg transition-colors"
                        >
                            <span id="eye-icon" class="material-icons text-[20px] block">visibility_off</span>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center cursor-pointer select-none">
                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded border-slate-300 text-pink-600 focus:ring-pink-500/30 accent-pink-600 cursor-pointer"
                        >
                        <span class="ml-2 text-sm text-slate-600">Ingat saya</span>
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 bg-pink-600 hover:bg-pink-700 text-white font-semibold text-sm py-3 px-4 rounded-xl shadow-sm shadow-pink-600/20 transition-all duration-200 cursor-pointer"
                >
                    <span class="material-icons text-[18px]">login</span>
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-slate-400 mt-6">
            &copy; {{ date('Y') }} Ara Book Store. All rights reserved.
        </p>
    </div>

    <script>
        function toggle_password() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility_off';
            }
        }
    </script>
</body>
</html>