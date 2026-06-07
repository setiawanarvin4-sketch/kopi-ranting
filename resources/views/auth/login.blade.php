{{-- FILE: resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Kopi Ranting</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0D0D0D] flex items-center justify-center p-4">

    {{-- Background blur circles --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 -left-20 w-72 h-72 bg-[#E8591A]/8 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 -right-20 w-72 h-72 bg-[#E8591A]/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative w-full max-w-md">

        {{-- Logo --}}
        <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center mx-auto mb-5
            shadow-xl shadow-[#E8591A]/30 overflow-hidden p-25">
    <img src="{{ asset('images/logo.png') }}"
         alt="Kopi Ranting"
         class="w-full h-full object-contain">
</div>

        {{-- Card --}}
        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-3xl p-8">

            <h2 class="text-xl font-bold text-white mb-1">Selamat Datang</h2>
            <p class="text-white/30 text-sm mb-7">Masuk ke dashboard admin Kopi Ranting</p>

            {{-- Error --}}
            @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-2xl mb-6 text-sm flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-white/40 mb-2">
                        Email
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="admin@kopiranting.com"
                           required autofocus
                           class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3.5
                                  text-white placeholder-white/20 text-sm
                                  focus:outline-none focus:border-[#E8591A]/60 focus:bg-white/8
                                  transition-colors duration-200">
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-white/40 mb-2">
                        Password
                    </label>
                    <input type="password" name="password"
                           placeholder="••••••••"
                           required
                           class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3.5
                                  text-white placeholder-white/20 text-sm
                                  focus:outline-none focus:border-[#E8591A]/60 focus:bg-white/8
                                  transition-colors duration-200">
                </div>

                {{-- Remember --}}
                <div class="flex items-center gap-2.5">
                    <input type="checkbox" name="remember" id="remember"
                           class="w-4 h-4 rounded accent-[#E8591A]">
                    <label for="remember" class="text-sm text-white/40 cursor-pointer">Ingat saya</label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold
                               py-4 rounded-2xl transition-all duration-300 text-sm
                               shadow-lg shadow-[#E8591A]/20 hover:shadow-[#E8591A]/40
                               hover:-translate-y-0.5 active:scale-98">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>

        <p class="text-center text-white/15 text-xs mt-6">&copy; {{ date('Y') }} Kopi Ranting</p>
    </div>
</body>
</html>