<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\MainCategory;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\ProductAttribute;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;

class ProductsImport implements
    OnEachRow,
    WithHeadingRow,
    WithChunkReading,
    SkipsEmptyRows,
    SkipsOnError
{
    use Importable;
    use SkipsErrors;
    use RemembersRowNumber;

    public function chunkSize(): int
    {
        // Tune for your memory/time constraints
        return 500;
    }

    // public function onRow(Row $row): void
    // {
    //     $data = $row->toArray();

    //     // Basic normalization
    //     $data = array_map(fn ($v) => is_string($v) ? trim($v) : $v, $data);
    //     $id = Arr::get($data, 'id');

    //     // Optional manual validation example (expand as needed)
    //     Validator::make($data, [
    //         'name' => ['required', 'string', 'max:255'],
    //     ])->validate();

    //     DB::transaction(function () use ($data, $id) {
    //         // Upsert the base product by id if present, otherwise by name
    //         $product = $id
    //             ? Product::firstOrNew(['id' => $id])
    //             : Product::firstOrNew(['name' => $data['name'] ?? null]);

    //         // Fill simple scalar fields
    //         $product->name = Arr::get($data, 'name');
    //         $product->short_description = Arr::get($data, 'short_description');
    //         $product->description = Arr::get($data, 'description');
    //         $product->manual_url = Arr::get($data, 'manual_url');
    //         $product->datasheet_url = Arr::get($data, 'datasheet_url');
    //         $product->image_url = Arr::get($data, 'image_url');
    //         $product->seo_title = Arr::get($data, 'seo_title');
    //         $product->seo_description = Arr::get($data, 'seo_description');
    //         $product->seo_keywords = Arr::get($data, 'seo_keywords');
    //         $product->is_active = (bool) Arr::get($data, 'is_active', 0);

    //         // Rebuild images JSON from image_urls and image_uploads (comma-separated)
    //         $urlList = self::csvToArray(Arr::get($data, 'image_urls'));
    //         $uploadList = self::csvToArray(Arr::get($data, 'image_uploads'));

    //         $images = [];
    //         foreach ($urlList as $u) {
    //             $images[] = ['url' => $u];
    //         }
    //         foreach ($uploadList as $u) {
    //             $images[] = ['upload' => $u];
    //         }
    //         $product->images = $images;

    //         $product->save();
    //         // Sync relationships by names (comma-separated lists)
    //         self::syncByNames($product, 'mainCategories', MainCategory::class, Arr::get($data, 'main_categories'));
    //         self::syncByNames($product, 'categories', Category::class, Arr::get($data, 'categories'));
    //         self::syncByNames($product, 'subcategories', Subcategory::class, Arr::get($data, 'subcategories'));
            
    //         // Parse flat attribute string: "Group:Key=Value; Group2:Key2=Value2"
    //         self::syncFlatAttributes($product, Arr::get($data, 'attribute_groups'));
    //     });
    // }

    public function onRow(Row $row): void
{
    $data = $row->toArray();

    // Basic normalization
    $data = array_map(fn ($v) => is_string($v) ? trim($v) : $v, $data);
    $id = \Illuminate\Support\Arr::get($data, 'id');

    try {
        // Optional manual validation example (expand as needed)
        \Illuminate\Support\Facades\Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
        ])->validate();

        \Illuminate\Support\Facades\DB::transaction(function () use ($data, $id) {
            // Upsert the base product by id if present, otherwise by name
            $product = $id
                ? Product::firstOrNew(['id' => $id])
                : Product::firstOrNew(['name' => $data['name'] ?? null]);

            // Fill simple scalar fields
            $product->name = \Illuminate\Support\Arr::get($data, 'name');
            $product->short_description = \Illuminate\Support\Arr::get($data, 'short_description');
            $product->description = \Illuminate\Support\Arr::get($data, 'description');
            $product->manual_url = \Illuminate\Support\Arr::get($data, 'manual_url');
            $product->datasheet_url = \Illuminate\Support\Arr::get($data, 'datasheet_url');
            $product->image_url = \Illuminate\Support\Arr::get($data, 'image_url');
            $product->seo_title = \Illuminate\Support\Arr::get($data, 'seo_title');
            $product->seo_description = \Illuminate\Support\Arr::get($data, 'seo_description');
            $product->seo_keywords = \Illuminate\Support\Arr::get($data, 'seo_keywords');
            $product->is_active = (bool) \Illuminate\Support\Arr::get($data, 'is_active', 0);

            // Rebuild images JSON from image_urls and image_uploads (comma-separated)
            $urlList = self::csvToArray(\Illuminate\Support\Arr::get($data, 'image_urls'));
            $uploadList = self::csvToArray(\Illuminate\Support\Arr::get($data, 'image_uploads'));

            $images = [];
            foreach ($urlList as $u) {
                $images[] = ['url' => $u];
            }
            foreach ($uploadList as $u) {
                $images[] = ['upload' => $u];
            }
            $product->images = $images;

            $product->save();

            // Sync relationships by names (comma-separated lists)
            self::syncByNames($product, 'mainCategories', MainCategory::class, \Illuminate\Support\Arr::get($data, 'main_categories'));
            self::syncByNames($product, 'categories', ProductCategory::class, \Illuminate\Support\Arr::get($data, 'categories'));
            self::syncByNames($product, 'subcategories', ProductSubCategory::class, \Illuminate\Support\Arr::get($data, 'subcategories'));

            // Parse flat attribute string: "Group:Key=Value; Group2:Key2=Value2"
            self::syncFlatAttributes($product, \Illuminate\Support\Arr::get($data, 'attribute_groups'));
        });
    } catch (\Throwable $e) {
        \Log::error('Product import failed', [
            'row' => $row->getIndex(),
            'data' => $data,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
    }
}

    protected static function csvToArray(?string $value): array
    {
        if (!$value) return [];
        return collect(explode(',', $value))
            ->map(fn ($v) => trim($v))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    protected static function namesToIds(string $modelClass, ?string $csv): array
    {
        if (!$csv) return [];
        $names = self::csvToArray($csv);

        // findOrCreate each by name
        return collect($names)->map(function ($name) use ($modelClass) {
            $m = $modelClass::firstOrCreate(['name' => $name]);
            return $m->getKey();
        })->all();
    }

    protected static function syncByNames(Product $product, string $relation, string $modelClass, ?string $csv): void
    {
        $ids = self::namesToIds($modelClass, $csv);
        if (method_exists($product, $relation)) {
            $product->{$relation}()->sync($ids);
        }
    }

    protected static function syncFlatAttributes(Product $product, ?string $flat): void
    {
        $parsed = collect(explode(';', (string) $flat))
            ->map(fn ($pair) => trim($pair))
            ->filter()
            ->map(function ($triple) {
                $groupAndRest = explode(':', $triple, 2);
                if (count($groupAndRest) < 2) return null;

                [$group, $rest] = $groupAndRest;
                $keyAndVal = explode('=', $rest, 2);
                if (count($keyAndVal) < 2) return null;

                [$key, $value] = $keyAndVal;

                return [
                    'group' => trim($group),
                    'key' => trim($key),
                    'value' => trim($value),
                ];
            })
            ->filter()
            ->values();

        $now = now();
        $rows = $parsed->map(fn ($a) => [
            'product_id' => $product->getKey(),
            'group' => $a['group'],
            'key' => $a['key'],
            'value' => $a['value'],
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        if (!empty($rows)) {
            try {
                ProductAttribute::upsert(
                    $rows,
                    ['product_id', 'group', 'key'],
                    ['value', 'updated_at']
                );
            } catch (\Exception $e) {
                \Log::error('ProductAttribute upsert failed: ' . $e->getMessage(), ['rows' => $rows]);
            }
        } else {
            ProductAttribute::where('product_id', $product->getKey())->delete();
        }
    }
}
