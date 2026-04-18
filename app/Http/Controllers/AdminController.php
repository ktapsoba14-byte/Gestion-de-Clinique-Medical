<?php

namespace App\Http\Controllers;

use App\Models\Administrateur;
use App\Models\Medecin;
use App\Models\Secretaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Service;
use App\Mail\MedecinCredentialsMail;
use Illuminate\Support\Facades\Mail;

use App\Models\User;

class AdminController extends Controller
{
    public function ajouter_nouveau_medecin()
    {
        $services = Service::all();
        return view('admin.medecin.ajouter_medecin', compact('services'));
    }

    public function ajouter_nouveau_admin()
    {
        return view('admin.admin.ajouter_admin');
    }

    public function ajouter_nouveau_secretaire()
    {
        $services = Service::all();
        return view('admin.secretaire.ajouter_secretaire', compact('services'));
    }

    public function ajouter_nouveau_service()
    {
        return view('admin.ajout_service');
    }

   public function ajouter_medecin(Request $request)
    {
        $valider = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'matricule' => 'required|string|max:150',
            'service_id' => 'required|exists:services,id'
        ]);
        try {
            $resultat = DB::transaction(function () use ($valider) {
                $medecin = new Medecin();
                $user = $medecin->AjouterUtilisateurMedecin($valider);
                $medecin->user_id = $user->id;
                $medecin->service_id = $valider['service_id'];
                $medecin->specialite = Service::find($valider['service_id'])->nomService;
                $medecin->matricule = $valider['matricule'];
                $medecin->save();
                return $user;
            });
            Mail::to($resultat->email)->send(
                new MedecinCredentialsMail($resultat->first_name, $resultat->password_clair)
            );
            return redirect()->route('ajouter_medecin')
                            ->with('success', 'Médecin créé et mail envoyé.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors("Erreur lors de la création : " . $e->getMessage());
        }
    }

    public function ajouter_secretaire(Request $request)
    {
        $valider = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'service_id' => 'required|exists:services,id'
        ]);
        try {
            $resultat = DB::transaction(function () use ($valider) {
                $secretaire = new Secretaire();
                $secretaire->service_id = $valider['service_id'];
                $service = Service::find($valider['service_id']);
                $secretaire->posteInterne = $service->nomService;
                $user = $secretaire->AjouterUtilisateursecretaire($valider);
                $secretaire->user_id = $user->id;
                $secretaire->save();
                return $user;
            });
            Mail::to($resultat->email)->send(
                new MedecinCredentialsMail($resultat->first_name, $resultat->password_clair)
            );
            return redirect()->route('ajouter_secretaire')
                            ->with('success', 'La secrétaire a été créée et ses identifiants ont été envoyés par mail.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors("Erreur lors de la création : " . $e->getMessage());
        }
    }

    public function ajouter_admin(Request $request)
    {
        $valider = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'niveau_acces' => 'required|string',
        ]);

        try {
            return DB::transaction(function () use ($valider) {
                $admin = new Administrateur();
                $admin->niveau_acces = $valider['niveau_acces'];
                $user = $admin->AjouterUtilisateurAdmin($valider);
                $admin->user_id = $user->id;
                $admin->save();
                return redirect()->route('ajouter_admin')
                             ->with('success', 'L\'administrateur a été créé et ses identifiants ont été envoyés par mail.');
            });
        } catch (\Exception $e) {
            return back()->withInput()->withErrors("Erreur lors de la création : " . $e->getMessage());
        }
    }

    public function ajouter_service(Request $request)
    {
        $donneesValidees = $request->validate([
            'nomService'  => 'required|string|max:255|unique:services,nomService',
            'description' => 'nullable|string|max:1000',
        ], [
            'nomService.unique' => 'Ce service existe déjà dans la clinique.',
            'nomService.required' => 'Le nom du service est obligatoire.',
        ]);

        try {
            Service::creerService($donneesValidees);
            return redirect()->route('service.creer_service')
                             ->with('success', 'Le service a été créé avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['erreur' => $e->getMessage()]);
        }
    }

    public function secretaire()
    {
        $secretaire = Secretaire::with('service')->get();
        return view('admin.secretaire.secretaire', compact('secretaire'));
    }

    public function medecin()
    {
        $medecin = Medecin::all();
        return view('admin.medecin.medecin', compact('medecin'));
    }

    public function edit_secretaire($id) 
    {
        $secretaire = Secretaire::findOrFail($id);
        $services = Service::all(); 

        return view('admin.secretaire.edit', compact('secretaire', 'services'));
    }

    public function update_secretaire(Request $request, $id) {
        $secretaire = Secretaire::findOrFail($id);
        $user = $secretaire->user;

        $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'posteInterne' => 'required'
        ]);

        $user->update([
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'email' => $request->email,
        ]);

        $secretaire->update([
            'posteInterne' => $request->posteInterne
        ]);

        return redirect()->route('secretaire')->with('success', 'Secrétaire mis à jour avec succès');
    }

    public function destroy_secretaire($id)
    {
        $secretaire = Secretaire::findOrFail($id);
        $user = $secretaire->user;
        $secretaire->delete();
        $user->delete();
        return redirect()->route('secretaire')->with('success', 'Secrétaire supprimé avec succès');
    }


    public function edit_medecin($id) 
    {
        $medecin = Medecin::findOrFail($id);
        $services = Service::all();
        return view('admin.medecin.edit', compact('medecin', 'services'));
    }

    public function update_medecin(Request $request, $id) 
    {
       $medecin = Medecin::findOrFail($id);
       $user = $medecin->user;
        $matriculeRule = 'required|unique:medecins,matricule,' . $medecin->id;
        if ($request->matricule === $medecin->matricule) {
            $matriculeRule = 'required';
        }

        $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$medecin->user_id,
            'specialite' => 'required',
            'matricule' => $matriculeRule,
        ]);
        $user->update([
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'email' => $request->email,
        ]);
        $medecin->update([
            'specialite' => $request->specialite,
            'matricule' => $request->matricule,
        ]);
        return redirect()->route('medecin')->with('success', 'Médecin mis à jour avec succès');
    }

    public function destroy_medecin($id) {
        $medecin = Medecin::findOrFail($id);
        $user = $medecin->user;
        $medecin->delete();
        $user->delete();
        return redirect()->route('medecin')->with('success', 'Médecin supprimé du système');
    }
}