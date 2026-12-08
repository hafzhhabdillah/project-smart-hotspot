<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Hotspot Management System — Admin RPL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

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

<body class="bg-slate-950 text-slate-100 min-h-screen antialiased selection:bg-cyan-500 selection:text-white"
    x-data="hotspotDashboard({
        connected: {{ $connected ? 'true' : 'false' }},
        resource: {{ Js::from($resource) }},
        active: {{ Js::from($active) }},
        users: {{ Js::from($users) }}
    })">

    <!-- Top Navbar -->
    <nav class="sticky top-0 z-30 border-b border-slate-800/80 bg-slate-900/80 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center font-bold text-white shadow-lg shadow-cyan-500/25">
                    SH
                </div>
                <div>
                    <h1 class="font-bold text-base tracking-tight text-white">Smart Hotspot</h1>
                    <p class="text-xs text-slate-400">Kolaborasi TKJ & RPL — MikroTik API</p>
                </div>
            </div>

            <!-- Status Koneksi MikroTik & Tombol Keluar -->
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium border shadow-inner"
                    :class="connected ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' :
                        'bg-rose-500/10 text-rose-400 border-rose-500/30'">
                    <span class="w-2 h-2 rounded-full animate-pulse"
                        :class="connected ? 'bg-emerald-400' : 'bg-rose-400'"></span>
                    <span
                        x-text="connected ? 'MikroTik Terhubung (' + (resource['board-name'] || 'RouterOS') + ')' : 'API Terputus / Cek IP'"></span>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="px-3.5 py-1.5 rounded-xl bg-slate-800/80 hover:bg-rose-500/20 text-slate-300 hover:text-rose-400 border border-slate-700/80 hover:border-rose-500/30 text-xs font-medium transition flex items-center gap-1.5 cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Konten Utama (Sudah Diperbaiki Strukturnya) -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <!-- Notifikasi Flash -->
        @if (session('success'))
            <div
                class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm flex items-center justify-between shadow-lg shadow-emerald-500/5">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm flex items-center justify-between shadow-lg shadow-rose-500/5">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-300 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Kartu Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div
                class="p-5 rounded-2xl bg-slate-900/60 backdrop-blur-md border border-slate-800 hover:border-cyan-500/30 transition shadow-xl">
                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Pengguna Aktif</p>
                <div class="mt-2 flex items-baseline justify-between">
                    <h2 class="text-3xl font-extrabold text-white" x-text="active.length">0</h2>
                    <span
                        class="text-xs text-cyan-400 bg-cyan-500/10 px-2 py-0.5 rounded-md border border-cyan-500/20">Live
                        Data</span>
                </div>
            </div>
            <div
                class="p-5 rounded-2xl bg-slate-900/60 backdrop-blur-md border border-slate-800 hover:border-blue-500/30 transition shadow-xl">
                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Total Akun Terdaftar</p>
                <div class="mt-2 flex items-baseline justify-between">
                    <h2 class="text-3xl font-extrabold text-white" x-text="users.length">0</h2>
                    <span class="text-xs text-slate-400">Hotspot Users</span>
                </div>
            </div>
            <div
                class="p-5 rounded-2xl bg-slate-900/60 backdrop-blur-md border border-slate-800 hover:border-indigo-500/30 transition shadow-xl">
                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Beban CPU Router</p>
                <div class="mt-2 flex items-baseline justify-between">
                    <h2 class="text-3xl font-extrabold text-white" x-text="(resource['cpu-load'] || 0) + '%'">0%</h2>
                    <span class="text-xs text-indigo-400 font-mono"
                        x-text="resource['architecture-name'] || 'RB941'"></span>
                </div>
            </div>
            <div
                class="p-5 rounded-2xl bg-slate-900/60 backdrop-blur-md border border-slate-800 hover:border-purple-500/30 transition shadow-xl">
                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Router Uptime</p>
                <div class="mt-2 flex items-baseline justify-between">
                    <h2 class="text-lg font-bold text-white truncate" x-text="resource['uptime'] || '-'">-</h2>
                </div>
            </div>
        </div>

        <!-- Tab Navigasi & Search -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-4">
            <div class="flex gap-2 bg-slate-900/80 p-1.5 rounded-2xl border border-slate-800 w-fit shadow-inner">
                <button @click="tab = 'active'"
                    :class="tab === 'active' ?
                        'bg-gradient-to-r from-cyan-600 to-blue-600 text-white shadow-lg shadow-cyan-600/20' :
                        'text-slate-400 hover:text-white'"
                    class="px-5 py-2 rounded-xl text-sm font-semibold transition cursor-pointer">
                    Sesi Aktif (<span x-text="active.length"></span>)
                </button>
                <button @click="tab = 'users'"
                    :class="tab === 'users' ?
                        'bg-gradient-to-r from-cyan-600 to-blue-600 text-white shadow-lg shadow-cyan-600/20' :
                        'text-slate-400 hover:text-white'"
                    class="px-5 py-2 rounded-xl text-sm font-semibold transition cursor-pointer">
                    Kelola Akun & Durasi (<span x-text="users.length"></span>)
                </button>
            </div>

            <div class="flex items-center gap-3">
                <input type="text" x-model="search" placeholder="Cari username / IP..."
                    class="bg-slate-900/80 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-cyan-500 w-64 shadow-inner transition">
                <button @click="openAddModal = true"
                    class="bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white text-sm font-semibold px-4.5 py-2.5 rounded-xl shadow-lg shadow-cyan-500/25 transition cursor-pointer flex items-center gap-1.5">
                    <span>+ Buat Akun</span>
                </button>
            </div>
        </div>

        <!-- TAB 1: SESI AKTIF -->
        <div x-show="tab === 'active'"
            class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-800 text-xs uppercase tracking-wider text-slate-400 bg-slate-900/40">
                            <th class="py-4 px-6">Username</th>
                            <th class="py-4 px-6">IP & MAC Address</th>
                            <th class="py-4 px-6">Uptime & Sisa Waktu</th>
                            <th class="py-4 px-6">Traffic (Upload / Download)</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-sm">
                        <template x-for="item in filteredActive" :key="item['.id']">
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="py-4 px-6 font-semibold text-white flex items-center gap-2.5">
                                    <span
                                        class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-sm shadow-emerald-400/50"></span>
                                    <span x-text="item.user"></span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="text-slate-200 font-mono text-xs font-medium" x-text="item.address">
                                    </div>
                                    <div class="text-slate-500 font-mono text-[11px]" x-text="item['mac-address']">
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="text-cyan-400 font-medium" x-text="item.uptime"></div>
                                    <div class="text-xs text-slate-400"
                                        x-text="'Sisa: ' + (item['session-time-left'] || 'Unlimited')"></div>
                                </td>
                                <td class="py-4 px-6 text-xs font-mono">
                                    <span class="text-emerald-400 font-medium"
                                        x-text="'↑ ' + formatBytes(item['bytes-in'])"></span>
                                    <span class="text-slate-600 mx-1">/</span>
                                    <span class="text-blue-400 font-medium"
                                        x-text="'↓ ' + formatBytes(item['bytes-out'])"></span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <form :action="'/admin/active/' + encodeURIComponent(item['.id'])" method="POST"
                                        onsubmit="return confirm('Putus sesi pengguna ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-xl bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white border border-rose-500/30 text-xs font-medium transition cursor-pointer">
                                            Putus Sesi
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredActive.length === 0">
                            <td colspan="5" class="py-12 text-center text-slate-500 text-sm">Tidak ada pengguna
                                yang sedang aktif saat ini.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: KELOLA AKUN -->
        <div x-show="tab === 'users'"
            class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-3xl overflow-hidden shadow-2xl"
            x-cloak>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-800 text-xs uppercase tracking-wider text-slate-400 bg-slate-900/40">
                            <th class="py-4 px-6">Username</th>
                            <th class="py-4 px-6">Profile</th>
                            <th class="py-4 px-6">Batas Durasi (Limit Uptime)</th>
                            <th class="py-4 px-6">Total Pemakaian</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-sm">
                        <template x-for="u in filteredUsers" :key="u['.id']">
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="py-4 px-6 font-semibold text-white" x-text="u.name"></td>
                                <td class="py-4 px-6">
                                    <span
                                        class="px-3 py-1 rounded-lg text-xs bg-slate-800/80 text-cyan-300 border border-slate-700 font-medium"
                                        x-text="u.profile || 'default'"></span>
                                </td>
                                <td class="py-4 px-6 font-mono text-xs text-amber-400 font-medium"
                                    x-text="u['limit-uptime'] || 'Unlimited'"></td>
                                <td class="py-4 px-6 font-mono text-xs text-slate-400" x-text="u.uptime || '0s'"></td>
                                <td class="py-4 px-6 text-right flex justify-end gap-2">
                                    <button @click="editUser(u)"
                                        class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-medium transition cursor-pointer">Ubah</button>
                                    <form :action="'/admin/users/' + encodeURIComponent(u['.id'])" method="POST"
                                        onsubmit="return confirm('Hapus akun ini dari MikroTik?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-xl bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white text-xs font-medium transition cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- MODAL TAMBAH AKUN -->
    <div x-show="openAddModal" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-md p-4 transition">
        <div @click.away="openAddModal = false"
            class="bg-slate-900 border border-slate-800 rounded-3xl max-w-md w-full p-7 space-y-5 shadow-2xl">
            <h3 class="text-lg font-bold text-white tracking-tight">Tambah Akun Hotspot Baru</h3>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Username</label>
                    <input type="text" name="username" required placeholder="contoh: siswa01"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:border-cyan-500 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Password</label>
                    <input type="text" name="password" required placeholder="Password login"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:border-cyan-500 focus:outline-none transition">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1.5">Profile</label>
                        <select name="profile"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-3 text-sm text-white focus:outline-none focus:border-cyan-500">
                            @forelse($profiles as $prof)
                                <option value="{{ $prof['name'] }}">{{ $prof['name'] }}</option>
                            @empty
                                <option value="default">default</option>
                            @endforelse
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1.5">Batas Durasi</label>
                        <select name="limit_uptime"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-3 text-sm text-white focus:outline-none focus:border-cyan-500">
                            <option value="">Unlimited</option>
                            <option value="00:30:00">30 Menit</option>
                            <option value="01:00:00">1 Jam</option>
                            <option value="03:00:00">3 Jam</option>
                            <option value="1d 00:00:00">1 Hari</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-2.5 pt-3">
                    <button type="button" @click="openAddModal = false"
                        class="px-4 py-2.5 text-sm text-slate-400 hover:text-white transition cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white text-sm font-semibold shadow-lg shadow-cyan-500/20 transition cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT AKUN -->
    <div x-show="openEditModal" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-md p-4 transition">
        <div @click.away="openEditModal = false"
            class="bg-slate-900 border border-slate-800 rounded-3xl max-w-md w-full p-7 space-y-5 shadow-2xl">
            <h3 class="text-lg font-bold text-white tracking-tight">Ubah Akun: <span class="text-cyan-400"
                    x-text="selectedUser.name"></span></h3>
            <form :action="'/admin/users/' + encodeURIComponent(selectedUser['.id'])" method="POST"
                class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Password Baru (Opsional)</label>
                    <input type="text" name="password" placeholder="Biarkan kosong jika tidak diubah"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:border-cyan-500 focus:outline-none transition">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1.5">Profile</label>
                        <select name="profile" x-model="selectedUser.profile"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-3 text-sm text-white focus:outline-none focus:border-cyan-500">
                            @forelse($profiles as $prof)
                                <option value="{{ $prof['name'] }}">{{ $prof['name'] }}</option>
                            @empty
                                <option value="default">default</option>
                            @endforelse
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1.5">Batas Durasi</label>
                        <select name="limit_uptime"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-3 text-sm text-white focus:outline-none focus:border-cyan-500">
                            <option value="">Unlimited</option>
                            <option value="00:30:00">30 Menit</option>
                            <option value="01:00:00">1 Jam</option>
                            <option value="03:00:00">3 Jam</option>
                            <option value="1d 00:00:00">1 Hari</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-2.5 pt-3">
                    <button type="button" @click="openEditModal = false"
                        class="px-4 py-2.5 text-sm text-slate-400 hover:text-white transition cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white text-sm font-semibold shadow-lg shadow-cyan-500/20 transition cursor-pointer">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function hotspotDashboard(initial) {
            return {
                tab: 'active',
                search: '',
                openAddModal: false,
                openEditModal: false,
                selectedUser: {},
                connected: initial.connected,
                resource: initial.resource,
                active: initial.active,
                users: initial.users,

                init() {
                    // Auto-refresh data dari MikroTik setiap 5 detik tanpa reload halaman
                    setInterval(() => {
                        fetch('{{ route('admin.live') }}')
                            .then(res => res.json())
                            .then(data => {
                                this.connected = data.connected;
                                this.resource = data.resource;
                                this.active = data.active;
                                this.users = data.users;
                            });
                    }, 5000);
                },

                get filteredActive() {
                    if (!this.search) return this.active;
                    const q = this.search.toLowerCase();
                    return this.active.filter(i => (i.user || '').toLowerCase().includes(q) || (i.address || '')
                        .toLowerCase().includes(q));
                },

                get filteredUsers() {
                    if (!this.search) return this.users;
                    const q = this.search.toLowerCase();
                    return this.users.filter(u => (u.name || '').toLowerCase().includes(q));
                },

                editUser(user) {
                    this.selectedUser = {
                        ...user
                    };
                    this.openEditModal = true;
                },

                formatBytes(bytes) {
                    bytes = parseInt(bytes || 0);
                    if (bytes === 0) return '0 B';
                    const k = 1024;
                    const sizes = ['B', 'KB', 'MB', 'GB'];
                    const i = Math.floor(Math.log(bytes) / Math.log(k));
                    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
                }
            }
        }
    </script>
</body>

</html>
