<?php

namespace App\Filament\Resources\PurchaseInvoiceResource\Pages;

use App\Filament\Resources\PurchaseInvoiceResource;
use App\Models\PurchaseInvoice;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreatePurchaseInvoice extends CreateRecord
{
    protected static string $resource = PurchaseInvoiceResource::class;

        protected function handleRecordCreation(array $data): PurchaseInvoice
    {
        try {
            $data['created_by'] = auth()->id(); // Set the created_by field
            // Save the data (default behavior)
            $record = PurchaseInvoice::create($data);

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
                ->title('Error Creating Purchase Invoice')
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
            ->title('Purchase Invoice Created Successfully')
            ->success();
    }
}
