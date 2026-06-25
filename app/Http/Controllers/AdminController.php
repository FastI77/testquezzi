<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\GameSession;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->user()?->isAdmin()) {
                abort(403, 'Доступ запрещен.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_quizzes' => Quiz::count(),
            'total_sessions' => GameSession::count(),
            'active_sessions' => GameSession::where('status', 'active')->count(),
        ];

        $recentLogs = ActivityLog::with('user')
            ->latest('created_at')
            ->limit(20)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentLogs'));
    }

    public function users(Request $request)
    {
        $users = User::query()
            ->when($request->search, fn($q) => $q->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%'))
            ->latest()
            ->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', 'in:admin,moderator,player'],
        ]);

        $user->update($data);

        ActivityLog::record('user_role_updated', auth()->id(), User::class, $user->id, [
            'new_role' => $data['role'],
        ]);

        return back()->with('success', 'Роль пользователя обновлена.');
    }

    public function quizzes(Request $request)
    {
        $quizzes = Quiz::with('author')
            ->when($request->search, fn($q) => $q->where('title', 'like', '%' . $request->search . '%'))
            ->latest()
            ->paginate(20);

        return view('admin.quizzes', compact('quizzes'));
    }

    public function sessions(Request $request)
    {
        $sessions = GameSession::with(['quiz', 'host'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);

        return view('admin.sessions', compact('sessions'));
    }

    public function activityLog(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->when($request->action, fn($q) => $q->where('action', $request->action))
            ->latest('created_at')
            ->paginate(50);

        return view('admin.activity-log', compact('logs'));
    }

    public function destroyQuiz(Quiz $quiz)
    {
        ActivityLog::record('admin_quiz_deleted', auth()->id(), Quiz::class, $quiz->id, [
            'title' => $quiz->title,
        ]);

        $quiz->delete();

        return back()->with('success', 'Викторина удалена.');
    }
}
