<?php

namespace App\Http\Controllers;

use App\Exports\GameResultsExport;
use App\Jobs\GeneratePdfReport;
use App\Models\GameSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function csv(GameSession $session)
    {
        $this->authorize('view', $session);

        $rows = [];
        $rows[] = ['Игрок', 'Email', 'Очки', 'Правильных ответов', 'Неправильных ответов'];

        foreach ($session->participants()->with('user')->get() as $participant) {
            $rows[] = [
                $participant->user->name,
                $participant->user->email,
                $participant->total_score,
                $participant->correct_answers,
                $participant->wrong_answers,
            ];
        }

        $filename = 'game_results_' . $session->id . '_' . date('Y-m-d') . '.csv';

        $handle = fopen('php://temp', 'r+');
        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function excel(GameSession $session)
    {
        $this->authorize('view', $session);

        return Excel::download(
            new GameResultsExport($session),
            'game_results_' . $session->id . '.xlsx'
        );
    }

    public function pdf(GameSession $session)
    {
        $this->authorize('view', $session);

        GeneratePdfReport::dispatch($session, Auth::user());

        return back()->with('success', 'PDF-отчёт формируется в фоне. Вы получите уведомление.');
    }
}
