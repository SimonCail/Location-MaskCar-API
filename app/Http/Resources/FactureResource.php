<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FactureResource extends JsonResource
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
            'nom_rue_facture' => $this->nom_rue_facture,
            'num_rue_facture' => $this->num_rue_facture,
            'code_postal_facture' => $this->code_postal_facture,
            'ville_facture' => $this->ville_facture,
            'pays_facture' => $this->pays_facture,
            'client' => new ClientResource($this->client),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
