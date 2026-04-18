<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    protected $table = 'rendez_vouses';

    protected $fillable = [
        'patient_id', 
        'medecin_id', 
        'disponibilite_id', 
        'dateHeure', 
        'statut', 
        'motif'
    ];

    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    public function medecin() {
        return $this->belongsTo(Medecin::class);
    }

    public function disponibilite() {
        return $this->belongsTo(Disponibilite::class);
    }
    
}
