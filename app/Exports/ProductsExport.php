<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Product::with(['mainCategories', 'categories', 'subcategories', 'attributes'])->get();
    }

    public function headings(): array
    {
        return [
            'id',
            'name',
            'short_description',
            'description',
            'manual_url',
            'datasheet_url',
            'image_url',
            'image_urls',
            'image_uploads',
            'seo_title',
            'seo_description',
            'seo_keywords',
            'is_active',
            'main_categories',       // JSON array (names)
            'categories',            // JSON array (names)
            'subcategories',         // JSON array (names)
            'attribute_groups'       // JSON structure (see importer)
        ];
    }

    public function map($product): array
    {
        $main = $product->mainCategories->pluck('name')->implode(', ');
        $cats = $product->categories->pluck('name')->implode(', ');
        $subs = $product->subcategories->pluck('name')->implode(', ');

        // Split images into 2 lists
        $urls = [];
        $uploads = [];
        foreach (($product->images ?? []) as $img) {
            if (!empty($img['url'])) {
                $urls[] = $img['url'];
            }
            if (!empty($img['upload'])) {
                $uploads[] = $img['upload'];
            }
        }

        $flatAttributes = $product->attributes
            ->map(fn ($attr) => "{$attr->group}:{$attr->key}={$attr->value}")
            ->implode('; ');

        return [
            $product->id,
            $product->name,
            $product->short_description,
            $product->description,
            $product->manual_url,
            $product->datasheet_url,
            $product->image_url,
            implode(',', $urls),
            implode(',', $uploads),
            $product->seo_title,
            $product->seo_description,
            $product->seo_keywords,
            (int) $product->is_active,
            $main,
            $cats,
            $subs,
            $flatAttributes,
        ];
    }
}
