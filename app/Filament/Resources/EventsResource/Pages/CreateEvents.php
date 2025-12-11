<?php

namespace App\Filament\Resources\EventsResource\Pages;

use App\Filament\Resources\EventsResource;
use App\Models\Events;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;


class CreateEvents extends CreateRecord
{
    protected static string $resource = EventsResource::class;

    protected function handleRecordCreation(array $data): Events
    {
        try {
            $record = EventsResource::getModel()::create($data);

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
                ->title('Error Creating Event')
                ->body($e->getMessage())
                ->danger()
                ->send();

            throw $e;
        }
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Event Created Successfully')
            ->success();
    }
}
