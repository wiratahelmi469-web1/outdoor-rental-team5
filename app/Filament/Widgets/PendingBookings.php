<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PendingBookingsWidget extends BaseWidget
{
    protected static ?string $heading = '🔔 Booking Perlu Tindakan';
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Booking::query()
                    ->whereIn('status', ['pending_payment', 'waiting_verification'])
                    ->orderBy('created_at', 'asc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('booking_code')
                    ->label('Kode Booking')
                    ->copyable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Penyewa'),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Tgl Mulai')
                    ->date(),
                Tables\Columns\TextColumn::make('grand_total')
                    ->label('Total')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending_payment'      => 'warning',
                        'waiting_verification' => 'info',
                        default                => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->since(),
            ])
            ->actions([
                Action::make('verify')
                    ->label('Verifikasi')
                    ->icon('heroicon-m-check-circle')
                    ->color('success')
                    ->visible(fn(Booking $record) =>
                    $record->status === 'waiting_verification')
                    ->action(function (Booking $record) {
                        $record->update(['status' => 'confirmed']);
                    })
                    ->requiresConfirmation(),
            ])
            ->paginated(false);
    }
}
