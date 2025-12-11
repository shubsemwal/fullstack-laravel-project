<?php

namespace App\Filament\Resources\DistributerResource\Pages;

use App\Filament\Resources\DistributerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDistributer extends EditRecord
{
    protected static string $resource = DistributerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
