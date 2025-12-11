<?php

namespace App\Filament\Resources\ProductCategoryResource\Pages;

use App\Filament\Resources\ProductCategoryResource;
use App\Models\ProductCategory;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Model;

class EditProductCategory extends EditRecord
{
    protected static string $resource = ProductCategoryResource::class;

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
                ->title('Error Updating Category')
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
            ->title('Product Category Updated Successfully')
            ->success();
    }
}
