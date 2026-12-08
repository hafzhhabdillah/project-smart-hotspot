<?php

namespace App\Http\Controllers;

use App\Services\MikrotikService;
use Illuminate\Http\Request;
use Exception;

class HotspotController extends Controller
{
    public function __construct(protected MikrotikService $mikrotik) {}

    public function index()
    {
        return view('admin.dashboard', [
            'connected' => $this->mikrotik->isConnected(),
            'resource'  => $this->mikrotik->getSystemResource(),
            'active'    => $this->mikrotik->getActiveUsers(),
            'users'     => $this->mikrotik->getAllUsers(),
            'profiles'  => $this->mikrotik->getUserProfiles(),
        ]);
    }

    public function liveData()
    {
        return response()->json([
            'connected' => $this->mikrotik->isConnected(),
            'resource'  => $this->mikrotik->getSystemResource(),
            'active'    => $this->mikrotik->getActiveUsers(),
            'users'     => $this->mikrotik->getAllUsers(),
        ]);
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'username'     => 'required|string|max:50|alpha_dash',
            'password'     => 'required|string|min:3',
            'profile'      => 'required|string',
            'limit_uptime' => 'nullable|string',
        ]);

        if (!$this->mikrotik->isConnected()) {
            return back()->with('error', 'Gagal menyimpan: Koneksi ke API MikroTik sedang terputus.');
        }

        try {
            $response = $this->mikrotik->createUser(
                $request->username,
                $request->password,
                $request->profile,
                $request->limit_uptime
            );

            // Cek jika MikroTik mengembalikan pesan trap/error (misal username kembar)
            if (isset($response['after']['message'])) {
                return back()->with('error', 'MikroTik Error: ' . $response['after']['message']);
            }

            return back()->with('success', "Akun '{$request->username}' berhasil ditambahkan ke MikroTik!");
        } catch (Exception $e) {
            return back()->with('error', 'Terjadi kesalahan API: ' . $e->getMessage());
        }
    }

    public function updateUser(Request $request, string $id)
    {
        if (!$this->mikrotik->isConnected()) {
            return back()->with('error', 'Gagal memperbarui: Koneksi ke API MikroTik sedang terputus.');
        }

        try {
            $data = [
                'profile'      => $request->profile,
                'limit-uptime' => $request->limit_uptime ?: '0',
            ];
            if ($request->filled('password')) {
                $data['password'] = $request->password;
            }

            $this->mikrotik->updateUser($id, $data);
            return back()->with('success', 'Data akun dan durasi berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal update akun: ' . $e->getMessage());
        }
    }

    public function destroyUser(string $id)
    {
        if (!$this->mikrotik->isConnected()) {
            return back()->with('error', 'Gagal menghapus: Koneksi ke API MikroTik sedang terputus.');
        }

        try {
            $this->mikrotik->deleteUser($id);
            return back()->with('success', 'Akun hotspot berhasil dihapus dari MikroTik.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus akun: ' . $e->getMessage());
        }
    }

    public function kickUser(string $id)
    {
        if (!$this->mikrotik->isConnected()) {
            return back()->with('error', 'Gagal memutus sesi: Koneksi ke API MikroTik sedang terputus.');
        }

        try {
            $this->mikrotik->disconnectActiveUser($id);
            return back()->with('success', 'Sesi pengguna berhasil diputus.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memutus sesi: ' . $e->getMessage());
        }
    }
}
