<?php

namespace App\Services;

use App\Models\Client;
use Illuminate\Support\Facades\Log;

class ClientService
{
    public function createClient(array $data): Client
    {
        try {
            $client = Client::create($data);
            
            Log::info('Client created', [
                'client_id' => $client->id,
                'name' => $client->name,
                'project_id' => $client->project_id,
            ]);

            return $client;
        } catch (\Exception $e) {
            Log::error('Failed to create client', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            throw $e;
        }
    }

    public function updateClient(Client $client, array $data): Client
    {
        try {
            $original = $client->toArray();
            $client->update($data);

            Log::info('Client updated', [
                'client_id' => $client->id,
                'changes' => array_diff_assoc($data, $original),
            ]);

            return $client;
        } catch (\Exception $e) {
            Log::error('Failed to update client', [
                'client_id' => $client->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function deleteClient(Client $client): bool
    {
        try {
            $clientData = $client->toArray();
            $client->delete();

            Log::info('Client deleted', [
                'client_id' => $clientData['id'],
                'name' => $clientData['name'],
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to delete client', [
                'client_id' => $client->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function getClientsByProject(int $projectId): array
    {
        return Client::where('project_id', $projectId)
            ->orderBy('rating', 'desc')
            ->get()
            ->toArray();
    }

    public function getHighRatedClients(int $minRating = 8): array
    {
        return Client::where('rating', '>=', $minRating)
            ->with('project')
            ->orderBy('rating', 'desc')
            ->get()
            ->toArray();
    }
}