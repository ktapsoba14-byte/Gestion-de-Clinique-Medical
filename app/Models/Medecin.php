<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\MedecinCredentialsMail;

class Medecin extends Model
{
    protected $table = 'medecins';

    protected $fillable = [
        'user_id',
        'service_id',
        'specialite',
        'matricule',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function AjouterUtilisateurMedecin(array $donnee)
    {
        $motDePasseTemporaire = Str::random(10);
        $utilisateur = $this->user()->create([
            'first_name' => $donnee['prenom'],
            'last_name'  => $donnee['nom'],
            'email'      => $donnee['email'],
            'password'   => Hash::make($motDePasseTemporaire),
            'matricule'     => 'matricule',
            'role'       => 'medecin',
        ]);
        $utilisateur->password_clair = $motDePasseTemporaire;
        return $utilisateur;
    }

    public function disponibilites()
    {
        return $this->hasMany(Disponibilite::class);
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class, 'medecin_id');
    }

    public function ajouterDisponibilite(array $donnees)
    {
        return $this->disponibilites()->create([
            'jour' => $donnees['jour'],
            'heureDebut' => $donnees['heureDebut'],
            'heureFin' => $donnees['heureFin'],
            'estLibre' => true,
        ]);
    }
}