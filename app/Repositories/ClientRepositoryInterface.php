<?php

namespace App\Repositories;

use App\Models\Client;
use Illuminate\Support\Collection;

interface ClientRepositoryInterface
{
    /**
     * Retourne tous les clients.
     *
     * @return array<Client>
     */
    public function getAllClients() : Collection;

    /**
     * Retourne un client par son ID.
     *
     * @param int $id
     * @return Client
     */
    public function getClientById($id) : Client;

    /**
     * Crée un client.
     *
     * @param string $email
     * @return Client
     */
    public function createClient(array $data): Client;

    /**
     * Ajoute un conducteur à un client.
     *
     * @param string $email
     * @return Client
     */
    public function addConducteur(int $clientId, array $data): void;

    /**
     * Ajoute une facturation à un client.
     *
     * @param string $email
     * @return Client
     */
    public function addFacturation(int $clientId, array $data): void;

    /**
     * Crée un utilisateur pour un client.
     *
     * @param int $clientId
     * @param array $data
     * @return void
     */
    public function createUserForClient(int $clientId, array $data): void;

    /**
     * Met à jour un client.
     *
     * @param int $id
     * @param array $data
     * @return Client
     */
    public function updateClient($id, array $data) : Client;

    /**
     * Supprime un client.
     *
     * @param int $id
     * @return void
     */
    public function deleteClient($id) : void;


}
