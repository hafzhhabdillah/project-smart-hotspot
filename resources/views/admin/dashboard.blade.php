<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Smart Hotspot</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#202020;--muted:#777;--line:#e9e9e7;--canvas:#f6f6f4;--white:#fff;--soft:#f0f0ee}
        *{font-family:'Plus Jakarta Sans',sans-serif}
        body{background:var(--canvas);color:var(--ink)}
        [x-cloak]{display:none!important}
        .sidebar-link{display:flex;align-items:center;gap:12px;padding:11px 13px;border-radius:12px;color:#777;font-size:13px;font-weight:600;transition:.2s}
        .sidebar-link:hover,.sidebar-link.active{background:#202020;color:#fff}
        .panel{background:#fff;border:1px solid var(--line);border-radius:18px}
        .eyebrow{font-size:10px;letter-spacing:.13em;text-transform:uppercase;font-weight:800;color:#888}
        .field{width:100%;background:#fff;border:1px solid #e5e5e3;border-radius:11px;padding:11px 13px;font-size:13px;color:#222;outline:none}
        .field:focus{border-color:#555;box-shadow:0 0 0 3px #2020200d}
        .btn-dark{background:#202020;color:#fff;border-radius:11px;padding:11px 16px;font-size:12px;font-weight:700;transition:.2s}
        .btn-dark:hover{background:#3b3b3b;transform:translateY(-1px)}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:760px}
        th{background:#fafaf9;color:#888;text-align:left;font-size:10px;letter-spacing:.09em;text-transform:uppercase;font-weight:800;padding:15px 18px;border-bottom:1px solid var(--line);white-space:nowrap}
        td{padding:16px 18px;border-bottom:1px solid #f0f0ee;font-size:12px;color:#555;vertical-align:middle}
        tbody tr:last-child td{border-bottom:0}
        tbody tr:hover{background:#fcfcfb}
        @media(max-width:900px){.sidebar{width:76px!important;padding-left:10px!important;padding-right:10px!important}.brand-copy,.nav-copy,.sidebar-caption{display:none}.sidebar-link{justify-content:center}.sidebar-link span:last-child{display:none}.main-area{margin-left:76px!important}}
        @media(max-width:640px){.sidebar{display:none}.main-area{margin-left:0!important}.mobile-brand{display:flex!important}.page-content{padding:20px 14px!important}.topbar{padding:14px!important}.stat-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{transition:none!important;animation:none!important}}
    </style>
</head>
<body x-data="hotspotDashboard({
    connected: {{ $connected ? 'true' : 'false' }},
    resource: {{ Js::from($resource) }},
    active: {{ Js::from($active) }},
    users: {{ Js::from($users) }}
})">
    <aside class="sidebar fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-[#e9e9e7] bg-white px-5 py-6">
        <a href="{{ route('admin.dashboard') }}" class="mb-10 flex items-center gap-3 px-2">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#202020] text-xs font-extrabold tracking-wider text-white">SH</div>
            <div class="brand-copy"><div class="text-sm font-extrabold tracking-tight">Smart Hotspot</div><div class="mt-0.5 text-[10px] font-medium text-neutral-400">NETWORK MANAGEMENT</div></div>
        </a>
        <div class="sidebar-caption mb-3 px-3 text-[9px] font-extrabold uppercase tracking-[.16em] text-neutral-400">Workspace</div>
        <nav class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link active"><span class="text-base">▦</span><span class="nav-copy">Overview</span></a>
            <button @click="tab='active'" class="sidebar-link w-full text-left"><span class="text-base">◉</span><span class="nav-copy">Sesi Aktif</span></button>
            <button @click="tab='users'" class="sidebar-link w-full text-left"><span class="text-base">♙</span><span class="nav-copy">Kelola Pengguna</span></button>
        </nav>
        <div class="mt-auto">
            <div class="mb-4 rounded-2xl bg-[#f6f6f4] p-4">
                <div class="eyebrow mb-2">Router status</div>
                <div class="flex items-center gap-2 text-xs font-bold" :class="connected?'text-emerald-700':'text-rose-600'">
                    <span class="h-2 w-2 rounded-full" :class="connected?'bg-emerald-500':'bg-rose-500'"></span>
                    <span x-text="connected?'Connected':'Disconnected'"></span>
                </div>
                <p class="mt-1 truncate text-[10px] text-neutral-500" x-text="resource['board-name']||'MikroTik RouterOS'"></p>
            </div>
            <form action="{{ route('logout') }}" method="POST">@csrf
                <button class="sidebar-link w-full hover:!bg-rose-50 hover:!text-rose-600" type="submit"><span>↪</span><span class="nav-copy">Keluar</span></button>
            </form>
            <p class="sidebar-caption mt-5 px-3 text-[9px] text-neutral-400">SMART HOTSPOT · ADMIN</p>
        </div>
    </aside>

    <div class="main-area ml-64 min-h-screen">
        <header class="topbar sticky top-0 z-30 flex items-center justify-between border-b border-[#e9e9e7] bg-white/90 px-8 py-4 backdrop-blur-xl">
            <div>
                <div class="mobile-brand hidden items-center gap-2 text-xs font-extrabold"><span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#202020] text-white">SH</span> Smart Hotspot</div>
                <p class="eyebrow hidden sm:block">Management / Overview</p>
                <h1 class="mt-1 text-lg font-extrabold tracking-tight">Dashboard Overview</h1>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden items-center gap-2 rounded-full border border-neutral-200 bg-white px-3 py-2 sm:flex">
                    <span class="h-2 w-2 rounded-full" :class="connected?'bg-emerald-500':'bg-rose-500'"></span>
                    <span class="text-[11px] font-bold" x-text="connected?'Router online':'Router offline'"></span>
                </div>
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#ededeb] text-xs font-extrabold">AD</div>
            </div>
        </header>

        <main class="page-content mx-auto max-w-[1440px] space-y-7 px-8 py-8">
            @if (session('success'))<div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">{{ session('success') }}</div>@endif
            @if (session('error'))<div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">{{ session('error') }}</div>@endif
            @if ($errors->any())<div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-semibold text-amber-800">{{ $errors->first() }}</div>@endif

            <section class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div><p class="eyebrow">Network at a glance</p><h2 class="mt-1 text-2xl font-extrabold tracking-tight">Good day, Administrator.</h2><p class="mt-1 text-xs text-neutral-500">Pantau aktivitas jaringan dan kelola akun hotspot dari satu tempat.</p></div>
                <div class="text-[10px] font-semibold text-neutral-400">AUTO REFRESH · 5 SECONDS</div>
            </section>

            <section class="stat-grid grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="panel p-5"><div class="flex items-center justify-between"><p class="eyebrow">Pengguna Aktif</p><span class="flex h-8 w-8 items-center justify-center rounded-lg bg-neutral-100 text-sm">◉</span></div><div class="mt-4 flex items-end justify-between"><h3 class="text-3xl font-extrabold tracking-tight" x-text="active.length">0</h3><span class="rounded-full bg-neutral-100 px-2.5 py-1 text-[9px] font-bold text-neutral-600">LIVE</span></div><p class="mt-2 text-[10px] text-neutral-400">Perangkat yang sedang terhubung</p></article>
                <article class="panel p-5"><div class="flex items-center justify-between"><p class="eyebrow">Total Akun</p><span class="flex h-8 w-8 items-center justify-center rounded-lg bg-neutral-100 text-sm">♙</span></div><h3 class="mt-4 text-3xl font-extrabold tracking-tight" x-text="users.length">0</h3><p class="mt-2 text-[10px] text-neutral-400">Akun hotspot terdaftar</p></article>
                <article class="panel p-5"><div class="flex items-center justify-between"><p class="eyebrow">Beban CPU</p><span class="flex h-8 w-8 items-center justify-center rounded-lg bg-neutral-100 text-sm">⌁</span></div><h3 class="mt-4 text-3xl font-extrabold tracking-tight" x-text="(resource['cpu-load']||0)+'%'">0%</h3><p class="mt-2 text-[10px] text-neutral-400" x-text="resource['architecture-name']||'Router architecture'"></p></article>
                <article class="panel p-5"><div class="flex items-center justify-between"><p class="eyebrow">Router Uptime</p><span class="flex h-8 w-8 items-center justify-center rounded-lg bg-neutral-100 text-sm">◷</span></div><h3 class="mt-4 truncate text-xl font-extrabold tracking-tight" x-text="resource['uptime']||'-'">-</h3><p class="mt-2 text-[10px] text-neutral-400" x-text="resource['board-name']||'MikroTik device'"></p></article>
            </section>

            <section class="panel overflow-hidden">
                <div class="flex flex-col gap-4 border-b border-[#eee] p-5 lg:flex-row lg:items-center lg:justify-between">
                    <div><p class="eyebrow">Management center</p><h2 class="mt-1 text-base font-extrabold">Network users</h2></div>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <div class="flex rounded-xl bg-[#f4f4f2] p-1">
                            <button @click="tab='active'" :class="tab==='active'?'bg-white text-[#202020] shadow-sm':'text-neutral-500'" class="rounded-lg px-4 py-2 text-[11px] font-bold transition">Sesi Aktif <span x-text="'('+active.length+')'"></span></button>
                            <button @click="tab='users'" :class="tab==='users'?'bg-white text-[#202020] shadow-sm':'text-neutral-500'" class="rounded-lg px-4 py-2 text-[11px] font-bold transition">Semua Akun <span x-text="'('+users.length+')'"></span></button>
                        </div>
                        <input x-model="search" type="search" placeholder="Cari username atau IP..." class="field sm:w-56">
                        <button @click="openAddModal=true" class="btn-dark whitespace-nowrap">+ Buat Akun</button>
                    </div>
                </div>

                <div x-show="tab==='active'">
                    <div class="table-wrap">
                        <table><thead><tr><th>Pengguna</th><th>IP Address / MAC</th><th>Durasi Sesi</th><th>Traffic</th><th class="text-right">Aksi</th></tr></thead>
                            <tbody>
                                <template x-for="item in filteredActive" :key="item['.id']">
                                    <tr>
                                        <td><div class="flex items-center gap-2.5"><span class="h-2 w-2 rounded-full bg-emerald-500"></span><span class="font-bold text-neutral-800" x-text="item.user"></span></div></td>
                                        <td><div class="font-mono text-[11px] font-semibold text-neutral-700" x-text="item.address||'-'"></div><div class="mt-1 font-mono text-[10px] text-neutral-400" x-text="item['mac-address']||'-'"></div></td>
                                        <td><div class="font-semibold text-neutral-800" x-text="item.uptime||'-'"></div><div class="mt-1 text-[10px] text-neutral-400" x-text="'Sisa: '+(item['session-time-left']||'Unlimited')"></div></td>
                                        <td><div class="font-mono text-[10px]"><span class="text-neutral-800" x-text="'↑ '+formatBytes(item['bytes-in'])"></span><span class="mx-1 text-neutral-300">/</span><span class="text-neutral-500" x-text="'↓ '+formatBytes(item['bytes-out'])"></span></div></td>
                                        <td class="text-right"><form :action="'/admin/active/'+encodeURIComponent(item['.id'])" method="POST" onsubmit="return confirm('Putus sesi pengguna ini?')">@csrf @method('DELETE')<button class="rounded-lg border border-rose-200 px-3 py-2 text-[10px] font-bold text-rose-600 transition hover:bg-rose-600 hover:text-white">Putus Sesi</button></form></td>
                                    </tr>
                                </template>
                                <tr x-show="filteredActive.length===0"><td colspan="5" class="py-14 text-center text-neutral-400">Belum ada pengguna yang aktif.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="tab==='users'" x-cloak>
                    <div class="table-wrap">
                        <table><thead><tr><th>Username</th><th>Profile</th><th>Batas Durasi</th><th>Total Pemakaian</th><th class="text-right">Aksi</th></tr></thead>
                            <tbody>
                                <template x-for="u in filteredUsers" :key="u['.id']">
                                    <tr>
                                        <td class="font-bold text-neutral-800" x-text="u.name"></td>
                                        <td><span class="rounded-md bg-neutral-100 px-2.5 py-1 text-[10px] font-bold text-neutral-600" x-text="u.profile||'default'"></span></td>
                                        <td class="font-mono text-[11px]" x-text="u['limit-uptime']||'Unlimited'"></td>
                                        <td class="font-mono text-[11px] text-neutral-500" x-text="u.uptime||'0s'"></td>
                                        <td><div class="flex justify-end gap-2"><button @click="editUser(u)" class="rounded-lg bg-neutral-100 px-3 py-2 text-[10px] font-bold text-neutral-700 hover:bg-neutral-200">Ubah</button><form :action="'/admin/users/'+encodeURIComponent(u['.id'])" method="POST" onsubmit="return confirm('Hapus akun ini dari MikroTik?')">@csrf @method('DELETE')<button class="rounded-lg border border-rose-200 px-3 py-2 text-[10px] font-bold text-rose-600 hover:bg-rose-600 hover:text-white">Hapus</button></form></div></td>
                                    </tr>
                                </template>
                                <tr x-show="filteredUsers.length===0"><td colspan="5" class="py-14 text-center text-neutral-400">Akun tidak ditemukan.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            <footer class="flex flex-col justify-between gap-2 pb-4 text-[10px] text-neutral-400 sm:flex-row"><span>© {{ date('Y') }} Smart Hotspot Management System</span><span>Built for network administrators</span></footer>
        </main>
    </div>

    <!-- Add account modal -->
    <div x-show="openAddModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-sm">
        <div @click.away="openAddModal=false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="mb-5 flex items-start justify-between"><div><p class="eyebrow">User management</p><h3 class="mt-1 text-lg font-extrabold">Buat Akun Hotspot</h3></div><button @click="openAddModal=false" class="text-xl text-neutral-400">×</button></div>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">@csrf
                <div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Username</label><input name="username" required placeholder="contoh: siswa01" class="field"></div>
                <div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Password</label><input name="password" required placeholder="Password login" class="field"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Profile</label><select name="profile" class="field">@forelse($profiles as $prof)<option value="{{ $prof['name'] }}">{{ $prof['name'] }}</option>@empty<option value="default">default</option>@endforelse</select></div>
                    <div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Batas Durasi</label><select name="limit_uptime" class="field"><option value="">Unlimited</option><option value="00:30:00">30 Menit</option><option value="01:00:00">1 Jam</option><option value="03:00:00">3 Jam</option><option value="1d 00:00:00">1 Hari</option></select></div>
                </div>
                <div class="flex justify-end gap-2 pt-3"><button type="button" @click="openAddModal=false" class="rounded-xl px-4 py-2.5 text-xs font-bold text-neutral-500">Batal</button><button class="btn-dark">Simpan Akun</button></div>
            </form>
        </div>
    </div>

    <!-- Edit account modal -->
    <div x-show="openEditModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-sm">
        <div @click.away="openEditModal=false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="mb-5"><p class="eyebrow">User management</p><h3 class="mt-1 text-lg font-extrabold">Ubah Akun <span x-text="selectedUser.name"></span></h3></div>
            <form :action="'/admin/users/'+encodeURIComponent(selectedUser['.id'])" method="POST" class="space-y-4">@csrf @method('PUT')
                <div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Password Baru (Opsional)</label><input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="field"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Profile</label><select name="profile" x-model="selectedUser.profile" class="field">@forelse($profiles as $prof)<option value="{{ $prof['name'] }}">{{ $prof['name'] }}</option>@empty<option value="default">default</option>@endforelse</select></div>
                    <div><label class="mb-1.5 block text-[11px] font-bold text-neutral-600">Batas Durasi</label><select name="limit_uptime" class="field"><option value="">Unlimited</option><option value="00:30:00">30 Menit</option><option value="01:00:00">1 Jam</option><option value="03:00:00">3 Jam</option><option value="1d 00:00:00">1 Hari</option></select></div>
                </div>
                <div class="flex justify-end gap-2 pt-3"><button type="button" @click="openEditModal=false" class="rounded-xl px-4 py-2.5 text-xs font-bold text-neutral-500">Batal</button><button class="btn-dark">Simpan Perubahan</button></div>
            </form>
        </div>
    </div>

    <script>
        function hotspotDashboard(initial) {
            return {
                tab:'active', search:'', openAddModal:false, openEditModal:false, selectedUser:{},
                connected:initial.connected, resource:initial.resource, active:initial.active, users:initial.users,
                init() {
                    setInterval(() => {
                        fetch('{{ route('admin.live') }}')
                            .then(response => { if (!response.ok) throw new Error('Network response was not ok'); return response.json(); })
                            .then(data => { this.connected=data.connected; this.resource=data.resource; this.active=data.active; this.users=data.users; })
                            .catch(() => { this.connected=false; });
                    },5000);
                },
                get filteredActive() {
                    if(!this.search) return this.active;
                    const q=this.search.toLowerCase();
                    return this.active.filter(item=>(item.user||'').toLowerCase().includes(q)||(item.address||'').toLowerCase().includes(q));
                },
                get filteredUsers() {
                    if(!this.search) return this.users;
                    const q=this.search.toLowerCase();
                    return this.users.filter(user=>(user.name||'').toLowerCase().includes(q));
                },
                editUser(user) { this.selectedUser={...user}; this.openEditModal=true; },
                formatBytes(bytes) {
                    bytes=parseInt(bytes||0); if(bytes===0) return '0 B';
                    const units=['B','KB','MB','GB','TB']; const index=Math.min(Math.floor(Math.log(bytes)/Math.log(1024)),units.length-1);
                    return (bytes/Math.pow(1024,index)).toFixed(2)+' '+units[index];
                }
            }
        }
    </script>
</body>
</html>