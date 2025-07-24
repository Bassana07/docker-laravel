<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Contact;
use App\Models\Actualite;
use App\Models\Newsletter;
use App\Models\Temoignage;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMessage = Contact::count();
        $totalActualite = Actualite::count();
        $totalNews = Newsletter::count();
        $totalVisits = Visit::count(); // Ajout du nombre total de visites
        $totalVisitors = Visit::distinct('visitor_ip')->count(); // Nombre de visiteurs uniques (basé sur l'IP)
        //L'annee en cours
        $visits = Visit::selectRaw('COUNT(*) as count, MONTH(visited_at) as month')
            ->whereYear('visited_at', date('Y')) // Filtrer pour l'année en cours
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Préparer un tableau avec des mois de 1 à 12
        $monthlyStats = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyStats[$i] = 0; // Initialiser à 0
        }

        // Remplir le tableau avec les données récupérées
        foreach ($visits as $visit) {
            $monthlyStats[$visit->month] = $visit->count;
        }

        //année precedente
        // Récupérer l'année précédente
        $previousYear = date('Y') - 1;

        $visitsP = Visit::selectRaw('COUNT(*) as count, MONTH(visited_at) as month')
            ->whereYear('visited_at', $previousYear) // Filtrer pour l'année précédente
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Préparer un tableau avec des mois de 1 à 12
        $monthlyStatsP = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyStatsP[$i] = 0; // Initialiser à 0
        }

        // Remplir le tableau avec les données récupérées
        foreach ($visitsP as $visit) {
            $monthlyStatsP[$visit->month] = $visit->count;
        }
        return view('portal.dashbord', compact('totalMessage', 'totalActualite', 'totalNews', 'monthlyStats', 'monthlyStatsP','totalVisits','totalVisitors'));
    }
}
