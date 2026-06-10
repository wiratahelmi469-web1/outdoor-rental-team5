<?php

namespace App\Filament\Resources\ReturnItems\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ReturnItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('booking_id')
                    ->required()
                    ->numeric(),
                TextInput::make('processed_by')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('returned_at')
                    ->required(),
                Select::make('condition')
                    ->options(['good' => 'Good', 'damaged' => 'Damaged', 'lost' => 'Lost'])
                    ->required(),
                Textarea::make('admin_notes')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('fine_charged')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('deposit_refunded')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
