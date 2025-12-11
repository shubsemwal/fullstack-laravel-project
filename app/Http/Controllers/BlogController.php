<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Models\PurchaseInvoice;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use Barryvdh\DomPDF\Facade\Pdf;

class BlogController extends Controller
{
    public function blog()
    {

        $blogs = Blog::where('status', 'published')->latest()->paginate(12);

        return view('blog', compact('blogs'));
    }

    public function blogDetails($slug)
    {

        $blogDetails = Blog::where('slug', $slug)->where('status', 'published')->firstOrFail();

        return view('blog-single', compact('blogDetails'));
    }

    public function download(PurchaseInvoice $invoice)
    {
        $company = Company::with('bankAccounts')->find($invoice->company_id);
        $bank = null;
        if ($invoice->bank_account_id) {
            $bank = $company->bankAccounts()->where('id', $invoice->bank_account_id)->first();
        }
        if (!$bank) {
            $bank = $company->bankAccounts()->where('is_active', true)->first();
        }
        $pdf = Pdf::loadView('invoicePdf', compact('invoice', 'company', 'bank'));
        return $pdf->download('PI_' . $invoice->invoice_number . '.pdf');
    }

    public function viewInvoice(PurchaseInvoice $invoice)
    {
        $company = Company::with('bankAccounts')->find($invoice->company_id);
        $bank = null;
        if ($invoice->bank_account_id) {
            $bank = $company->bankAccounts()->where('id', $invoice->bank_account_id)->first();
        }
        if (!$bank) {
            $bank = $company->bankAccounts()->where('is_active', true)->first();
        }
        // return view('invoicePdf', compact('invoice', 'company', 'bank'));
        $pdf = Pdf::loadView('invoicePdf', compact('invoice', 'company', 'bank'));
        return $pdf->stream('PI_' . $invoice->invoice_number . '.pdf');
    }

    public function gallery()
    {
        $userId = 3;
        $folderPath = "files/{$userId}/gallery-dump";

        // Sabhi files le lo
        $allFiles = Storage::disk('public')->files($folderPath);

        // URL me convert karo
        $allFiles = array_map(function ($file) {
            return asset('storage/' . $file);
        }, $allFiles);

        // Pagination setup
        $perPage = 20;
        $page = request()->get('page', 1);
        $offset = ($page - 1) * $perPage;

        $files = new LengthAwarePaginator(
            array_slice($allFiles, $offset, $perPage),
            count($allFiles),
            $perPage,
            $page
        );

        // Agar AJAX request hai to sirf HTML partial return karo
        if (request()->ajax()) {
            return view('partials.gallery-items', compact('files'))->render();
        }

        return view('gallery', compact('files'));
    }
}
