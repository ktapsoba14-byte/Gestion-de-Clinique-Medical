<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Exception;

class Service extends Model
{
    protected $fillable = [
        'nomService',
        'description',
    ];

    public function medecins()
    {
        return $this->hasMany(Medecin::class);
    }

    public function secretaires()
    {
        return $this->hasMany(Secretaire::class);
    }

    public static function creerService(array $donnees)
    {
        try {
            return self::create([
                'nomService'  => $donnees['nomService'],
                'description' => $donnees['description'] ?? null,
            ]);
        } catch (Exception $e) {
            throw new Exception("Erreur lors de la création du service : " . $e->getMessage());
        }
    }
}
