<?php

namespace App\Repositories;

use App\Models\Location;
use App\Models\Retrait;
use App\Models\Voiture;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class ReservationRepository implements ReservationRepositoryInterface
{
    public function getAllLocations(array $params = []): Collection
    {
        $query = Location::query();
        if (!empty($params['client_id'])) {
            $query->where('client_id', $params['client_id']);
        }
        if (!empty($params['voiture_id'])) {
            $query->where('voiture_id', $params['voiture_id']);
        }
        if (!empty($params['date_debut']) && !empty($params['date_fin'])) {
            $query->whereBetween('debut_location', [$params['date_debut'], $params['date_fin']]);
        }
        return $query->get();
    }

    public function createLocation(array $data): Location
    {
        $id_voiture = $data['voiture_id'];
        $voiture = Voiture::find($id_voiture);
        if (!$voiture) {
            throw new Exception('Voiture non trouvée', 404);
        }

        $retrait = Retrait::create([
            'date_retrait' => $data['debut_location'],
            'kilometrage' => $voiture->kilometrage,
            'niveau_essence' => "Plein",
            'etat_exterieur' => "Bon",
            'etat_interieur' => "Bon",
            'commentaire' => "Aucun",
            'voiture_id' => $id_voiture,
            'client_id' => $data['client_id'],
        ]);

        $data['retrait_id'] = $retrait->id;

        return Location::create($data);
    }


    public function getLocationById(int $id): Location
    {
        try {
            return Location::with(['client', 'voiture', 'garantie', 'avenant', 'retour', 'retrait'])->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            throw new Exception('Location non trouvée', 404);
        }
    }

    public function updateLocation(int $id, array $data): Location
    {
        try {
            $location = Location::findOrFail($id);
            $location->update($data);
            return $location;
        } catch (ModelNotFoundException $e) {
            throw new Exception('Location non trouvée', 404);
        } catch (Exception $e) {
            throw new Exception('Erreur lors de la mise à jour de la location', 500);
        }
    }

    public function cancelLocation(int $id): void
    {
        try {
            $location = Location::findOrFail($id);
            $location->update(['etat_location' => 'annulée']);
        } catch (ModelNotFoundException $e) {
            throw new Exception('Location non trouvée', 404);
        }
    }

    public function getLocationsByClient(int $clientId): Collection
    {
        return Location::with(['voiture', 'garantie', 'avenant', 'retour', 'retrait'])->where('client_id', $clientId)->get();
    }

    public function getLocationsByVoiture(int $voitureId): Collection
    {
        return Location::with(['client', 'garantie', 'avenant', 'retour', 'retrait'])->where('voiture_id', $voitureId)->get();
    }

    public function retraitVehicule(int $id): Location
    {
        try {
            $location = Location::findOrFail($id);
            $location->update(['etat_location' => 'en cours']);
            return $location;
        } catch (ModelNotFoundException $e) {
            throw new Exception('Location non trouvée pour le retrait du véhicule', 404);
        }
    }

    public function retourVehicule(int $id): Location
    {
        try {
            $location = Location::findOrFail($id);
            $location->update(['etat_location' => 'terminée']);
            return $location;
        } catch (ModelNotFoundException $e) {
            throw new Exception('Location non trouvée pour le retour du véhicule', 404);
        }
    }

    public function getLocationsByAgence(int $agenceId): Collection
    {
        return Location::with(['client', 'voiture', 'garantie', 'avenant', 'retour', 'retrait'])->where('agence_id', $agenceId)->get();
    }
}
