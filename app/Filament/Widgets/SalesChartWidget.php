<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\ChartWidget;

class SalesChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $maxHeight = '300px';
    protected int|string|array $columnSpan = 'full';
    protected ?string $heading = 'Omset 7 hari terakhir';

    protected function getData(): array
    {
        $data = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            return Transaction::whereDate('created_at', $date)->sum('total');
        });

        $labels = collect(range(6, 0))->map(fn ($daysAgo) => now()->subDays($daysAgo)->format('d M'));

        return [
            'datasets' => [
                [
                    'label' => 'Omset',
                    'data' => $data,
                    'borderColor' => '#22c55e',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): ?array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false, // Set ke false untuk menghilangkan tulisan/legend di bawah
                ],
            ],
        ];
    }
}
