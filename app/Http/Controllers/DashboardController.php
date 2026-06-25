<?php

namespace App\Http\Controllers;

use App\Models\GameSession;
use App\Models\Quiz;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $myQuizzes = Quiz::where('user_id', Auth::id())
            ->withCount('questions')
            ->latest()
            ->limit(5)
            ->get();

        $myGames = GameSession::with(['quiz'])
            ->where('host_id', Auth::id())
            ->latest()
            ->limit(5)
            ->get();

        $recentParticipations = Auth::user()
            ->participations()
            ->with(['gameSession.quiz'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact('myQuizzes', 'myGames', 'recentParticipations'));
    }
}
