<?php

namespace App\Filament\Resources\BankAccountResource\Pages;

use App\Filament\Resources\BankAccountResource;
use App\Models\BankAccount;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateBankAccount extends CreateRecord
{
    protected static string $resource = BankAccountResource::class;

    protected function handleRecordCreation(array $data): BankAccount
    {
        try {
            // Save the data (default behavior)
            $record = BankAccount::create($data);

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
                ->title('Error Creating Bank Account')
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
            ->title('Bank Account Created Successfully')
            ->success();
    }
}
