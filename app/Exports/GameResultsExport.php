<?php

namespace App\Exports;

use App\Models\GameSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GameResultsExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(private GameSession $session) {}

    public function collection()
    {
        return $this->session->participants()
            ->with('user')
            ->orderByDesc('total_score')
            ->get();
    }

    public function headings(): array
    {
        return [
            '#',
            'Имя игрока',
            'Email',
            'Очки',
            'Правильных ответов',
            'Неправильных ответов',
        ];
    }

    public function map($participant): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $participant->user->name,
            $participant->user->email,
            $participant->total_score,
            $participant->correct_answers,
            $participant->wrong_answers,
        ];
    }

    public function title(): string
    {
        return 'Итоги игры #' . $this->session->id;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
