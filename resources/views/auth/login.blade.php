<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator — Smart Hotspot</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>

    <style id="charcoal-white-theme">
        :root { color-scheme: dark; --surface:#171717; --surface-raised:#202020; --surface-soft:#262626; --line:#383838; --muted:#a3a3a3; --paper:#f5f5f5; }
        html { scroll-behavior:smooth; background:var(--surface); }
        body { background:var(--surface)!important; color:var(--paper)!important; font-family:'Plus Jakarta Sans',sans-serif; }
        ::selection { background:#e5e5e5!important; color:#171717!important; }
        nav { background:rgba(23,23,23,.92)!important; border-color:var(--line)!important; box-shadow:0 8px 30px rgba(0,0,0,.16); }
        main { max-width:1280px!important; }
        main > .grid > div,
        main > div[x-show],
        main > div.bg-slate-900\/60 { background:var(--surface-raised)!important; border:1px solid var(--line)!important; box-shadow:0 14px 40px rgba(0,0,0,.16)!important; }
        [class*="bg-slate-950"] { background-color:#171717!important; }
        [class*="bg-slate-900"] { background-color:#202020!important; }
        [class*="bg-slate-800"] { background-color:#2b2b2b!important; }
        [class*="border-slate-"] { border-color:var(--line)!important; }
        [class*="divide-slate-"] > :not([hidden]) ~ :not([hidden]) { border-color:var(--line)!important; }
        [class*="text-slate-100"],[class*="text-slate-200"],[class*="text-white"] { color:#f5f5f5!important; }
        [class*="text-slate-300"],[class*="text-slate-400"],[class*="text-slate-500"] { color:var(--muted)!important; }
        [class*="text-cyan-"],[class*="text-blue-"],[class*="text-indigo-"],[class*="text-purple-"] { color:#e5e5e5!important; }
        [class*="from-cyan-"],[class*="to-blue-"],[class*="bg-gradient-to-"] { background-image:none!important; }
        button[class*="from-cyan-"],button[class*="to-blue-"] { background:#f5f5f5!important; color:#171717!important; border:1px solid #f5f5f5!important; box-shadow:none!important; }
        button[class*="from-cyan-"]:hover,button[class*="to-blue-"]:hover { background:#d4d4d4!important; }
        [class*="focus:border-cyan-"]:focus { border-color:#e5e5e5!important; box-shadow:0 0 0 3px rgba(229,229,229,.1); }
        input,select { color:#f5f5f5!important; background:#171717!important; border-color:var(--line)!important; }
        input::placeholder { color:#737373!important; }
        table { min-width:760px; }
        thead { background:#262626!important; }
        tbody tr { transition:background .18s ease; }
        tbody tr:hover { background:rgba(255,255,255,.035)!important; }
        th { color:#a3a3a3!important; font-weight:600; letter-spacing:.08em; }
        td { color:#e5e5e5; }
        .rounded-3xl { border-radius:22px!important; }
        .rounded-2xl { border-radius:16px!important; }
        button,a,input,select { transition:all .2s ease; }
        button:focus-visible,input:focus-visible,select:focus-visible { outline:2px solid #e5e5e5; outline-offset:2px; }
        @media (max-width:640px) {
            nav > div { min-height:68px; height:auto!important; padding-top:12px; padding-bottom:12px; gap:12px; align-items:flex-start!important; }
            nav > div > div:first-child p { max-width:175px; }
            nav > div > div:last-child { flex-wrap:wrap; justify-content:flex-end; }
            main { padding-top:24px!important; }
            main > div:nth-of-type(2) { align-items:stretch!important; }
            main input[type="text"] { width:100%!important; }
        }
        @media (prefers-reduced-motion:reduce) { *,*::before,*::after { scroll-behavior:auto!important; transition:none!important; animation:none!important; } }
    </style>

</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Efek Cahaya Latar Belakang -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-cyan-500/15 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-blue-600/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10" x-data="{ showPass: false }">
        <div class="bg-slate-900/80 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 shadow-2xl space-y-6">

            <!-- Header -->
            <div class="text-center space-y-2">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center font-bold text-lg text-white shadow-lg shadow-cyan-500/25">
                    SH
                </div>
                <h1 class="text-xl font-bold tracking-tight text-white">Portal Administrator</h1>
                <p class="text-xs text-slate-400">Smart Hotspot Management System • TKJ & RPL</p>
            </div>

            <!-- Alert Error -->
            @if ($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Email Administrator</label>
                    <input type="email" name="email" value="{{ old('email', 'admin@hotspot.local') }}" required autofocus
                           placeholder="admin@hotspot.local"
                           class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-cyan-500 transition">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Password</label>
                    <div class="relative">
                        <input :type="showPass ? 'text' : 'password'" name="password" required
                               placeholder="••••••••"
                               class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-4 py-3 pr-16 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-cyan-500 transition">
                        <button type="button" @click="showPass = !showPass"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 hover:text-cyan-400 font-medium">
                            <span x-text="showPass ? 'Sembunyi' : 'Lihat'"></span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-700 bg-slate-950 text-cyan-500 focus:ring-0">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-semibold text-sm shadow-lg shadow-cyan-500/20 transition cursor-pointer">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="pt-4 border-t border-slate-800/80 text-center">
                <p class="text-[11px] text-slate-500">Akses khusus pengelola jaringan. Terhubung ke MikroTik API.</p>
            </div>
        </div>
    </div>

</body>
</html>
