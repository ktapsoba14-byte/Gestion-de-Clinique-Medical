<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\AdminCredentialsMail;

class Secretaire extends Model
{
    protected $table = 'secretaires';

    protected $fillable = [
        'user_id',
        'service_id',
        'posteInterne',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function AjouterUtilisateurSecretaire(array $donnee)
    {
        $motDePasseTemporaire = Str::random(10);
        $admin = $this->user()->create([
            'first_name' => $donnee['prenom'],
            'last_name'  => $donnee['nom'],
            'email'      => $donnee['email'],
            'password'   => Hash::make($motDePasseTemporaire),
            'role'       => 'secretaire',
        ]);
        $admin->password_clair = $motDePasseTemporaire;
        return $admin;
    }

    public function validerRDV(RendezVous $rdv)
    {
        $rdv->update(['statut' => 'valide']);
    }

    public function refuserRDV(RendezVous $rdv)
    {
        $rdv->update(['statut' => 'refuse']);
        if ($rdv->disponibilite()) {
            $rdv->disponibilite()->update(['estLibre' => 'true']);
        }
    }

    public function reprogrammerRDV(RendezVous $rdv, Disponibilite $nouvelleDispo)
    {
        $ancienneDispo = $rdv->disponibilite; 
        $rdv->update([
            'disponibilite_id' => $nouvelleDispo->id,
            'dateHeure' => $nouvelleDispo->jour . ' ' . $nouvelleDispo->heureDebut, 
            'statut' => 'en_attente'
        ]);
        if ($ancienneDispo) {
            $ancienneDispo->update(['estLibre' => true]);
        }
        $nouvelleDispo->update(['estLibre' => false]);
    }

    public function ajouterRDVManuel(array $donnees)
    {
        return RendezVous::create([
            'patient_id' => $donnees['patient_id'],
            'medecin_id' => $donnees['medecin_id'],
            'disponibilite_id' => $donnees['disponibilite_id'],
            'dateHeure' => $donnees['dateHeure'],
            'motif' => $donnees['motif'],
            'status' => 'valide'
        ]);
    }
}