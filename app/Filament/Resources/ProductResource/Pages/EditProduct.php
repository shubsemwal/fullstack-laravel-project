<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
            ->label('Save')
            // ->icon('heroicon-o-check')
            ->color('primary')
            ->action('save'),
            Action::make('view')
            ->label('View')
            ->color('success')
            ->url(fn () => route('products.details', $this->record->slug))
            ->openUrlInNewTab(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $grouped = $this->record->attributes->groupBy('group')->map(function ($groupItems) {
            return [
                'group' => $groupItems->first()->group,
                'fields' => $groupItems->map(function ($item) {
                    return [
                        'key' => $item->key,
                        'value' => $item->value,
                    ];
                })->toArray(),
            ];
        })->values()->toArray();

        $data['attributeGroups'] = $grouped;

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->attributes()->delete(); // remove old ones

        $attributeGroups = $this->form->getState()['attributeGroups'] ?? [];

        foreach ($attributeGroups as $groupBlock) {
            foreach ($groupBlock['fields'] as $field) {
                $this->record->attributes()->create([
                    'group' => $groupBlock['group'],
                    'key' => $field['key'],
                    'value' => $field['value'],
                ]);
            }
        }
    }
}
