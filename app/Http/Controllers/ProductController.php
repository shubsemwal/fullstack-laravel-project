<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\Product;
use App\Models\MainCategory;
use App\Models\Lead;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function showBySubcategory(Request $request, $mainCategorySlug, $categorySlug, $subcategorySlug)
    {
        $mainCategory = MainCategory::where('slug', $mainCategorySlug)->firstOrFail();

        $category = ProductCategory::where('slug', $categorySlug)
            ->where('main_category_id', $mainCategory->id)
            ->firstOrFail();

        $subcategory = ProductSubCategory::where('slug', $subcategorySlug)
            ->where('product_category_id', $category->id)
            ->firstOrFail();

        $products = Product::whereHas('subcategories', function ($query) use ($subcategory) {
            $query->where('product_sub_categories.id', $subcategory->id);
        })
            ->where('is_active', true)
            ->paginate(12);

        if ($request->ajax()) {
            return view('partials.product-cards', compact('products'));
        }

        return view('products.by-subcategory', compact('mainCategory', 'category', 'subcategory', 'products'));
    }

    public function showByCategory(Request $request, $mainCategorySlug, $categorySlug)
    {
        $mainCategory = MainCategory::where('slug', $mainCategorySlug)->firstOrFail();

        $category = ProductCategory::where('slug', $categorySlug)
            ->where('main_category_id', $mainCategory->id)
            ->firstOrFail();

        $products = Product::where('is_active', true)
            ->whereHas('categories', function ($q) use ($category) {
                $q->where('product_categories.id', $category->id);
            })
            ->paginate(12);

        if ($request->ajax()) {
            return view('partials.product-cards', compact('products'));
        }

        return view('products.by-category', compact('mainCategory', 'category', 'products'));
    }


    public function showByMainCategory(Request $request, $mainCategory)
    {
        $mainCategory = MainCategory::where('slug', $mainCategory)->firstOrFail();
        $products = Product::whereHas('mainCategories', function ($query) use ($mainCategory) {
            $query->where('main_categories.id', $mainCategory->id);
        })
            ->where('is_active', true)
            ->paginate(12);

        if ($request->ajax()) {
            return view('partials.product-cards', compact('products'))->render();
        }

        return view('products.by-main-category', compact('mainCategory', 'products'));
    }

    public function showAllProducts(Request $request)
    {
        $products = Product::where('is_active', true)->paginate(12);
        if ($request->ajax()) {
            return view('partials.product-cards', compact('products'))->render();
        }

        return view('products.show-all-products', compact('products'));
    }


    public function productDetalils($slug)
    {
        $product = Product::where('slug', $slug)
            ->with('attributes')
            ->firstOrFail();

        return view('products.product-details', compact('product'));
    }

    public function search(Request $request)
    {
        $searchQuery = $request->input('search');

        $products = Product::with(['mainCategories', 'categories', 'subcategories'])
            ->where('is_active', 1)
            ->where(function ($query) use ($searchQuery) {
                $query->where('name', 'like', "%{$searchQuery}%")
                    ->orWhere('slug', 'like', "%{$searchQuery}%")
                    ->orWhereHas('mainCategories', function ($q) use ($searchQuery) {
                        $q->where('name', 'like', "%{$searchQuery}%");
                    })
                    ->orWhereHas('categories', function ($q) use ($searchQuery) {
                        $q->where('name', 'like', "%{$searchQuery}%");
                    })
                    ->orWhereHas('subcategories', function ($q) use ($searchQuery) {
                        $q->where('name', 'like', "%{$searchQuery}%");
                    });
            })
            ->paginate(12);

        if ($request->ajax()) {
            return view('partials.product-search-suggestions', compact('products'))->render();
        }

        return view('products.search-products', compact('products'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'message' => 'nullable|string',
            'type' => 'nullable|string',
            'country' => 'nullable|string',
            'g-recaptcha-response' => 'required',
        ]);

        // Verify reCAPTCHA with Google
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha_v2.secretKey'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $data = $response->json();

        if (!isset($data['success']) || !$data['success']) {
            return back()->withErrors(['captcha' => 'Captcha verification failed. Please try again.'])->withInput();
        }

        // Get user's IP address
        $ip = $request->ip();
        // $ip = '38.137.58.255';
        $ipInfo = null;

        // Fetch IP-based geo-location data
        try {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                // IPv4
                $ipResponse = Http::timeout(4)->get("https://api.iping.cc/v1/query?ip=$ip&language=en");
                $ipInfo = $ipResponse->json('data');
            } elseif (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
                // IPv6
                $ipResponse = Http::timeout(4)->get("https://ip.ddnspod.com/geoip/$ip");
                $ipInfo = $ipResponse->json();
            } else {
                Log::warning("Invalid IP address: $ip");
                $ipInfo = null;
            }
            // $ipResponse = Http::timeout(4)->get("https://api.iping.cc/v1/query?ip=$ip&language=en");
            // $ipInfo = $ipResponse->json('data');
        } catch (\Exception $e) {
            Log::error('IP lookup failed: ' . $e->getMessage());
        }

        Lead::create([
            'first_name'  => $request->input('first_name'),
            'last_name'   => $request->input('last_name'),
            'email'       => $request->input('email'),
            'phone'       => $request->input('phone'),
            'message'     => $request->input('message'),
            'type'        => $request->input('type'),
            'country'     => $request->input('country'),
            'ip_address'  => $ip,
            'ip_info'     => $ipInfo,
        ]);

        return back()->with('success', 'Message sent successfully!');
    }
}
