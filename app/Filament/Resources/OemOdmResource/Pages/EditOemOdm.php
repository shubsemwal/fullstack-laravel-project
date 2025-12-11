<?php

namespace App\Filament\Resources\OemOdmResource\Pages;

use App\Filament\Resources\OemOdmResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOemOdm extends EditRecord
{
    protected static string $resource = OemOdmResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
