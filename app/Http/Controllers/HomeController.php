<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RendezVous;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function redirect()
    {
        if (!Auth::check()) {
            return redirect()->back();
        }
        $user = Auth::user();
        $role = $user->role;
        if ($role == 'patient') {
            $countAvenir = RendezVous::where('user_id', $user->id)
                                        ->where('date', '>', Carbon::now())
                                        ->count();
            $countAujourdhui = RendezVous::where('user_id', $user->id)
                                            ->whereDate('date', Carbon::today())
                                            ->count();
            $countTotal = RendezVous::where('user_id', $user->id)
                                        ->count();
            $prochainsRDV = RendezVous::where('user_id', $user->id)
                                        ->where('date', '>=', Carbon::today())
                                        ->orderBy('date', 'asc')
                                        ->take(5)
                                        ->get();
            return view('patient.accueil', compact('countAvenir', 'countAujourdhui', 'countTotal', 'prochainsRDV'));
        } 
        else if ($role == 'secretaire') {
            return view('secretaire.accueil');
        } 
        else if ($role == 'medecin') {
            return view('medecin.accueil');
        } 
        else {
            $labels = collect();
            $data = collect();
            $patients = \App\Models\Patient::all();

            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $labels->push($date->format('d/m')); // Format Jour/Mois
                
                // Compter les patients inscrits ce jour-là (exemple avec le modèle User)
                // Adapte 'User' par ton modèle de patients si nécessaire
                $count = User::whereDate('created_at', $date->toDateString())->count();
                $data->push($count);
            }
            return view('admin.accueil', compact('labels', 'data', 'patients'));
        }
    }

    public function rdv()
    {
        $patient = Auth::user()->patient;
        $mesRdv = $patient 
            ? $patient->rendezVous()->with(['medecin.user', 'medecin.service'])->get() 
            : collect();
        return view('patient.rdv', compact('mesRdv'));
    }

    public function nouveau_rdv()
    {
        return view('patient.nouveau_rdv');
    }

    public function accueil()
    {
        $user = Auth::user();
        dd($user->id, $user->role, $user->secretaire); 
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function index()
{
    // Récupérer les 7 derniers jours
    $days = collect();
    $patientCounts = collect();

    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::now()->subDays($i);
        $days->push($date->format('D')); // Ex: Mon, Tue...
        
        // Compter les patients créés ce jour-là
        $count = Patient::whereDate('created_at', $date->toDateString())->count();
        $patientCounts->push($count);
    }

    return view('dashboard', [
        'labels' => $days,
        'data' => $patientCounts
    ]);
}
}
