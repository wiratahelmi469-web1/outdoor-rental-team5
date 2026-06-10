<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LowStockItemsWidget extends BaseWidget
{
    protected static ?string $heading = '⚠️ Stok Kritis (≤ 2 Unit)';
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Item::query()
                    ->where('is_active', true)
                    ->where('stock', '<=', 2)
                    ->orderBy('stock', 'asc')
            )
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Item')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge(),
                Tables\Columns\TextColumn::make('stock')
                    ->label('Stok Tersisa')
                    ->badge()
                    ->color(fn(int $state): string => match (true) {
                        $state === 0 => 'danger',
                        $state === 1 => 'danger',
                        $state === 2 => 'warning',
                        default      => 'success',
                    }),
                Tables\Columns\TextColumn::make('daily_price')
                    ->label('Harga/Hari')
                    ->money('IDR'),
            ])
            ->paginated(false);
    }
}
