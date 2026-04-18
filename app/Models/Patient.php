<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $table = 'patients';

    protected $fillable = [
        'user_id',
        'phone',
        'date_naissance',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }

    public function prendreRDV(array $donnees)
    {
        return $this->rendezVous()->create([
            'patient_id'       => $this->id,
            'medecin_id'       => $donnees['medecin_id'],
            'disponibilite_id' => $donnees['disponibilite_id'],
            'dateHeure'        => $donnees['dateHeure'],
            'motif'            => $donnees['motif'] ?? 'Consultation générale',
            'statut'           => 'en_attente',
        ]);
    }

    public function annulerRDV($rdvId)
    {
        $rdv = $this->rendezVous()->findOrFail($rdvId);
        $rdv->update(['statut' => 'annulé']);
        if ($rdv->disponibilite) {
            $rdv->disponibilite->update(['estLibre' => true]);
        }
        return true;
    }
}
