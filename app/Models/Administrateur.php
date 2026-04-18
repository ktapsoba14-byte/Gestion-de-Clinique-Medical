<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\AdminCredentialsMail;




class Administrateur extends Model
{
    protected $table = 'administrateurs';

    protected $fillable = [
        'user_id',
        'niveau_acces',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function AjouterUtilisateurAdmin(array $donnee)
    {
        $motDePasseTemporaire = Str::random(10);
        $admin = $this->user()->create([
            'first_name' => $donnee['prenom'],
            'last_name'  => $donnee['nom'],
            'email'      => $donnee['email'],
            'password'   => Hash::make($motDePasseTemporaire),
            'role'       => 'administrateur',
        ]);
        Mail::to($admin->email)->send(
            new AdminCredentialsMail($admin->first_name, $motDePasseTemporaire)
        );
        return $admin;
    }
}
