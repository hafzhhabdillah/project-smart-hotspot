<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#171717">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Dashboard — Smart Hotspot</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#171717;--charcoal:#202020;--muted:#737373;--line:#e5e5e5;--canvas:#f5f5f5;--white:#fff}
        *{font-family:'Plus Jakarta Sans',sans-serif}
        body{background:var(--canvas);color:var(--ink)}
        [x-cloak]{display:none!important}
        .sidebar-link{display:flex;align-items:center;gap:12px;width:100%;padding:11px 13px;border:1px solid transparent;border-radius:11px;color:#a3a3a3;font-size:12px;font-weight:600;text-align:left;transition:background .18s,color .18s,border-color .18s}
        .sidebar-link:hover{background:#ffffff12;color:#fff}
        .sidebar-link.active{background:#fff;color:#171717}
        .sidebar-link svg{width:17px;height:17px;flex:none}
        .panel{background:#fff;border:1px solid var(--line);border-radius:17px}
        .eyebrow{font-size:9px;letter-spacing:.15em;text-transform:uppercase;font-weight:800;color:#858585}
        .field{width:100%;background:#fff;border:1px solid #e5e5e5;border-radius:10px;padding:10px 12px;font-size:12px;color:#222;outline:none}
        .field:focus{border-color:#737373;box-shadow:0 0 0 3px #1717170b}
        .btn-dark{background:#171717;color:#fff;border-radius:10px;padding:10px 14px;font-size:11px;font-weight:700;transition:.18s}
        .btn-dark:hover{background:#383838;transform:translateY(-1px)}
        .btn-light{background:#fff;border:1px solid #e5e5e5;color:#333;border-radius:10px;padding:9px 12px;font-size:11px;font-weight:700}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:700px}
        th{background:#fafafa;color:#858585;text-align:left;font-size:9px;letter-spacing:.1em;text-transform:uppercase;font-weight:800;padding:14px 17px;border-bottom:1px solid var(--line);white-space:nowrap}
        td{padding:14px 17px;border-bottom:1px solid #f0f0f0;font-size:11px;color:#555;vertical-align:middle}
        tbody tr:last-child td{border-bottom:0}
        tbody tr:hover{background:#fcfcfc}
        .metric-track{height:6px;background:#ededed;border-radius:99px;overflow:hidden}
        .metric-fill{height:100%;background:#262626;border-radius:99px;transition:width .4s ease}
        .mobile-overlay{background:#0008;backdrop-filter:blur(3px)}
        @media(max-width:900px){.sidebar{width:76px!important;padding-left:10px!important;padding-right:10px!important}.brand-copy,.nav-copy,.sidebar-caption,.router-copy{display:none}.sidebar-link{justify-content:center}.main-area{margin-left:76px!important}.sidebar-logo{margin-left:auto;margin-right:auto}}
        @media(max-width:640px){.sidebar{width:270px!important;transform:translateX(-100%);transition:transform .22s ease;padding:22px!important}.sidebar.mobile-open{transform:translateX(0)}.sidebar.mobile-open .brand-copy,.sidebar.mobile-open .nav-copy,.sidebar.mobile-open .sidebar-caption,.sidebar.mobile-open .router-copy{display:block}.sidebar.mobile-open .sidebar-link{justify-content:flex-start}.main-area{margin-left:0!important}.page-content{padding:20px 14px!important}.topbar{padding:13px 14px!important}.stat-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}.stat-card{padding:15px!important}.stat-value{font-size:23px!important}}
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{transition:none!important;animation:none!important;scroll-behavior:auto!important}}
    </style>
</head>
<body x-data="hotspotDashboard({
    connected: {{ $connected ? 'true' : 'false' }},
    resource: {{ Js::from($resource) }},
    active: {{ Js::from($active) }},
    users: {{ Js::from($users) }}
})">
    <div x-show="mobileMenu" x-cloak @click="mobileMenu=false" class="mobile-overlay fixed inset-0 z-40 sm:hidden"></div>
    <aside x-bind:class="mobileMenu ? 'mobile-open' : ''" class="sidebar fixed inset-y-0 left-0 z-50 flex w-[258px] flex-col bg-[#171717] px-5 py-6">
        <a href="{{ route('admin.dashboard') }}" class="mb-9 flex items-center gap-3 px-1">
            <span class="sidebar-logo flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 bg-white text-[11px] font-extrabold tracking-tight text-[#171717]">SH</span>
            <span class="brand-copy"><span class="block text-[13px] font-extrabold tracking-tight text-white">Smart Hotspot</span><span class="mt-0.5 block text-[9px] font-semibold tracking-[.13em] text-neutral-500">NETWORK MANAGEMENT</span></span>
        </a>
        <div class="sidebar-caption mb-3 px-3 text-[9px] font-extrabold uppercase tracking-[.18em] text-neutral-600">Workspace</div>
        <nav class="space-y-1">
            <button @click="setTab('overview')" :class="tab==='overview'?'active':''" class="sidebar-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/></svg><span class="nav-copy">Dashboard</span>
            </button>
            <button @click="setTab('users')" :class="tab==='users'?'active':''" class="sidebar-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg><span class="nav-copy">Hotspot Users</span>
            </button>
            <button @click="setTab('active')" :class="tab==='active'?'active':''" class="sidebar-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/><path d="M3 12h2m14 0h2"/></svg><span class="nav-copy">Active Sessions</span>
                <span class="nav-copy ml-auto rounded-md bg-white/10 px-2 py-0.5 text-[9px] text-white" x-text="active.length"></span>
            </button>
            <button @click="setTab('monitor')" :class="tab==='monitor'?'active':''" class="sidebar-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4M7 10h3l2-3 3 6 2-3h1"/></svg><span class="nav-copy">Router Monitoring</span>
            </button>
            <button @click="setTab('settings')" :class="tab==='settings'?'active':''" class="sidebar-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.6a8 8 0 0 1-1.5.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.5-.9l-1.7.6-1.4-2.4 1.4-1.1a7 7 0 0 1 0-1.8l-1.4-1.1 1.4-2.4 1.7.6a8 8 0 0 1 1.5-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.5.9l1.7-.6 1.4 2.4-1.4 1.1a7 7 0 0 1 0 1.7Z" transform="translate(-1 -1)"/></svg><span class="nav-copy">Settings</span>
            </button>
        </nav>
        <div class="mt-auto">
            <div class="router-copy mb-4 rounded-xl border border-white/10 bg-white/[.04] p-4">
                <div class="mb-3 flex items-center justify-between"><span class="text-[9px] font-extrabold uppercase tracking-[.15em] text-neutral-500">Router status</span><span class="h-2 w-2 rounded-full" :class="connected?'bg-emerald-400':'bg-rose-400'"></span></div>
                <div class="text-xs font-bold text-white" x-text="connected?'Connected':'Disconnected'"></div>
                <p class="mt-1 truncate text-[10px] text-neutral-500" x-text="resource['board-name']||'MikroTik RouterOS'"></p>
            </div>
            <form action="{{ route('logout') }}" method="POST">@csrf
                <button class="sidebar-link hover:!bg-white/10 hover:!text-white" type="submit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg><span class="nav-copy">Sign out</span>
                </button>
            </form>
            <p class="sidebar-caption mt-5 px-3 text-[9px] font-medium tracking-wide text-neutral-600">SMART HOTSPOT · ADMIN</p>
        </div>
    </aside>

    <div class="main-area ml-[258px] min-h-screen">
        <header class="topbar sticky top-0 z-30 flex items-center justify-between border-b border-[#e5e5e5] bg-white/90 px-8 py-4 backdrop-blur-xl">
            <div class="flex items-center gap-3">
                <button @click="mobileMenu=!mobileMenu" class="rounded-lg border border-neutral-200 p-2 text-neutral-700 sm:hidden" aria-label="Open menu"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
                <div><p class="eyebrow hidden sm:block">Smart Hotspot / <span x-text="pageLabel"></span></p><h1 class="mt-0.5 text-base font-extrabold tracking-tight sm:text-lg" x-text="pageTitle">Dashboard Overview</h1></div>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="hidden items-center gap-2 rounded-full border border-neutral-200 bg-white px-3 py-2 sm:flex">
                    <span class="h-2 w-2 rounded-full" :class="connected?'bg-emerald-500':'bg-rose-500'"></span>
                    <span class="text-[10px] font-bold text-neutral-700" x-text="connected?'Router online':'Router offline'"></span>
                </div>
                <button @click="refreshData()" class="btn-light flex items-center gap-2"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.5-2L20 12M4 12l2.9 5a7 7 0 0 0 11.5-2"/></svg><span class="hidden sm:inline">Refresh</span></button>
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#171717] text-[10px] font-extrabold text-white">AD</div>
            </div>
        </header>

        <main class="page-content mx-auto max-w-[1480px] space-y-6 px-8 py-7">
            @if (session('success'))<div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">{{ session('success') }}</div>@endif
            @if (session('error'))<div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">{{ session('error') }}</div>@endif
            @if ($errors->any())<div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-semibold text-amber-800">{{ $errors->first() }}</div>@endif

            <section x-show="tab==='overview'" x-cloak class="space-y-6">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                    <div><p class="eyebrow">Network at a glance</p><h2 class="mt-1 text-2xl font-extrabold tracking-tight">Welcome back, Admin.</h2><p class="mt-1 text-xs text-neutral-500">Pantau jaringan dan kelola akses hotspot dari satu tempat.</p></div>
                    <div class="flex items-center gap-2 text-[10px] font-semibold text-neutral-400"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> AUTO SYNC · 5 SECONDS</div>
                </div>

                <div class="stat-grid grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article class="panel stat-card p-5"><div class="flex items-center justify-between"><p class="eyebrow">Total Hotspot Users</p><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-neutral-100 text-neutral-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/></svg></span></div><div class="stat-value mt-5 text-3xl font-extrabold tracking-tight" x-text="users.length">0</div><p class="mt-2 text-[10px] text-neutral-400">Akun yang terdaftar di MikroTik</p></article>
                    <article class="panel stat-card p-5"><div class="flex items-center justify-between"><p class="eyebrow">Active Sessions</p><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-neutral-100 text-neutral-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span></div><div class="stat-value mt-5 text-3xl font-extrabold tracking-tight" x-text="active.length">0</div><p class="mt-2 text-[10px] text-neutral-400">Perangkat yang sedang online</p></article>
                    <article class="panel stat-card p-5"><div class="flex items-center justify-between"><p class="eyebrow">Router CPU Usage</p><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-neutral-100 text-neutral-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M9 9h6v6H9zM9 1v4m6-4v4M9 19v4m6-4v4M1 9h4m-4 6h4m14-6h4m-4 6h4"/></svg></span></div><div class="stat-value mt-5 text-3xl font-extrabold tracking-tight" x-text="cpu+'%'">0%</div><div class="metric-track mt-3"><div class="metric-fill" :style="'width:'+cpu+'%'"></div></div><p class="mt-2 text-[10px] text-neutral-400">Pemakaian prosesor router</p></article>
                    <article class="panel stat-card p-5"><div class="flex items-center justify-between"><p class="eyebrow">Router Uptime</p><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-neutral-100 text-neutral-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span></div><div class="mt-5 truncate text-xl font-extrabold tracking-tight" x-text="resource.uptime||'-'">-</div><p class="mt-2 text-[10px] text-neutral-400" x-text="resource['board-name']||'MikroTik device'"></p></article>
                </div>

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[1.35fr_.85fr]">
                    <article class="panel p-5">
                        <div class="flex items-start justify-between gap-3"><div><p class="eyebrow">Live performance</p><h3 class="mt-1 text-sm font-extrabold">Router resource monitor</h3><p class="mt-1 text-[10px] text-neutral-400">Snapshot data dari RouterOS API</p></div><span class="rounded-full bg-neutral-100 px-2.5 py-1 text-[9px] font-bold text-neutral-500">LIVE</span></div>
                        <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div><div class="mb-2 flex items-center justify-between"><span class="text-[11px] font-semibold text-neutral-600">CPU Load</span><span class="text-[11px] font-extrabold" x-text="cpu+'%'"></span></div><div class="metric-track"><div class="metric-fill" :style="'width:'+cpu+'%'"></div></div></div>
                            <div><div class="mb-2 flex items-center justify-between"><span class="text-[11px] font-semibold text-neutral-600">Memory Usage</span><span class="text-[11px] font-extrabold" x-text="memoryPercent+'%'"></span></div><div class="metric-track"><div class="metric-fill" :style="'width:'+memoryPercent+'%'"></div></div><p class="mt-1.5 text-[9px] text-neutral-400" x-text="formatBytes(memoryUsed)+' / '+formatBytes(resource['total-memory'])"></p></div>
                        </div>
                        <div class="mt-6 rounded-xl bg-[#f7f7f7] p-4"><div class="flex items-center justify-between"><span class="text-[10px] font-bold text-neutral-500">CPU history</span><span class="text-[9px] text-neutral-400">Last 12 updates</span></div><svg viewBox="0 0 600 100" preserveAspectRatio="none" class="mt-3 h-20 w-full overflow-visible"><path :d="sparkArea" fill="#171717" opacity=".07"></path><polyline :points="sparkPoints" fill="none" stroke="#262626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></polyline></svg></div>
                    </article>
                    <article class="panel p-5">
                        <div class="flex items-start justify-between"><div><p class="eyebrow">Router information</p><h3 class="mt-1 text-sm font-extrabold">Device overview</h3></div><span class="rounded-lg bg-neutral-100 p-2 text-neutral-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 9h10M7 13h4"/></svg></span></div>
                        <dl class="mt-5 space-y-4">
                            <div class="flex justify-between gap-3 border-b border-neutral-100 pb-3"><dt class="text-[10px] text-neutral-400">Board name</dt><dd class="max-w-[60%] truncate text-right text-[10px] font-bold text-neutral-800" x-text="resource['board-name']||'-'"></dd></div>
                            <div class="flex justify-between gap-3 border-b border-neutral-100 pb-3"><dt class="text-[10px] text-neutral-400">Architecture</dt><dd class="text-right text-[10px] font-bold text-neutral-800" x-text="resource['architecture-name']||'-'"></dd></div>
                            <div class="flex justify-between gap-3 border-b border-neutral-100 pb-3"><dt class="text-[10px] text-neutral-400">RouterOS version</dt><dd class="text-right text-[10px] font-bold text-neutral-800" x-text="resource.version||'-'"></dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-[10px] text-neutral-400">Platform</dt><dd class="text-right text-[10px] font-bold text-neutral-800" x-text="resource.platform||'-'"></dd></div>
                        </dl>
                        <div class="mt-5 rounded-xl border border-neutral-200 p-3"><div class="flex items-center gap-2"><span class="h-2 w-2 rounded-full" :class="connected?'bg-emerald-500':'bg-rose-500'"></span><span class="text-[10px] font-bold" x-text="connected?'API connection healthy':'API connection unavailable'"></span></div><p class="mt-1 pl-4 text-[9px] text-neutral-400">Status koneksi berdasarkan service RouterOS</p></div>
                    </article>
                </div>

                <article class="panel overflow-hidden">
                    <div class="flex flex-col justify-between gap-3 border-b border-neutral-100 p-5 sm:flex-row sm:items-center"><div><p class="eyebrow">Network activity</p><h3 class="mt-1 text-sm font-extrabold">Active sessions</h3><p class="mt-1 text-[10px] text-neutral-400">Perangkat yang saat ini terhubung ke hotspot</p></div><button @click="setTab('active')" class="btn-light">View all sessions →</button></div>
                    <div class="table-wrap"><table><thead><tr><th>Username</th><th>IP Address</th><th>MAC Address</th><th>Uptime</th><th>Traffic</th><th>Status</th></tr></thead><tbody>
                        <template x-for="item in active.slice(0,5)" :key="item['.id']"><tr><td class="font-bold text-neutral-800" x-text="item.user||'-'"></td><td class="font-mono text-[10px]" x-text="item.address||'-'"></td><td class="font-mono text-[10px]" x-text="item['mac-address']||'-'"></td><td x-text="item.uptime||'-'"></td><td class="font-mono text-[10px]" x-text="formatBytes((parseInt(item['bytes-in']||0)||0)+(parseInt(item['bytes-out']||0)||0))"></td><td><span class="inline-flex items-center gap-1.5 rounded-full bg-neutral-100 px-2.5 py-1 text-[9px] font-bold text-neutral-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Online</span></td></tr></template>
                        <tr x-show="active.length===0"><td colspan="6" class="py-10 text-center text-xs text-neutral-400">Belum ada sesi aktif.</td></tr>
                    </tbody></table></div>
                </article>
            </section>

            <section x-show="tab==='active'" x-cloak class="space-y-5">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end"><div><p class="eyebrow">Connection management</p><h2 class="mt-1 text-2xl font-extrabold tracking-tight">Active Sessions</h2><p class="mt-1 text-xs text-neutral-500">Pantau perangkat yang sedang menggunakan jaringan.</p></div><span class="rounded-full bg-white px-3 py-2 text-[10px] font-bold text-neutral-600 ring-1 ring-neutral-200" x-text="active.length+' connected'"></span></div>
                <article class="panel overflow-hidden"><div class="flex flex-col gap-3 border-b border-neutral-100 p-5 sm:flex-row sm:items-center sm:justify-between"><div><h3 class="text-sm font-extrabold">Connected devices</h3><p class="mt-1 text-[10px] text-neutral-400">Data diperbarui otomatis setiap 5 detik</p></div><div class="flex gap-2"><input x-model="searchActive" class="field sm:w-64" placeholder="Search username / IP"><button @click="exportCsv('active')" class="btn-light">Export CSV</button></div></div>
                    <div class="table-wrap"><table><thead><tr><th>Username</th><th>IP / MAC Address</th><th>Uptime</th><th>Session remaining</th><th>Traffic</th><th class="text-right">Action</th></tr></thead><tbody>
                        <template x-for="item in filteredActive" :key="item['.id']"><tr><td class="font-bold text-neutral-800" x-text="item.user||'-'"></td><td><div class="font-mono text-[10px] text-neutral-700" x-text="item.address||'-'"></div><div class="mt-1 font-mono text-[9px] text-neutral-400" x-text="item['mac-address']||'-'"></div></td><td x-text="item.uptime||'-'"></td><td x-text="item['session-time-left']||'Unlimited'"></td><td class="font-mono text-[10px]" x-text="formatBytes((parseInt(item['bytes-in']||0)||0)+(parseInt(item['bytes-out']||0)||0))"></td><td class="text-right"><form :action="'/admin/active/'+encodeURIComponent(item['.id'])" method="POST" onsubmit="return confirm('Putus sesi pengguna ini?')">@csrf @method('DELETE')<button class="rounded-lg border border-neutral-200 px-3 py-2 text-[10px] font-bold text-neutral-700 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">Disconnect</button></form></td></tr></template>
                        <tr x-show="filteredActive.length===0"><td colspan="6" class="py-12 text-center text-xs text-neutral-400">Tidak ada sesi yang cocok.</td></tr>
                    </tbody></table></div>
                </article>
            </section>

            <section x-show="tab==='users'" x-cloak class="space-y-5">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end"><div><p class="eyebrow">Account management</p><h2 class="mt-1 text-2xl font-extrabold tracking-tight">Hotspot Users</h2><p class="mt-1 text-xs text-neutral-500">Buat dan kelola akun yang tersimpan di MikroTik.</p></div><button @click="openAddModal=true" class="btn-dark">+ Create hotspot user</button></div>
                <article class="panel overflow-hidden"><div class="flex flex-col gap-3 border-b border-neutral-100 p-5 sm:flex-row sm:items-center sm:justify-between"><div><h3 class="text-sm font-extrabold">All accounts</h3><p class="mt-1 text-[10px] text-neutral-400" x-text="users.length+' registered accounts'"></p></div><div class="flex gap-2"><input x-model="searchUsers" class="field sm:w-64" placeholder="Search username"><button @click="exportCsv('users')" class="btn-light">Export CSV</button></div></div>
                    <div class="table-wrap"><table><thead><tr><th>Username</th><th>Profile</th><th>Uptime limit</th><th>Usage</th><th class="text-right">Actions</th></tr></thead><tbody>
                        <template x-for="user in filteredUsers" :key="user['.id']"><tr><td class="font-bold text-neutral-800" x-text="user.name||'-'"></td><td><span class="rounded-md bg-neutral-100 px-2.5 py-1 text-[9px] font-bold text-neutral-600" x-text="user.profile||'default'"></span></td><td class="font-mono text-[10px]" x-text="user['limit-uptime']||'Unlimited'"></td><td class="font-mono text-[10px]" x-text="user.uptime||'0s'"></td><td><div class="flex justify-end gap-2"><button @click="editUser(user)" class="rounded-lg bg-neutral-100 px-3 py-2 text-[10px] font-bold text-neutral-700 hover:bg-neutral-200">Edit</button><form :action="'/admin/users/'+encodeURIComponent(user['.id'])" method="POST" onsubmit="return confirm('Hapus akun ini dari MikroTik?')">@csrf @method('DELETE')<button class="rounded-lg border border-neutral-200 px-3 py-2 text-[10px] font-bold text-neutral-600 hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">Delete</button></form></div></td></tr></template>
                        <tr x-show="filteredUsers.length===0"><td colspan="5" class="py-12 text-center text-xs text-neutral-400">Akun tidak ditemukan.</td></tr>
                    </tbody></table></div>
                </article>
            </section>

            <section x-show="tab==='monitor'" x-cloak class="space-y-5">
                <div><p class="eyebrow">Infrastructure</p><h2 class="mt-1 text-2xl font-extrabold tracking-tight">Router Monitoring</h2><p class="mt-1 text-xs text-neutral-500">Informasi perangkat dan resource yang tersedia melalui RouterOS API.</p></div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                    <article class="panel p-5"><p class="eyebrow">CPU Load</p><div class="mt-3 text-3xl font-extrabold" x-text="cpu+'%'"></div><div class="metric-track mt-4"><div class="metric-fill" :style="'width:'+cpu+'%'"></div></div><p class="mt-2 text-[10px] text-neutral-400">Current processor utilization</p></article>
                    <article class="panel p-5"><p class="eyebrow">Memory Usage</p><div class="mt-3 text-3xl font-extrabold" x-text="memoryPercent+'%'"></div><div class="metric-track mt-4"><div class="metric-fill" :style="'width:'+memoryPercent+'%'"></div></div><p class="mt-2 text-[10px] text-neutral-400" x-text="formatBytes(memoryUsed)+' used'"></p></article>
                    <article class="panel p-5"><p class="eyebrow">System Uptime</p><div class="mt-3 text-xl font-extrabold" x-text="resource.uptime||'-'"></div><p class="mt-2 text-[10px] text-neutral-400">Time since last router boot</p></article>
                </div>
                <article class="panel p-5"><p class="eyebrow">Hardware & software</p><h3 class="mt-1 text-sm font-extrabold">Router details</h3><div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2"><template x-for="pair in routerDetails" :key="pair.label"><div class="rounded-xl bg-[#f7f7f7] p-4"><p class="text-[9px] font-bold uppercase tracking-wider text-neutral-400" x-text="pair.label"></p><p class="mt-2 break-words text-xs font-bold text-neutral-800" x-text="pair.value"></p></div></template></div></article>
            </section>

            <section x-show="tab==='settings'" x-cloak class="space-y-5">
                <div><p class="eyebrow">System configuration</p><h2 class="mt-1 text-2xl font-extrabold tracking-tight">Settings</h2><p class="mt-1 text-xs text-neutral-500">Ringkasan konfigurasi koneksi. Kredensial tetap dikelola melalui environment server.</p></div>
                <article class="panel max-w-3xl p-5"><div class="flex items-center justify-between border-b border-neutral-100 pb-4"><div><h3 class="text-sm font-extrabold">MikroTik API connection</h3><p class="mt-1 text-[10px] text-neutral-400">Read-only connection overview</p></div><span class="rounded-full px-3 py-1 text-[9px] font-bold" :class="connected?'bg-emerald-50 text-emerald-700':'bg-rose-50 text-rose-700'" x-text="connected?'Connected':'Disconnected'"></span></div><dl class="mt-4 space-y-4"><div class="flex justify-between gap-4"><dt class="text-[11px] text-neutral-500">Router board</dt><dd class="text-right text-[11px] font-bold" x-text="resource['board-name']||'Not available'"></dd></div><div class="flex justify-between gap-4"><dt class="text-[11px] text-neutral-500">RouterOS version</dt><dd class="text-right text-[11px] font-bold" x-text="resource.version||'Not available'"></dd></div><div class="flex justify-between gap-4"><dt class="text-[11px] text-neutral-500">API port</dt><dd class="text-right text-[11px] font-bold">Configured in server environment</dd></div></dl><div class="mt-5 rounded-xl bg-neutral-50 p-4 text-[10px] leading-5 text-neutral-500">Untuk keamanan, host, port, username, dan password API tidak ditampilkan atau diubah dari browser. Kelola melalui file environment server dan jangan pernah membagikan kredensial.</div></article>
            </section>

            <footer class="flex flex-col justify-between gap-2 border-t border-neutral-200 pt-5 text-[9px] text-neutral-400 sm:flex-row"><span>© {{ date('Y') }} Smart Hotspot Management System</span><span>RouterOS API · Live data polling</span></footer>
        </main>
    </div>

    <div x-show="openAddModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4 backdrop-blur-sm">
        <div @click.away="openAddModal=false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl"><div class="mb-5 flex items-start justify-between"><div><p class="eyebrow">User management</p><h3 class="mt-1 text-lg font-extrabold">Create hotspot user</h3></div><button @click="openAddModal=false" class="text-xl text-neutral-400">×</button></div>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">@csrf
                <div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Username</label><input name="username" required placeholder="contoh: siswa01" class="field"></div>
                <div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Password</label><input name="password" required placeholder="Password login" class="field"></div>
                <div class="grid grid-cols-2 gap-3"><div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Profile</label><select name="profile" class="field">@forelse($profiles as $prof)<option value="{{ $prof['name'] }}">{{ $prof['name'] }}</option>@empty<option value="default">default</option>@endforelse</select></div><div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Uptime limit</label><select name="limit_uptime" class="field"><option value="">Unlimited</option><option value="00:30:00">30 Minutes</option><option value="01:00:00">1 Hour</option><option value="03:00:00">3 Hours</option><option value="1d 00:00:00">1 Day</option></select></div></div>
                <div class="flex justify-end gap-2 pt-3"><button type="button" @click="openAddModal=false" class="rounded-xl px-4 py-2.5 text-xs font-bold text-neutral-500">Cancel</button><button class="btn-dark">Save user</button></div>
            </form>
        </div>
    </div>

    <div x-show="openEditModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4 backdrop-blur-sm">
        <div @click.away="openEditModal=false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl"><div class="mb-5 flex items-start justify-between"><div><p class="eyebrow">User management</p><h3 class="mt-1 text-lg font-extrabold">Edit account</h3><p class="mt-1 text-[10px] text-neutral-400" x-text="selectedUser.name"></p></div><button @click="openEditModal=false" class="text-xl text-neutral-400">×</button></div>
            <form :action="'/admin/users/'+encodeURIComponent(selectedUser['.id'])" method="POST" class="space-y-4">@csrf @method('PUT')
                <div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">New password (optional)</label><input type="password" name="password" placeholder="Leave blank to keep current password" class="field"></div>
                <div class="grid grid-cols-2 gap-3"><div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Profile</label><select name="profile" x-model="selectedUser.profile" class="field">@forelse($profiles as $prof)<option value="{{ $prof['name'] }}">{{ $prof['name'] }}</option>@empty<option value="default">default</option>@endforelse</select></div><div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Uptime limit</label><select name="limit_uptime" class="field"><option value="">Unlimited</option><option value="00:30:00">30 Minutes</option><option value="01:00:00">1 Hour</option><option value="03:00:00">3 Hours</option><option value="1d 00:00:00">1 Day</option></select></div></div>
                <div class="flex justify-end gap-2 pt-3"><button type="button" @click="openEditModal=false" class="rounded-xl px-4 py-2.5 text-xs font-bold text-neutral-500">Cancel</button><button class="btn-dark">Save changes</button></div>
            </form>
        </div>
    </div>

    <script>
        function hotspotDashboard(initial) {
            return {
                tab:'overview', mobileMenu:false, searchActive:'', searchUsers:'', openAddModal:false, openEditModal:false, selectedUser:{},
                connected:initial.connected, resource:initial.resource||{}, active:initial.active||[], users:initial.users||[], cpuHistory:[],
                get pageTitle(){return ({overview:'Dashboard Overview',users:'Hotspot Users',active:'Active Sessions',monitor:'Router Monitoring',settings:'Settings'})[this.tab]||'Dashboard';},
                get pageLabel(){return ({overview:'Overview',users:'Users',active:'Sessions',monitor:'Monitoring',settings:'Settings'})[this.tab]||'Overview';},
                get cpu(){return Math.max(0,Math.min(100,parseInt(this.resource['cpu-load']||0)||0));},
                get memoryUsed(){return Math.max(0,(parseInt(this.resource['total-memory']||0)||0)-(parseInt(this.resource['free-memory']||0)||0));},
                get memoryPercent(){const total=parseInt(this.resource['total-memory']||0)||0;return total?Math.round(this.memoryUsed/total*100):0;},
                get filteredActive(){const q=this.searchActive.trim().toLowerCase();return q?this.active.filter(x=>(x.user||'').toLowerCase().includes(q)||(x.address||'').toLowerCase().includes(q)||(x['mac-address']||'').toLowerCase().includes(q)):this.active;},
                get filteredUsers(){const q=this.searchUsers.trim().toLowerCase();return q?this.users.filter(x=>(x.name||'').toLowerCase().includes(q)||(x.profile||'').toLowerCase().includes(q)):this.users;},
                get routerDetails(){return [{label:'Board name',value:this.resource['board-name']||'-'},{label:'Architecture',value:this.resource['architecture-name']||'-'},{label:'RouterOS version',value:this.resource.version||'-'},{label:'Platform',value:this.resource.platform||'-'},{label:'CPU',value:this.resource['cpu']||'-'},{label:'Uptime',value:this.resource.uptime||'-'}];},
                get sparkPoints(){const values=this.cpuHistory.length?this.cpuHistory:[0];return values.map((v,i)=>{const x= i*600/Math.max(values.length-1,1);const y=90-(Math.max(0,Math.min(100,v))*.8);return x+','+y;}).join(' ');},
                get sparkArea(){return 'M 0 100 L '+this.sparkPoints+' L 600 100 Z';},
                init(){this.pushCpu();setInterval(()=>this.refreshData(),5000);},
                setTab(name){this.tab=name;this.mobileMenu=false;},
                pushCpu(){this.cpuHistory.push(this.cpu);if(this.cpuHistory.length>12)this.cpuHistory.shift();},
                async refreshData(){try{const response=await fetch('{{ route('admin.live') }}',{headers:{'Accept':'application/json'}});if(!response.ok)throw new Error('Live data unavailable');const data=await response.json();this.connected=!!data.connected;this.resource=data.resource||{};this.active=data.active||[];this.users=data.users||[];this.pushCpu();}catch(error){this.connected=false;}},
                editUser(user){this.selectedUser={...user};this.openEditModal=true;},
                formatBytes(bytes){bytes=parseInt(bytes||0)||0;if(bytes<=0)return '0 B';const units=['B','KB','MB','GB','TB'];const index=Math.min(Math.floor(Math.log(bytes)/Math.log(1024)),units.length-1);return (bytes/Math.pow(1024,index)).toFixed(1)+' '+units[index];},
                exportCsv(type){const rows=type==='active'?this.filteredActive.map(x=>[x.user,x.address,x['mac-address'],x.uptime,x['session-time-left'],x['bytes-in'],x['bytes-out']]):this.filteredUsers.map(x=>[x.name,x.profile,x['limit-uptime'],x.uptime]);const headers=type==='active'?['Username','IP Address','MAC Address','Uptime','Session Remaining','Bytes In','Bytes Out']:['Username','Profile','Uptime Limit','Usage'];const csv=[headers,...rows].map(row=>row.map(value=>'"'+String(value??'').replace(/"/g,'""')+'"').join(',')).join('\n');const blob=new Blob([csv],{type:'text/csv;charset=utf-8;'});const url=URL.createObjectURL(blob);const link=document.createElement('a');link.href=url;link.download='smart-hotspot-'+type+'.csv';link.click();URL.revokeObjectURL(url);}
            }
        }
    </script>
</body>
</html>