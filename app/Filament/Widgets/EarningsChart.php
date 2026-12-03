<?php

namespace App\Filament\Widgets;

use App\Models\PaymentTransaction;
use Carbon\CarbonImmutable;
use Filament\Widgets\ChartWidget;

class EarningsChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Marketplace earnings';

    protected ?string $description = 'Captured payments · last 7 days';

    protected ?string $maxHeight = '340px';

    public function getSummary(): array
    {
        $data = $this->getCachedData();

        return [
            'admin' => round(array_sum($data['datasets'][0]['data'] ?? []), 2),
            'vendor' => round(array_sum($data['datasets'][1]['data'] ?? []), 2),
        ];
    }

    protected function getData(): array
    {
        $today = CarbonImmutable::today();
        $start = $today->subDays(6)->startOfDay();
        $end = $today->endOfDay();
        $payments = PaymentTransaction::query()
            ->with('order.items')
            ->where('status', 'captured')
            ->whereBetween('updated_at', [$start, $end])
            ->get();
        $paymentsByDate = $payments->groupBy(fn (PaymentTransaction $payment): string => $payment->updated_at->toDateString());
        $dates = collect(range(0, 6))->map(fn (int $offset): CarbonImmutable => $start->addDays($offset));

        return [
            'labels' => $dates->map(fn (CarbonImmutable $date): string => $date->format('M j'))->all(),
            'datasets' => [
                [
                    'label' => 'Admin earning',
                    'data' => $dates->map(fn (CarbonImmutable $date): float => round((float) $paymentsByDate->get($date->toDateString(), collect())->sum(fn (PaymentTransaction $payment): float => (float) ($payment->order?->items?->sum('commission_amount') ?? 0)), 2))->all(),
                    'borderColor' => '#d97706',
                    'backgroundColor' => 'rgba(217, 119, 6, 0.82)',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                    'borderSkipped' => false,
                    'barPercentage' => 0.72,
                    'categoryPercentage' => 0.7,
                ],
                [
                    'label' => 'Vendor earning',
                    'data' => $dates->map(fn (CarbonImmutable $date): float => round((float) $paymentsByDate->get($date->toDateString(), collect())->sum(fn (PaymentTransaction $payment): float => (float) ($payment->order?->items?->sum('vendor_amount') ?? 0)), 2))->all(),
                    'borderColor' => '#287b68',
                    'backgroundColor' => 'rgba(40, 123, 104, 0.82)',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                    'borderSkipped' => false,
                    'barPercentage' => 0.72,
                    'categoryPercentage' => 0.7,
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        $summary = $this->getSummary();
        $axisMax = max(1, (int) (ceil(max($summary['admin'], $summary['vendor']) * 1.2 / 100) * 100));

        return [
            'maintainAspectRatio' => false,
            'animation' => false,
            'interaction' => ['mode' => 'index', 'intersect' => false],
            'layout' => ['padding' => ['top' => 8, 'right' => 14, 'bottom' => 0, 'left' => 24]],
            'plugins' => [
                'legend' => ['display' => true, 'position' => 'bottom', 'labels' => ['usePointStyle' => true, 'padding' => 20]],
                'tooltip' => ['enabled' => true],
            ],
            'scales' => [
                'x' => ['grid' => ['display' => false], 'ticks' => ['maxRotation' => 0, 'padding' => 8]],
                'y' => [
                    'type' => 'linear',
                    'display' => true,
                    'beginAtZero' => true,
                    'max' => $axisMax,
                    'grid' => [
                        'display' => true,
                        'drawOnChartArea' => true,
                        'drawBorder' => false,
                        'color' => 'rgba(148, 163, 184, 0.14)',
                    ],
                    'title' => [
                        'display' => true,
                        'text' => 'Amount (₹)',
                        'color' => '#9aa7a3',
                    ],
                    'ticks' => [
                        'display' => true,
                        'maxTicksLimit' => 6,
                        'padding' => 8,
                        'color' => '#9aa7a3',
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
