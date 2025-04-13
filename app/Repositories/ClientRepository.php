<?php

namespace App\Repositories;

use App\Models\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ClientRepository implements ClientRepositoryInterface
{

    public function getAllClients(array $params = []): \Illuminate\Support\Collection
    {
        $query = Client::query();

        if (isset($params['sort'])) {
            $query->orderBy($params['sort'], $params['order'] ?? 'asc');
        }

        if (!empty($params['nom'])) {
            $query->where('nom_client', 'like', '%' . $params['nom'] . '%');
        }

        if (!empty($params['prenom'])) {
            $query->where('prenom_client', 'like', '%' . $params['prenom'] . '%');
        }

        if (!empty($params['email'])) {
            $query->where('email_client', 'like', '%' . $params['email'] . '%');
        }

        if (!empty($params['telephone'])) {
            $query->where('tel_client', 'like', '%' . $params['telephone'] . '%');
        }

        if (!empty($params['identification'])) {
            $query->whereHas('locations', function($q) use ($params) {
                $q->where('identifiant', 'like', '%' . $params['identification'] . '%');
            });
        }

        return $query->get();
    }

    public function getClientById($id): Client
    {
        try {
            return Client::findOrFail($id);
        } catch (ModelNotFoundException $e) {
            throw new \Exception('Client not found', 404);
        }
    }

    public function createClient(array $data): Client
    {
        return Client::create($data);
    }

    public function addConducteur(int $clientId, array $data): void
    {
        // TODO: Implement addConducteur() method.
    }

    public function addFacturation(int $clientId, array $data): void
    {
        // TODO: Implement addFacturation() method.
    }

    public function updateClient($id, array $data): Client
    {
        try {
            $client = Client::findOrFail($id);
            $client->update($data);
            return $client;
        } catch (ModelNotFoundException $e) {
            throw new \Exception('Client not found', 404);
        } catch (\Exception $e) {
            throw new \Exception('Error updating client', 500);
        }
    }

    public function deleteClient($id): void
    {
        // TODO: Implement deleteClient() method.
    }
}
