<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RendezVous;
use App\Models\Medecin;
use App\Models\Disponibilite;
use App\Models\Patient;
use App\Models\Service;

class RendezVousController extends Controller
{

    public function nouveau_rdv()
    {
        $services = Service::all();
        return view('patient.nouveau_rdv', compact('services'));
    }

    public function nouveauRDV(Request $request)
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->first();
        $dispo = Disponibilite::find($request->disponibilite_id);
        if (!$patient) {
            return back()->withErrors("Erreur : Aucun profil patient trouvé pour cet utilisateur.");
        }
        try {
            $rdv = RendezVous::create([
                'patient_id'       => $patient->id,
                'medecin_id'       => $request->medecin_id,
                'disponibilite_id' => $request->disponibilite_id,
                'dateHeure'        => $dispo->jour . ' ' . $dispo->heureDebut,
                'motif'            => $request->motif ?? 'Consultation',
                'statut'           => 'en_attente',
            ]);
            if ($rdv) {
                $dispo->update(['estLibre' => false]);
                return redirect()->route('rdv')->with('success', 'Rendez-vous enregistré !');
            }
        } catch (\Exception $e) {
            dd("Erreur SQL : " . $e->getMessage());
        }
    }

    public function getMedecins(Service $service)
    {
        $medecins = $service->medecins()->with('user')->get();
        return response()->json($medecins);
    }

    public function getDispos(Medecin $medecin)
    {
        $dispos = $medecin->disponibilites()
                        ->where('estLibre', true)
                        ->where('jour', '>=', now()->toDateString())
                        ->get();
        return response()->json($dispos);
    }

    public function annuler($id)
    {
        $patient = auth::user()->patient;
        if (!$patient) {
            return back()->withErrors("Action impossible : profil patient introuvable.");
        }
        $rdv = $patient->rendezVous()->findOrFail($id);
        $rdv->update(['statut' => 'annulé']);
        if ($rdv->disponibilite) {
            $rdv->disponibilite->update(['estLibre' => true]);
        }
        return redirect()->route('rdv')->with('success', 'Rendez-vous annulé avec succès.');
    }

}
