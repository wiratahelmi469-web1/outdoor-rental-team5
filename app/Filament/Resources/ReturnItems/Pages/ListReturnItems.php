<?php

namespace App\Filament\Resources\ReturnItems\Pages;

use App\Filament\Resources\ReturnItems\ReturnItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListReturnItems extends ListRecords
{
    protected static string $resource = ReturnItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
