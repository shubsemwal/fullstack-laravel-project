<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certificate;
use App\Models\Product;
use App\Models\MainCategory;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\Promotion;

class CertificateController extends Controller
{
    public function showCertificates()
    {
        return $this->loadDownloadsPage('certificates');
    }

    public function showManuals(Request $request)
    {
        $manuals = Product::whereNotNull('manual_url')->paginate(12);
        $productsMainCategory = MainCategory::all();
        $productsCategory = ProductCategory::all();

        if ($request->ajax()) {
            return view('partials.manuals', compact('manuals', 'productsCategory', 'productsMainCategory'))->render();
        }

        return $this->loadDownloadsPage('manual', ['manuals' => $manuals, 'productsCategory' => $productsCategory, 'productsMainCategory' => $productsMainCategory]);
    }

    public function showDatasheets(Request $request)
    {
        $datasheets = Product::whereNotNull('datasheet_url')->paginate(12);

        $productsMainCategory = MainCategory::all();
        $productsCategory = ProductCategory::all();

        if ($request->ajax()) {
            return view('partials.datasheets', compact('datasheets', 'productsMainCategory', 'productsCategory'))->render();
        }

        return $this->loadDownloadsPage('datasheet', ['datasheets' => $datasheets, 'productsMainCategory' => $productsMainCategory, 'productsCategory' => $productsCategory]);
    }

    public function getSubcategories($categoryId)
    {
        try {
            $subcategories = ProductCategory::where('main_category_id', $categoryId)->get();
            // $subcategories = ProductCategory::all();
            return response()->json($subcategories);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function showPromotions()
    {
        return $this->loadDownloadsPage('promotion');
    }

    private function loadDownloadsPage($activeTab, $overrideData = [])
    {
        // Default collections
        $certificates = collect();
        $manuals = collect();
        $datasheets = collect();
        $promotions = collect();

        if ($activeTab === 'certificates') {
            $certificates = Certificate::where('category', 'certificate')->latest()->get();
            $licenses = Certificate::where('category', 'license')->latest()->get();
        }

        // Load only if not passed already
        if ($activeTab === 'manual' && empty($overrideData['manuals'])) {
            $manuals = Product::whereNotNull('manual_url')->paginate(12);
        } elseif (!empty($overrideData['manuals'])) {
            $manuals = $overrideData['manuals'];
        }

        if ($activeTab === 'datasheet' && empty($overrideData['datasheets'])) {
            $datasheets = Product::whereNotNull('datasheet_url')->paginate(12);
        } elseif (!empty($overrideData['datasheets'])) {
            $datasheets = $overrideData['datasheets'];
        }

        if ($activeTab === 'promotion') {
            $promotions = Promotion::latest()->get();
        }

        $mainCategories = MainCategory::all();
        $categories = ProductCategory::all();
        $subcategories = ProductSubCategory::all();

        return view('certificates', array_merge($overrideData, compact(
            'activeTab',
            'certificates',
            // 'licenses',
            'manuals',
            'datasheets',
            'promotions',
            'mainCategories',
            'categories',
            'subcategories'
        )));
    }

    public function searchDatasheetProducts(Request $request)
    {
        $query = $request->input('query');

        $products = Product::with(['mainCategories', 'categories', 'subcategories'])
            ->whereNotNull('datasheet_url')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                    ->orWhereHas('mainCategories', function ($q2) use ($query) {
                        $q2->where('name', 'like', '%' . $query . '%');
                    })
                    ->orWhereHas('categories', function ($q2) use ($query) {
                        $q2->where('name', 'like', '%' . $query . '%');
                    })
                    ->orWhereHas('subcategories', function ($q2) use ($query) {
                        $q2->where('name', 'like', '%' . $query . '%');
                    });
            })
            ->paginate(10);

        return view('partials.datasheet-cards', compact('products'));
    }

    public function searchManualProductsByCategory(Request $request)
    {
        try {
            $categoryId = $request->input('category_id');
            $subcategoryId = $request->input('subcategory_id');
            $productName = $request->input('product_name');

            $query = Product::query()
                ->whereNotNull('manual_url')
                ->where('is_active', true);

            if (!empty($categoryId)) {
                $query->whereHas('mainCategoryProducts', function ($q) use ($categoryId) {
                    $q->where('main_category_id', $categoryId);
                });
            }

            if (!empty($subcategoryId)) {
                $query->whereHas('productCategoryProducts', function ($q) use ($subcategoryId) {
                    $q->where('product_category_id', $subcategoryId);
                });
            }

            if (!empty($productName)) {
                $query->where('name', 'like', "%{$productName}%");
            }

            $manuals = $query->paginate(12);
            return view('partials.datasheets', ['datasheets' => $manuals]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong', 'message' => $e->getMessage()], 500);
        }
    }

    public function searchDatasheetProductsByCategory(Request $request)
    {
        try {
            $categoryId = $request->input('category_id');
            $subcategoryId = $request->input('subcategory_id');
            $productName = $request->input('product_name');

            $query = Product::query()
                ->whereNotNull('datasheet_url')
                ->where('is_active', true);

            if (!empty($categoryId)) {
                $query->whereHas('mainCategoryProducts', function ($q) use ($categoryId) {
                    $q->where('main_category_id', $categoryId);
                });
            }

            if (!empty($subcategoryId)) {
                $query->whereHas('productCategoryProducts', function ($q) use ($subcategoryId) {
                    $q->where('product_category_id', $subcategoryId);
                });
            }

            if (!empty($productName)) {
                $query->where('name', 'like', "%{$productName}%");
            }

            $datasheets = $query->paginate(12);
            return view('partials.datasheets', ['datasheets' => $datasheets]);
            if (!empty($categoryId) && empty($subcategoryId) && empty($productName)) {
                $mainCategory = MainCategory::where('id', $categoryId)->firstOrFail();
                $datasheets = Product::whereNotNull('datasheet_url')->whereHas('mainCategories', function ($query) use ($mainCategory) {
                    $query->where('main_categories.id', $mainCategory->id);
                })
                    ->where('is_active', true)
                    ->paginate(12);

                return view('partials.datasheets', ['datasheets' => $datasheets]);
            }

            if (!empty($categoryId) && !empty($subcategoryId) && empty($productName)) {
                $mainCategory = MainCategory::where('id', $categoryId)->firstOrFail();

                $category = ProductCategory::where('id', $subcategoryId)
                    ->where('main_category_id', $mainCategory->id)
                    ->firstOrFail();

                $datasheets = Product::whereNotNull('datasheet_url')
                    ->where('is_active', true)
                    ->whereHas('mainCategories', function ($q) use ($mainCategory) {
                        $q->where('main_categories.id', $mainCategory->id);
                    })
                    ->whereHas('categories', function ($q) use ($category) {
                        $q->where('product_categories.id', $category->id);
                    })
                    ->paginate(12);

                return view('partials.datasheets', ['datasheets' => $datasheets]);
            }

            if (!empty($categoryId) && !empty($subcategoryId) && !empty($productName)) {
                $mainCategory = MainCategory::where('id', $categoryId)->firstOrFail();

                $category = ProductCategory::where('id', $subcategoryId)
                    ->where('main_category_id', $mainCategory->id)
                    ->firstOrFail();

                $datasheets = Product::whereNotNull('datasheet_url')
                    ->where('is_active', true)
                    ->where('name', 'like', "%{$productName}%")
                    ->whereHas('categories', function ($q) use ($category) {
                        $q->where('product_categories.id', $category->id);
                    })
                    ->paginate(12);

                return view('partials.datasheets', ['datasheets' => $datasheets]);
            }

            return response()->json(['error' => 'No matching condition found'], 400);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong', 'message' => $e->getMessage()], 500);
        }
    }

    public function getDatasheetTableByProduct($id)
    {
        $datasheets = Product::where('id', $id)->whereNotNull('datasheet_url')->paginate(50);
        return view('partials.datasheets', compact('datasheets'));
    }

    public function searchManualProducts(Request $request)
    {
        $query = $request->input('query');

        $products = Product::with(['mainCategories', 'categories', 'subcategories'])
            ->whereNotNull('manual_url')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                    ->orWhereHas('mainCategories', function ($q2) use ($query) {
                        $q2->where('name', 'like', '%' . $query . '%');
                    })
                    ->orWhereHas('categories', function ($q2) use ($query) {
                        $q2->where('name', 'like', '%' . $query . '%');
                    })
                    ->orWhereHas('subcategories', function ($q2) use ($query) {
                        $q2->where('name', 'like', '%' . $query . '%');
                    });
            })
            ->paginate(10);

        return view('partials.manual-cards', compact('products'));
    }

    public function getManualTableByProduct($id)
    {
        $manuals = Product::where('id', $id)->whereNotNull('manual_url')->paginate(50);
        return view('partials.manuals', compact('manuals'));
    }
}
