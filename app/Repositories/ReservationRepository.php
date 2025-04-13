<?php

namespace App\Repositories;

use App\Models\Location;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

class ReservationRepository implements ReservationRepositoryInterface
{
    public function getAllLocations(): Collection
    {
        return Location::with(['client', 'voiture', 'garantie', 'avenant', 'retour', 'retrait'])->get();
    }

    public function createLocation(array $data): Location
    {
        return Location::create([
            'liste_location' => $data['liste_location'],
            'debut_location' => $data['debut_location'],
            'fin_location' => $data['fin_location'],
            'etat_location' => $data['etat_location'],
            'prix_location' => $data['prix_location'],
            'client_id' => $data['client_id'],
            'voiture_id' => $data['voiture_id'],
            'garantie_id' => $data['garantie_id'],
            'avenant_id' => $data['avenant_id'],
            'retour_id' => $data['retour_id'],
            'retrait_id' => $data['retrait_id'],
        ]);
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
