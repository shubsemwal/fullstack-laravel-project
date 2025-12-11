<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\Product;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions\CreateAction;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    public function mount(): void
    {
        parent::mount();

        $duplicateId = request()->query('duplicate');

        if ($duplicateId) {
            $original = Product::with([
                'mainCategories',
                'categories',
                'subcategories',
                'attributes', 
            ])->find($duplicateId);

            if ($original) {
                $groupedAttributes = $original->attributes
                    ->groupBy('group')
                    ->map(function ($group) {
                        return [
                            'group' => $group->first()->group,
                            'fields' => $group->map(function ($item) {
                                return [
                                    'key' => $item->key,
                                    'value' => $item->value,
                                ];
                            })->toArray(),
                        ];
                    })->values()->toArray();

                $this->form->fill([
                    'mainCategories'     => $original->mainCategories->pluck('id')->toArray(),
                    'categories'         => $original->categories->pluck('id')->toArray(),
                    'subcategories'      => $original->subcategories->pluck('id')->toArray(),
                    'name'               => $original->name . ' (Copy)',
                    'short_description'  => $original->short_description,
                    'description'        => $original->description,
                    'hardware_info'      => $original->hardware_info,
                    'manual_url'         => $original->manual_url,
                    'datasheet_url'      => $original->datasheet_url,
                    'images'             => $original->images,
                    'seo_title'          => $original->seo_title,
                    'seo_description'    => $original->seo_description,
                    'seo_keywords'       => $original->seo_keywords,
                    'is_active'          => $original->is_active,
                    'attributeGroups'    => $groupedAttributes,
                ]);
            }
        }
    }


    protected function afterCreate(): void
    {
        $attributeGroups = $this->form->getState()['attributeGroups'] ?? [];

        foreach ($attributeGroups as $groupBlock) {
            foreach ($groupBlock['fields'] as $field) {
                $this->record->attributes()->create([
                    'group' => $groupBlock['group'],
                    'key'   => $field['key'],
                    'value' => $field['value'],
                ]);
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make('createTop')
                ->label('Create')
                ->action('create') // runs the form submission
                ->color('primary'),
        ];
    }
}
