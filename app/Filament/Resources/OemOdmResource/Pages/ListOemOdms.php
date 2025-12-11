<?php

namespace App\Filament\Resources\OemOdmResource\Pages;

use App\Filament\Resources\OemOdmResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOemOdms extends ListRecords
{
    protected static string $resource = OemOdmResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make()->label('Create OEM/ODM Lead'),
    //     ];
    // }
}
