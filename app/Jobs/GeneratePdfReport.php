<?php

namespace App\Jobs;

use App\Models\GameSession;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GeneratePdfReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private GameSession $session,
        private User $user
    ) {}

    public function handle(): void
    {
        $this->session->load(['quiz.questions', 'participants.user']);

        $leaderboard = $this->session->getLeaderboard();

        $questionStats = [];
        foreach ($this->session->quiz->questions as $question) {
            $questionStats[] = [
                'question' => $question,
                'stats' => $question->getAnswerStats($this->session->id),
            ];
        }

        $pdf = Pdf::loadView('exports.pdf-report', [
            'session' => $this->session,
            'leaderboard' => $leaderboard,
            'questionStats' => $questionStats,
        ]);

        $path = 'exports/game_report_' . $this->session->id . '_' . time() . '.pdf';
        Storage::disk('public')->put($path, $pdf->output());

        // In a real app: notify user via email or notification
        \Log::info("PDF report generated for session {$this->session->id}: storage/{$path}");
    }
}
