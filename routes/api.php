<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/api/medecins/{id}/dispos', function($id) {
    // On récupère les créneaux libres de ce médecin
    return \App\Models\Disponibilite::where('medecin_id', $id)
                                    ->where('estLibre', true)
                                    ->get(['id', 'jour', 'heureDebut']);
});