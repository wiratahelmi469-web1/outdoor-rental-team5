<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class BookingChartWidget extends ChartWidget
{
    protected ?string $heading = 'Grafik Booking 7 Hari Terakhir';
    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $labels = [];
        $data   = [];

        for ($i = 6; $i >= 0; $i--) {
            $date     = Carbon::today()->subDays($i);
            $labels[] = $date->format('d M');
            $data[]   = Booking::whereDate('created_at', $date)->count();
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Jumlah Booking',
                    'data'            => $data,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.2)',
                    'borderColor'     => 'rgba(59, 130, 246, 1)',
                    'borderWidth'     => 2,
                    'fill'            => true,
                    'tension'         => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
