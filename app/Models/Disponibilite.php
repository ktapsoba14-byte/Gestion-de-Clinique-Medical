<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disponibilite extends Model
{
    protected $fillable = [
        'medecin_id',
        'jour',
        'heureDebut',
        'heureFin',
        'estLibre'
    ];

    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }
    public function rendezVous()
    {
        return $this->hasOne(RendezVous::class, 'disponibilite_id');
    }
}
