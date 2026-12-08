<?php

namespace App\Services;

use RouterOS\Client;
use RouterOS\Query;
use Exception;

class MikrotikService
{
    protected ?Client $client = null;

    public function __construct()
    {
        try {
            $this->client = new Client([
                'host' => env('MIKROTIK_HOST', '192.168.88.1'),
                'user' => env('MIKROTIK_USER', 'admin'),
                'pass' => env('MIKROTIK_PASS', ''),
                'port' => (int) env('MIKROTIK_PORT', 8728),
                'timeout' => 5,
            ]);
        } catch (Exception $e) {
            $this->client = null;
        }
    }

    public function isConnected(): bool
    {
        return $this->client !== null;
    }

    public function getSystemResource(): array
    {
        if (!$this->isConnected()) return [];
        $response = $this->client->query('/system/resource/print')->read();
        return $response[0] ?? [];
    }

    public function getActiveUsers(): array
    {
        if (!$this->isConnected()) return [];
        return $this->client->query('/ip/hotspot/active/print')->read();
    }

    public function getAllUsers(): array
    {
        if (!$this->isConnected()) return [];
        return $this->client->query('/ip/hotspot/user/print')->read();
    }

    public function getUserProfiles(): array
    {
        if (!$this->isConnected()) return [];
        return $this->client->query('/ip/hotspot/user/profile/print')->read();
    }

    public function createUser(string $username, string $password, string $profile = 'default', ?string $limitUptime = null): array
    {
        $query = (new Query('/ip/hotspot/user/add'))
            ->equal('name', $username)
            ->equal('password', $password)
            ->equal('profile', $profile);

        if (!empty($limitUptime)) {
            $query->equal('limit-uptime', $limitUptime);
        }

        return $this->client->query($query)->read();
    }

    public function updateUser(string $id, array $data): array
    {
        $query = (new Query('/ip/hotspot/user/set'))->equal('.id', $id);
        foreach ($data as $key => $value) {
            if ($value !== null && $value !== '') {
                $query->equal($key, $value);
            }
        }
        return $this->client->query($query)->read();
    }

    public function deleteUser(string $id): array
    {
        $query = (new Query('/ip/hotspot/user/remove'))->equal('.id', $id);
        return $this->client->query($query)->read();
    }

    public function disconnectActiveUser(string $activeId): array
    {
        $query = (new Query('/ip/hotspot/active/remove'))->equal('.id', $activeId);
        return $this->client->query($query)->read();
    }
}
