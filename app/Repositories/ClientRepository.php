<?php

namespace App\Repositories;

use App\Models\Client;

class ClientRepository implements ClientRepositoryInterface
{

    public function getAllClients(): array
    {
        // TODO: Implement getAllClients() method.
    }

    public function getClientById($id): Client
    {
        // TODO: Implement getClientById() method.
    }

    public function createClient(array $data): Client
    {
        // TODO: Implement createClient() method.
    }

    public function addConducteur(int $clientId, array $data): void
    {
        // TODO: Implement addConducteur() method.
    }

    public function addFacturation(int $clientId, array $data): void
    {
        // TODO: Implement addFacturation() method.
    }

    public function createUserForClient(int $clientId, array $data): void
    {
        // TODO: Implement createUserForClient() method.
    }

    public function updateClient($id, array $data): Client
    {
        // TODO: Implement updateClient() method.
    }

    public function deleteClient($id): void
    {
        // TODO: Implement deleteClient() method.
    }
}
