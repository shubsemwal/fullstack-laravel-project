<?php

namespace App\Filament\Resources\PurchaseInvoiceResource\Pages;

use App\Filament\Resources\PurchaseInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\Action;
use App\Models\Company;
use Barryvdh\DomPDF\Facade\Pdf;

class EditPurchaseInvoice extends EditRecord
{
    protected static string $resource = PurchaseInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_pdf')
                ->label('Download Invoice PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->action(function () {
                    $invoice = $this->record;
                    $company = Company::with('bankAccounts')->find($invoice->company_id);
                    $bank = null;
                    if ($invoice->bank_account_id) {
                        $bank = $company->bankAccounts()->where('id', $invoice->bank_account_id)->first();
                    }
                    if (!$bank) {
                        $bank = $company->bankAccounts()->where('is_active', true)->first();
                    }
                    $pdf = Pdf::loadView('invoicePdf', compact('invoice', 'company', 'bank'));
                    return response()->streamDownload(function () use ($pdf) {
                        echo $pdf->output();
                    }, 'PI_' . $invoice->invoice_number . '.pdf');
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
