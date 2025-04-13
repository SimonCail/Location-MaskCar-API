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
        return Client::create([
            'nom_client' => $data['nom_client'],
            'prenom_client' => $data['prenom_client'],
            'num_rue_client' => $data['num_rue_client'],
            'code_postale_client' => $data['code_postal_client'],
            'ville_client' => $data['ville'],
            'pays_client' => $data['pays'],
            'tel_client' => $data['telephone'],
            'email_client' => $data['email'],
        ]);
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
