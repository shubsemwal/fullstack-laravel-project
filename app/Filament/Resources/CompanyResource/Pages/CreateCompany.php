<?php

namespace App\Filament\Resources\CompanyResource\Pages;

use App\Filament\Resources\CompanyResource;
use App\Models\Company;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateCompany extends CreateRecord
{
    protected static string $resource = CompanyResource::class;

    protected function handleRecordCreation(array $data): Company
    {
        try {
            // Extract bank accounts data if present
            $bankAccounts = $data['bank_accounts'] ?? [];
            unset($data['bank_accounts']);

            // Save the company
            $record = Company::create($data);

            // Save related bank accounts if any
            if (!empty($bankAccounts)) {
                foreach ($bankAccounts as $bankAccountData) {
                    $record->bankAccounts()->create($bankAccountData);
                }
            }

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
                ->title('Error Creating Company')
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
            ->title('Company Created Successfully')
            ->success();
    }
}
