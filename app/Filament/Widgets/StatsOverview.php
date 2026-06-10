<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Item;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        // Total booking aktif hari ini
        $activeToday = Booking::whereIn('status', ['confirmed', 'active'])
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->count();

        // Revenue bulan ini (hanya yang sudah dibayar)
        $revenueThisMonth = Booking::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('grand_total');

        // Pending payment
        $pendingPayment = Booking::where('status', 'pending_payment')->count();

        // Menunggu verifikasi admin
        $waitingVerification = Booking::where('status', 'waiting_verification')->count();

        // Stok kritis (stok <= 2)
        $lowStock = Item::where('stock', '<=', 2)->where('is_active', true)->count();

        return [
            Stat::make('Booking Aktif Hari Ini', $activeToday)
                ->description('Alat sedang disewa')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Revenue Bulan Ini', 'Rp ' . number_format($revenueThisMonth, 0, ',', '.'))
                ->description('Total transaksi lunas')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),

            Stat::make('Pending Payment', $pendingPayment)
                ->description('Menunggu pembayaran')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Menunggu Verifikasi', $waitingVerification)
                ->description('Perlu verifikasi admin')
                ->descriptionIcon('heroicon-m-document-check')
                ->color('info'),

            Stat::make('Stok Kritis', $lowStock . ' item')
                ->description('Stok ≤ 2 unit')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStock > 0 ? 'danger' : 'success'),
        ];
    }
}
