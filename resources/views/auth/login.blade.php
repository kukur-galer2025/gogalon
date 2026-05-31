<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — GO GALON</title>
    <meta name="description" content="Sistem Manajemen Usaha Isi Ulang Air Galon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Outfit', sans-serif; }
        
        /* Custom input styles */
        .input-field {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 2.75rem;
            font-size: 0.875rem;
            color: #1e293b;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            transition: all 0.2s ease-in-out;
        }
        .input-field:focus {
            background-color: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            outline: none;
        }
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: color 0.2s;
        }
        .input-group:focus-within .input-icon {
            color: #3b82f6;
        }
    </style>
</head>
<body class="h-full flex bg-white text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900">

    <!-- Left Side: Visual / Branding (Hidden on Mobile) -->
    <div class="hidden lg:flex relative w-1/2 lg:w-7/12 bg-[#0f172a] overflow-hidden flex-col justify-between p-12 overflow-hidden">
        <!-- Abstract Background Elements -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-blue-500 rounded-full mix-blend-screen filter blur-[100px] opacity-40 animate-pulse"></div>
        <div class="absolute top-40 -right-20 w-80 h-80 bg-indigo-500 rounded-full mix-blend-screen filter blur-[100px] opacity-30"></div>
        <div class="absolute -bottom-40 left-20 w-[30rem] h-[30rem] bg-violet-600 rounded-full mix-blend-screen filter blur-[120px] opacity-20"></div>

        <!-- Glass overlay for texture -->
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0IiBoZWlnaHQ9IjQiPjxyZWN0IHdpZHRoPSI0IiBoZWlnaHQ9IjQiIGZpbGw9IiNmZmZmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSIvPjwvc3ZnPg==')] opacity-20"></div>

        <div class="relative z-10 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
            </div>
            <span class="font-display font-bold text-xl text-white tracking-wide">GO GALON</span>
        </div>

        <div class="relative z-10 max-w-xl">
            <h1 class="font-display text-4xl lg:text-5xl font-bold text-white leading-tight mb-6">
                Cara modern mengelola <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-300">depot air Anda.</span>
            </h1>
            <p class="text-lg text-slate-300 font-light leading-relaxed">
                Tinggalkan cara manual. Pantau penjualan, kelola stok operasional, hingga rekapitulasi pengeluaran bulanan dalam satu dashboard cerdas yang mudah digunakan.
            </p>
        </div>

        <div class="relative z-10">
            <div class="flex items-center gap-4">
                <div class="flex -space-x-3">
                    <div class="w-10 h-10 rounded-full border-2 border-[#0f172a] bg-blue-100 flex items-center justify-center text-xs font-bold text-blue-700">A</div>
                    <div class="w-10 h-10 rounded-full border-2 border-[#0f172a] bg-emerald-100 flex items-center justify-center text-xs font-bold text-emerald-700">P</div>
                    <div class="w-10 h-10 rounded-full border-2 border-[#0f172a] bg-amber-100 flex items-center justify-center text-xs font-bold text-amber-700">K</div>
                </div>
                <div class="text-sm">
                    <p class="text-white font-medium">Dipercaya oleh</p>
                    <p class="text-slate-400">Puluhan pengusaha air galon</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side: Login Form -->
    <div class="w-full lg:w-1/2 lg:w-5/12 flex items-center justify-center p-6 sm:p-12 bg-white relative">
        
        <!-- Mobile Logo (Shows only on small screens) -->
        <div class="absolute top-8 left-8 flex lg:hidden items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
            </div>
            <span class="font-display font-bold text-lg text-slate-800">GO GALON</span>
        </div>

        <div class="w-full max-w-md">
            
            <div class="text-center lg:text-left mb-10 mt-12 lg:mt-0">
                <h2 class="font-display text-3xl font-bold text-slate-800 mb-2">Selamat Datang 👋</h2>
                <p class="text-slate-500 text-sm">Silakan masukkan kredensial Anda untuk melanjutkan.</p>
            </div>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf
                
                <div class="space-y-1.5">
                    <label for="email" class="text-xs font-semibold text-slate-600 uppercase tracking-wide">Email</label>
                    <div class="relative input-group">
                        <svg class="w-5 h-5 input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="input-field" placeholder="admin@gogalon.com" required autofocus>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="flex justify-between items-center">
                        <label for="password" class="text-xs font-semibold text-slate-600 uppercase tracking-wide">Password</label>
                        <!-- Optional: Lupa Password link can go here -->
                    </div>
                    <div class="relative input-group">
                        <svg class="w-5 h-5 input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <input type="password" id="password" name="password" class="input-field" placeholder="••••••••" required>
                    </div>
                </div>

                @if($errors->any())
                    <div class="flex items-center gap-2 p-3 rounded-xl bg-red-50 text-red-500 text-sm font-medium border border-red-100">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <button type="submit" class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold rounded-xl shadow-lg shadow-blue-600/30 transition-all duration-200 transform hover:-translate-y-0.5 mt-4">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-12 text-center text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} GO GALON. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </div>

</body>
</html>
