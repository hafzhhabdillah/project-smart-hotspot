<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#171717">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Administrator Login — Smart Hotspot</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{font-family:'Plus Jakarta Sans',sans-serif}
        body{background:#f5f5f5;color:#171717}
        .field{width:100%;border:1px solid #e5e5e5;border-radius:11px;padding:13px 14px;font-size:12px;outline:none;background:#fff;color:#171717}
        .field:focus{border-color:#737373;box-shadow:0 0 0 3px #1717170b}
        .btn{width:100%;border-radius:11px;background:#171717;color:#fff;padding:13px;font-size:11px;font-weight:800;transition:.2s}
        .btn:hover{background:#383838;transform:translateY(-1px)}
        [x-cloak]{display:none!important}
    </style>
</head>
<body class="flex min-h-screen items-center justify-center p-5">
    <main class="grid w-full max-w-5xl overflow-hidden rounded-[24px] border border-neutral-200 bg-white shadow-[0_24px_80px_rgba(0,0,0,.07)] md:grid-cols-2">
        <section class="relative hidden min-h-[570px] flex-col justify-between overflow-hidden bg-[#171717] p-10 text-white md:flex">
            <div class="absolute -right-28 -top-28 h-80 w-80 rounded-full border border-white/10"></div>
            <div class="absolute -right-12 -top-12 h-48 w-48 rounded-full border border-white/10"></div>
            <div class="relative z-10 flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/20 bg-white text-[11px] font-extrabold text-[#171717]">SH</span><span class="text-sm font-extrabold tracking-tight">Smart Hotspot</span></div>
            <div class="relative z-10"><p class="mb-4 text-[9px] font-extrabold uppercase tracking-[.2em] text-neutral-400">Network management system</p><h1 class="max-w-sm text-4xl font-extrabold leading-tight tracking-tight">Manage your network. <span class="text-neutral-400">Stay connected.</span></h1><p class="mt-5 max-w-xs text-xs leading-6 text-neutral-400">Kelola pengguna, pantau sesi aktif, dan awasi performa router MikroTik dalam satu dashboard.</p></div>
            <div class="relative z-10 flex items-center justify-between text-[9px] text-neutral-500"><span>TKJ × RPL</span><span>SMART HOTSPOT · ADMIN</span></div>
        </section>
        <section class="flex min-h-[570px] flex-col justify-center p-7 sm:p-12" x-data="{showPass:false}">
            <div class="mb-9 md:hidden"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#171717] text-[11px] font-extrabold text-white">SH</span><p class="mt-3 text-sm font-extrabold">Smart Hotspot</p></div>
            <div class="mb-8"><p class="text-[9px] font-extrabold uppercase tracking-[.17em] text-neutral-400">Welcome back</p><h2 class="mt-2 text-2xl font-extrabold tracking-tight">Administrator Login</h2><p class="mt-2 text-xs text-neutral-500">Masuk untuk mengelola jaringan hotspot.</p></div>
            @if ($errors->any())<div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">{{ $errors->first() }}</div>@endif
            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">@csrf
                <div><label class="mb-2 block text-[10px] font-bold text-neutral-700">Email Administrator</label><input type="email" name="email" value="{{ old('email', 'admin@hotspot.local') }}" required autofocus placeholder="admin@hotspot.local" class="field"></div>
                <div><label class="mb-2 block text-[10px] font-bold text-neutral-700">Password</label><div class="relative"><input :type="showPass?'text':'password'" name="password" required placeholder="Masukkan password" class="field pr-16"><button type="button" @click="showPass=!showPass" class="absolute right-4 top-1/2 -translate-y-1/2 text-[9px] font-bold text-neutral-500 hover:text-black" x-text="showPass?'Sembunyikan':'Lihat'"></button></div></div>
                <label class="flex items-center gap-2 text-[10px] font-medium text-neutral-500"><input type="checkbox" name="remember" class="rounded border-neutral-300"> Ingat sesi saya</label>
                <button type="submit" class="btn">Masuk ke Dashboard <span class="ml-1">→</span></button>
            </form>
            <div class="mt-10 border-t border-neutral-100 pt-5 text-center text-[9px] text-neutral-400">Akses khusus administrator · MikroTik API</div>
        </section>
    </main>
</body>
</html>