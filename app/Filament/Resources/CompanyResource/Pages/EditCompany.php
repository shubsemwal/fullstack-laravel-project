<?php

namespace App\Filament\Resources\CompanyResource\Pages;

use App\Filament\Resources\CompanyResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class EditCompany extends EditRecord
{
    protected static string $resource = CompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Custom logic with error handling on update
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        try {
            // Update the record
            $record->update($data);

            return $record;
        } catch (ValidationException $e) {
            Notification::make()
                ->title('Validation Error')
                ->body(collect($e->errors())->flatten()->implode(', '))
                ->danger()
                ->send();

            throw $e;
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Error Updating Company')
                ->body($e->getMessage())
                ->danger()
                ->send();

            throw $e;
        }
    }

    /**
     * Custom success notification
     */
    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Company Updated Successfully')
            ->success();
    }
}
