<?php

namespace App\Filament\Resources\ReturnItems;

use App\Filament\Resources\ReturnItems\Pages;
use App\Models\ReturnItem;
use App\Models\Booking;
use BackedEnum;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ReturnItemResource extends Resource
{
    protected static ?string $model = ReturnItem::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrow-uturn-left';
    protected static string|\UnitEnum|null $navigationGroup = 'Transaksi';
    protected static ?string $label = 'Pengembalian';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Section::make('Data Pengembalian')
                ->schema([
                    Forms\Components\Select::make('booking_id')
                        ->label('Kode Booking')
                        ->options(
                            Booking::whereIn('status', ['confirmed', 'active'])
                                ->pluck('booking_code', 'id')
                        )
                        ->searchable()
                        ->required(),

                    Forms\Components\DateTimePicker::make('returned_at')
                        ->label('Waktu Dikembalikan')
                        ->default(now())
                        ->required(),

                    Forms\Components\Select::make('condition')
                        ->label('Kondisi Barang')
                        ->options([
                            'good'    => '✅ Baik',
                            'damaged' => '⚠️ Rusak',
                            'lost'    => '❌ Hilang',
                        ])
                        ->required(),

                    Forms\Components\Textarea::make('admin_notes')
                        ->label('Catatan Admin')
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Denda & Deposit')
                ->schema([
                    Forms\Components\TextInput::make('fine_charged')
                        ->label('Denda Dikenakan (Rp)')
                        ->numeric()
                        ->prefix('Rp')
                        ->default(0),

                    Forms\Components\TextInput::make('deposit_refunded')
                        ->label('Deposit Dikembalikan (Rp)')
                        ->numeric()
                        ->prefix('Rp')
                        ->default(0),
                ])->columns(2),

            Forms\Components\Hidden::make('processed_by')
                ->default(fn() => Auth::id()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('booking.booking_code')
                    ->label('Kode Booking')
                    ->searchable(),
                Tables\Columns\TextColumn::make('booking.user.name')
                    ->label('Penyewa'),
                Tables\Columns\TextColumn::make('returned_at')
                    ->label('Waktu Kembali')
                    ->dateTime(),
                Tables\Columns\TextColumn::make('condition')
                    ->label('Kondisi')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'good'    => 'success',
                        'damaged' => 'warning',
                        'lost'    => 'danger',
                        default   => 'gray',
                    }),
                Tables\Columns\TextColumn::make('fine_charged')
                    ->label('Denda')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('deposit_refunded')
                    ->label('Deposit Kembali')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('processedBy.name')
                    ->label('Diproses Oleh'),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListReturnItems::route('/'),
            'create' => Pages\CreateReturnItem::route('/create'),
            'edit'   => Pages\EditReturnItem::route('/{record}/edit'),
        ];
    }
}
