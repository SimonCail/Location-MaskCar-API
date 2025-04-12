<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'liste_location_location' => $this->liste_location_location,
            'debut_location' => $this->debut_location,
            'fin_location' => $this->fin_location,
            'etat_location' => $this->etat_location,
            'prix_location' => $this->prix_location,
            'client_id' => $this->client_id,
            'voiture_id' => $this->voiture_id,
            'garantie_id' => $this->garantie_id,
            'avenant_id' => $this->avenant_id,
            'retour_id' => $this->retour_id,
            'retrait_id' => $this->retrait_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
