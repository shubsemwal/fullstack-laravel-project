<?php

namespace App\Filament\Resources\ProductCategoryResource\Pages;

use App\Filament\Resources\ProductCategoryResource;
use App\Models\ProductCategory;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;

class CreateProductCategory extends CreateRecord
{
    protected static string $resource = ProductCategoryResource::class;

    /**
     * Custom record creation logic with error handling and toast messages.
     */
    protected function handleRecordCreation(array $data): ProductCategory
    {
        try {
            // Save the data (default behavior)
            $record = ProductCategory::create($data);

            // Optional: You can move file uploads or custom logic here if needed

            return $record;

        } catch (ValidationException $e) {
            // Toast for validation errors
            Notification::make()
                ->title('Validation Error')
                ->body(collect($e->errors())->flatten()->implode(', '))
                ->danger()
                ->send();

            throw $e; // Still throw to show field-level errors
        } catch (\Throwable $e) {
            // Toast for any other error (DB error, logic, etc.)
            Notification::make()
                ->title('Error Creating Category')
                ->body($e->getMessage())
                ->danger()
                ->send();

            throw $e;
        }
    }

    /**
     * Override default success notification (optional).
     */
    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Product Category Created Successfully')
            ->success();
    }
}
