<?php

namespace App\Filament\Resources\Vouchers;

use App\Filament\Resources\Vouchers\Pages;
use App\Models\Voucher;
use BackedEnum;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class VoucherResource extends Resource
{
    protected static ?string $model = Voucher::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-ticket';
    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';
    protected static ?string $label = 'Voucher';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('code')
                ->label('Kode Voucher')
                ->required()
                ->unique(ignoreRecord: true)
                ->extraInputAttributes(['style' => 'text-transform:uppercase']),

            Forms\Components\Select::make('discount_type')
                ->label('Tipe Diskon')
                ->options([
                    'percent' => 'Persen (%)',
                    'fixed'   => 'Nominal (Rp)',
                ])
                ->required()
                ->live(),

            Forms\Components\TextInput::make('discount_value')
                ->label(fn(Forms\Get $get) =>
                $get('discount_type') === 'percent'
                    ? 'Nilai Diskon (%)'
                    : 'Nilai Diskon (Rp)')
                ->numeric()
                ->required(),

            Forms\Components\TextInput::make('min_order')
                ->label('Minimum Order (Rp)')
                ->numeric()
                ->default(0)
                ->prefix('Rp'),

            Forms\Components\TextInput::make('max_uses')
                ->label('Maks Penggunaan')
                ->numeric()
                ->default(1),

            Forms\Components\DatePicker::make('valid_from')
                ->label('Berlaku Dari')
                ->required(),

            Forms\Components\DatePicker::make('valid_until')
                ->label('Berlaku Sampai')
                ->required(),

            Forms\Components\Toggle::make('is_active')
                ->label('Aktif')
                ->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('discount_type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'percent' => 'info',
                        'fixed'   => 'warning',
                        default   => 'gray',
                    }),
                Tables\Columns\TextColumn::make('discount_value')
                    ->label('Nilai'),
                Tables\Columns\TextColumn::make('used_count')
                    ->label('Terpakai'),
                Tables\Columns\TextColumn::make('valid_until')
                    ->label('Berlaku s/d')
                    ->date(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListVouchers::route('/'),
            'create' => Pages\CreateVoucher::route('/create'),
            'edit'   => Pages\EditVoucher::route('/{record}/edit'),
        ];
    }
}
