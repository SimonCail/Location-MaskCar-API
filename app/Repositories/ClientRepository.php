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
        try {
            $client = $this->getClientById($clientId);

            if (!$client) {
                throw new \Exception('Client non trouvé', 404);
            }

            $client->permis()->create([
                'num_permis_client' => $data['num_permis_client'],
                'date_permis_client' => $data['date_permis_client'],
                'pays_permis_client' => $data['pays_permis_client'],
                'date_naissance_client' => $data['date_naissance_client'],
                'client_id' => $client->id,
            ]);

        } catch (\Exception $e) {
            throw new \Exception('Erreur lors de la création du conducteur: ' . $e->getMessage(), 500);
        }
    }

    public function addFacturation(int $clientId, array $data): void
    {
        try {
            $client = $this->getClientById($clientId);

            if (!$client) {
                throw new \Exception('Client non trouvé', 404);
            }

            $client->factures()->create([
                'nom_rue_facture' => $data['nom_rue_client'],
                'code_postal_facture' => $data['code_postal_client'],
                'ville_facture' => $data['ville_client'],
                'pays_facture' => $data['pays_client'],
                'num_rue_facture' => $data['num_rue_client'],
                'client_id' => $client->id,
            ]);

        } catch (\Exception $e) {
            throw new \Exception('Erreur lors de la création de la facturation: ' . $e->getMessage(), 500);
        }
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

}
