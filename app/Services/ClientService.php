<?php

namespace App\Services;

use App\Models\Client;
use Illuminate\Pagination\LengthAwarePaginator;

class ClientService
{
    public function getPaginatedClients(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Client::query();

        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        if (!empty($filters['sort'])) {
            $direction = $filters['direction'] ?? 'asc';
            $query->orderBy($filters['sort'], $direction);
        } else {
            $query->latest();
        }

        return $query->paginate($perPage);
    }

    public function createClient(array $data): Client
    {
        return Client::create($data);
    }

    public function updateClient(Client $client, array $data): Client
    {
        $client->update($data);
        return $client->fresh();
    }

    public function deleteClient(Client $client): void
    {
        $client->delete();
    }

    public function getClientWithRelations(int $id): Client
    {
        return Client::with(['licences.product', 'tickets.assignee'])
                     ->findOrFail($id);
    }
}
