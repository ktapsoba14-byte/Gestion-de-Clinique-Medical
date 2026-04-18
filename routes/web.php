<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    AdminController,
    MedecinController,
    RendezVousController,
    SecretaireController
};

// --- ROUTES PUBLIQUES ---
Route::get('/', function () {
    return view('welcome');
});

// --- ROUTES AUTHENTIFIÉES ---
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Dashboard & Accueil
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
    Route::get('/accueil', [HomeController::class, 'redirect'])->name('accueil');
    Route::post('/logout', [HomeController::class, 'logout'])->name('logout');

    // --- ESPACE PATIENT (Routes communes) ---
    Route::controller(RendezVousController::class)->group(function () {
        Route::get('/nouveau_RDV', 'nouveau_rdv')->name('nouveau_RDV');
        Route::post('/enregistrer_RDV', 'nouveauRDV')->name('enregistrer_RDV');
        Route::post('/rdv/{id}/annuler', 'annuler')->name('annuler_RDV');
        // API pour les formulaires dynamiques
        Route::get('/api/services/{service}/medecins', 'getMedecins');
        Route::get('/api/medecins/{medecin}/dispos', 'getDispos');
    });

    Route::get('/rdv', [HomeController::class, 'rdv'])->name('rdv');

    // --- ESPACE ADMINISTRATEUR ---
    Route::prefix('admin')->group(function () {
        // Gestion des Médecins
        Route::controller(AdminController::class)->group(function () {
            Route::get('/medecins', 'medecin')->name('medecin');
            Route::get('/medecins/ajouter', 'ajouter_nouveau_medecin')->name('ajouter_medecin');
            Route::post('/medecins/enregistrer', 'ajouter_medecin')->name('enregistrer_medecin');
            Route::get('/medecins/{id}/edit', 'edit_medecin')->name('medecin.edit');
            Route::put('/medecins/{id}', 'update_medecin')->name('medecin.update');
            Route::delete('/medecins/{id}', 'destroy_medecin')->name('medecin.destroy');

            // Gestion des Secrétaires
            Route::get('/secretaires', 'secretaire')->name('secretaire');
            Route::get('/secretaires/ajouter', 'ajouter_nouveau_secretaire')->name('ajouter_secretaire');
            Route::post('/secretaires/enregistrer', 'ajouter_secretaire')->name('enregistrer_secretaire');
            Route::get('/secretaires/{id}/edit', 'edit_secretaire')->name('secretaire.edit');
            Route::put('/secretaires/{id}', 'update_secretaire')->name('secretaire.update');
            Route::delete('/secretaires/{id}', 'destroy_secretaire')->name('secretaire.destroy');

            // Gestion des Services & Admins
            Route::get('/services/ajouter', 'ajouter_nouveau_service')->name('ajouter_service');
            Route::post('/services/enregistrer', 'ajouter_service')->name('enregistrer_service');
            Route::get('/admins/ajouter', 'ajouter_nouveau_admin')->name('ajouter_admin');
            Route::post('/admins/enregistrer', 'ajouter_admin')->name('enregistrer_admin');
        });
    });

    // --- ESPACE MÉDECIN ---
    Route::prefix('medecin')->controller(MedecinController::class)->group(function () {
        Route::get('/planning', 'consulterPlanning')->name('planning');
        Route::get('/patients', 'mesPatients')->name('patients');
        Route::get('/disponibilites', 'disponibilite')->name('disponibilite');
        Route::get('/disponibilites/ajout', 'ajout_disponibilite')->name('_ajoutdisponibilite');
        Route::post('/disponibilites/enregistrer', 'enregistrer_dispo')->name('enregistrer_dispo');
    });

    // --- ESPACE SECRÉTAIRE ---
    Route::prefix('secretaire')->controller(SecretaireController::class)->group(function () {
        // Affichages
        Route::get('/rdv', 'rdv_gestion')->name('rdv_gestion');
        Route::get('/planning', 'planning')->name('planningsecretaire');
        Route::get('/planning/service/{service_id}', 'planning')->name('secretaire.planning');
        Route::get('/planning/ajout', 'planning_ajout')->name('planning_secretaire_ajout');
        Route::get('/rdv/nouveau', 'formAjouter')->name('secretaire.form_ajouter');

        // Actions (Modifications de données)
        Route::post('/rdv/{id}/valider', 'valider')->name('secretaire.rdv.valider');
Route::post('/rdv/{id}/refuser', 'refuser')->name('secretaire.rdv.refuser');
        Route::post('/rdv/{id}/reprogrammer', 'reprogrammer')->name('secretaire.reprogrammer');
        Route::post('/rdv/ajouter-manuel', 'ajouterManuel')->name('secretaire.ajouter_manuel');
    });

});