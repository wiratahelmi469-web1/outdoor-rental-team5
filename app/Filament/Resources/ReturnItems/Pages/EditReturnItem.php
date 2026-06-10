<?php

namespace App\Filament\Resources\ReturnItems\Pages;

use App\Filament\Resources\ReturnItems\ReturnItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditReturnItem extends EditRecord
{
    protected static string $resource = ReturnItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
