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
    public function getAllLocations(): Collection
    {
        return Location::with(['client', 'voiture', 'garantie', 'avenant', 'retour', 'retrait'])->get();
    }

    public function createLocation(array $data): Location
    {
        $id_voiture = $data['voiture_id'];
        $voiture = Voiture::find($id_voiture);
        if (!$voiture) {
            throw new Exception('Voiture non trouvée', 404);
        }

        $location = Location::create($data);

        $retrait = Retrait::create([
            'date_retrait' => $data['debut_location'],
            'kilometrage' => $voiture->kilometrage,
            'niveau_essence' => "Plein",
            'etat_exterieur' => "Bon",
            'etat_interieur' => "Bon",
            'commentaire' => "Aucun",
            'voiture_id' => $id_voiture,
            'location_id' => $location->id,
            'client_id' => $data['client_id'],
        ]);

        $location->retrait()->save($retrait);

        return $location;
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
