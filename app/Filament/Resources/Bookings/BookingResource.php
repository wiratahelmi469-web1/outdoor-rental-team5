<?php

namespace App\Filament\Resources\Bookings;

use App\Filament\Resources\Bookings\Pages;
use App\Models\Booking;
use BackedEnum;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static string|\UnitEnum|null $navigationGroup = 'Transaksi';
    protected static ?string $label = 'Booking';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Section::make('Info Booking')
                ->schema([
                    Forms\Components\TextInput::make('booking_code')
                        ->label('Kode Booking')
                        ->disabled(),

                    Forms\Components\Select::make('user_id')
                        ->label('Penyewa')
                        ->relationship('user', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\DatePicker::make('start_date')
                        ->label('Tanggal Mulai')
                        ->required(),

                    Forms\Components\DatePicker::make('end_date')
                        ->label('Tanggal Selesai')
                        ->required(),
                ])->columns(2),

            Forms\Components\Section::make('Status')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->label('Status Booking')
                        ->options([
                            'pending_payment'      => 'Pending Payment',
                            'waiting_verification' => 'Menunggu Verifikasi',
                            'confirmed'            => 'Dikonfirmasi',
                            'active'               => 'Aktif',
                            'completed'            => 'Selesai',
                            'cancelled'            => 'Dibatalkan',
                        ])
                        ->required(),

                    Forms\Components\Select::make('payment_status')
                        ->label('Status Pembayaran')
                        ->options([
                            'unpaid'   => 'Belum Bayar',
                            'paid'     => 'Sudah Bayar',
                            'refunded' => 'Dikembalikan',
                        ])
                        ->required(),
                ])->columns(2),

            Forms\Components\Section::make('Jaminan & Catatan')
                ->schema([
                    Forms\Components\FileUpload::make('guarantee_file')
                        ->label('File Jaminan (KTP/KTM)')
                        ->directory('guarantees')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf'])
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('notes')
                        ->label('Catatan')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('booking_code')
                    ->label('Kode Booking')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Penyewa')
                    ->searchable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Mulai')
                    ->date(),
                Tables\Columns\TextColumn::make('end_date')
                    ->label('Selesai')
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
                        'confirmed'            => 'primary',
                        'active'               => 'success',
                        'completed'            => 'success',
                        'cancelled'            => 'danger',
                        default                => 'gray',
                    }),
                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'unpaid'   => 'danger',
                        'paid'     => 'success',
                        'refunded' => 'warning',
                        default    => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending_payment'      => 'Pending Payment',
                        'waiting_verification' => 'Menunggu Verifikasi',
                        'confirmed'            => 'Dikonfirmasi',
                        'active'               => 'Aktif',
                        'completed'            => 'Selesai',
                        'cancelled'            => 'Dibatalkan',
                    ]),
                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options([
                        'unpaid'   => 'Belum Bayar',
                        'paid'     => 'Sudah Bayar',
                        'refunded' => 'Dikembalikan',
                    ]),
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
            'index'  => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit'   => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
}
