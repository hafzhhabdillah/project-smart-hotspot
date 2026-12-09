<?php

namespace App\Services;

use Exception;
use RouterOS\Client;
use RouterOS\Query;
use Throwable;

class MikrotikService
{
    protected ?Client $client = null;

    protected ?bool $connectionStatus = null;

    public function __construct()
    {
        $host = config('mikrotik.host');
        $username = config('mikrotik.username');
        $password = config('mikrotik.password');

        if (empty($host) || empty($username)) {
            return;
        }

        try {
            $this->client = new Client([
                'host' => $host,
                'user' => $username,
                'pass' => $password ?? '',
                'port' => (int) config('mikrotik.port', 8728),
                'timeout' => 5,
            ]);
        } catch (Throwable $e) {
            $this->client = null;
        }
    }

    /**
     * Check whether the RouterOS API can actually be reached.
     */
    public function isConnected(): bool
    {
        if ($this->connectionStatus !== null) {
            return $this->connectionStatus;
        }

        if ($this->client === null) {
            return $this->connectionStatus = false;
        }

        try {
            $this->client->query('/system/resource/print')->read();

            return $this->connectionStatus = true;
        } catch (Throwable $e) {
            $this->connectionStatus = false;

            return false;
        }
    }

    protected function read(string|Query $query): array
    {
        if ($this->client === null) {
            return [];
        }

        try {
            return $this->client->query($query)->read();
        } catch (Throwable $e) {
            $this->connectionStatus = false;

            return [];
        }
    }

    public function getSystemResource(): array
    {
        $response = $this->read('/system/resource/print');

        return $response[0] ?? [];
    }

    public function getActiveUsers(): array
    {
        return $this->read('/ip/hotspot/active/print');
    }

    public function getAllUsers(): array
    {
        return $this->read('/ip/hotspot/user/print');
    }

    public function getUserProfiles(): array
    {
        return $this->read('/ip/hotspot/user/profile/print');
    }

    public function createUser(
        string $username,
        string $password,
        string $profile = 'default',
        ?string $limitUptime = null
    ): array {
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
