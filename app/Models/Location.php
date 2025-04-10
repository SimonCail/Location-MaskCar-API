<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Location extends Model
{
    use HasFactory;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'locations';

    /**
     * La clé primaire associée à la table.
     *
     * @var string
     */
    protected $primaryKey = 'id_location';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'liste_location_location',
        'date_debut_location',
        'date_fin_location',
        'etat_location',
        'prix_location',
        'id_client',
        'id_voiture',
        'id_garantie',
        'id_avenant',
        'id_retour',
        'id_retrait',
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_debut_location' => 'datetime',
        'date_fin_location' => 'datetime',
    ];

    /**
     * Obtenir le client associé à la location.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'id_client');
    }

    /**
     * Obtenir la voiture associée à la location.
     */
    public function voiture(): BelongsTo
    {
        return $this->belongsTo(Voiture::class, 'id_voiture');
    }

    /**
     * Obtenir la garantie associée à la location.
     */
    public function garantie(): BelongsTo
    {
        return $this->belongsTo(Garantie::class, 'id_garantie');
    }

    /**
     * Obtenir l'avenant associé à la location.
     */
    public function avenant(): BelongsTo
    {
        return $this->belongsTo(Avenant::class, 'id_avenant');
    }

    /**
     * Obtenir le retour associé à la location.
     */
    public function retour(): BelongsTo
    {
        return $this->belongsTo(Retour::class, 'id_retour');
    }

    /**
     * Obtenir le retrait associé à la location.
     */
    public function retrait(): BelongsTo
    {
        return $this->belongsTo(Retrait::class, 'id_retrait');
    }

    /**
     * Obtenir le document associé à la location.
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'id_location');
    }

    /**
     * Obtenir l'option associée à la location.
     */
    public function option(): BelongsTo
    {
        return $this->belongsTo(Option::class, 'id_location');
    }
}
