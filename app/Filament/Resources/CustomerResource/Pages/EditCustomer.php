<?php

namespace App\Filament\Resources\CustomerResource\Pages;

use App\Filament\Resources\CustomerResource;
use App\Models\Customer;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class EditCustomer extends EditRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        try {
            // Save the data (default behavior)
            $record->update($data);
            return $record;

        } catch (ValidationException $e) {
            Notification::make()
                ->title('Validation Error')
                ->body(collect($e->errors())->flatten()->implode(', '))
                ->danger()
                ->send();

            throw $e; // Still throw to show field-level errors
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Error Updating Customer')
                ->body($e->getMessage())
                ->danger()
                ->send();

            throw $e;
        }
    }
    protected function getUpdatedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Customer Updated Successfully')
            ->success();
    }

    protected function getDeletedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Customer Deleted Successfully')
            ->success();
    }
}
