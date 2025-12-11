<?php

namespace App\Filament\Resources;

use App\Models\Customer;
use App\Models\PurchaseInvoice;
use App\Rules\ValidGst;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Form;
use Filament\Pages\Actions\ButtonAction;
use App\Forms\Schemas\CustomerForm;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Facades\Filament;
use Filament\Tables\Table;
use App\Filament\Resources\PurchaseInvoiceResource\Pages;
use App\Models\Company;
use Filament\Forms\Components\{Section, TextInput, Select, Textarea, Repeater, FileUpload, DatePicker, Actions, View, Checkbox};
use Mohamedsabil83\FilamentFormsTinyeditor\Components\TinyEditor as ComponentsTinyEditor;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\Fieldset;

class PurchaseInvoiceResource extends Resource
{
    protected static ?string $model = PurchaseInvoice::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Leads';

    public static function getEloquentQuery(): Builder
    {
        $user = filament()->auth()->user();

        $hasViewAny = $user->can('view_any_purchase::invoice');
        $hasViewOwn = $user->can('view_own_purchase::invoice');

        if ($hasViewAny && $hasViewOwn) {
            return parent::getEloquentQuery();
        }

        if ($hasViewOwn && !$hasViewAny) {
            return parent::getEloquentQuery()->where('created_by', $user->id);
        }

        return parent::getEloquentQuery()->whereRaw('1=0');
    }



    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('company_id')
                ->label('Company Name')
                ->options(Company::pluck('name', 'id'))
                ->default(fn($record) => $record?->company_id)
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    if ($state) {
                        $company = Company::find($state);

                        if ($company) {
                            $financialYear = PurchaseInvoice::getFinancialYear();
                            $fullPrefix = "{$company->prefix}/{$financialYear}";

                            $last = PurchaseInvoice::where('prefix', $fullPrefix)
                                ->latest('id')
                                ->first();

                            $next = 1;
                            if ($last) {
                                $next = intval($last->invoice_number) + 1;
                            }

                            $set('prefix', $fullPrefix);
                            $set('invoice_number', "$next");
                            // Reset bank_account_id when company changes
                            $set('bank_account_id', null);
                        }
                    }
                })
                ->searchable()
                ->required(),

            Select::make('bank_account_id')
                ->label('Bank Account')
                ->options(function (callable $get) {
                    $companyId = $get('company_id');
                    if (!$companyId) return [];
                    return \App\Models\BankAccount::where('company_id', $companyId)
                        ->where('is_active', true)
                        ->get()
                        ->mapWithKeys(fn($b) => [
                            $b->id => $b->bank_name . ' - ' . $b->account_number
                        ]);
                })
                ->searchable()
                ->required()
                ->reactive(),

            Section::make('Employee Details')->schema([
                TextInput::make('employee_name')
                    ->label('Employee Name')
                    ->default(fn() => filament()->auth()->user()?->name),
                TextInput::make('employee_phone')
                    ->label('Employee Phone')
                    ->default(fn() => filament()->auth()->user()?->phone),
            ])->columns(2)
                ->collapsible()
                ->collapsed(),

            Section::make('Invoice Details')
                ->headerActions([
                    Action::make('create_customer')->label('Create New Customer')
                        ->icon('heroicon-o-plus')
                        ->color('primary')
                        ->modalHeading('Add New Customer')
                        ->modalWidth('5xl')
                        ->form(CustomerForm::schema())
                        ->action(function (array $data, callable $set) {
                            $customer = \App\Models\Customer::create($data);
                            $set('customer_id', $customer->id);
                            // Set all related fields as if customer was selected manually
                            $set('company_name', $customer->client_company_name);
                            $set('company_phone', $customer->client_company_phone);
                            $set('company_email', $customer->company_email);
                            $set('billing_address', $customer->billing_address);
                            $set('shipping_address', $customer->shipping_address);
                            $set('company_gst', $customer->company_gst);
                        })->visible(fn() => filament()->auth()->user()?->can('create', \App\Models\Customer::class)),
                ])
                ->schema([
                    Hidden::make('prefix')
                        ->label('Prefix')
                        ->disabled()
                        ->dehydrated()
                        ->required(),

                    Hidden::make('invoice_number')
                        ->label('Invoice Number')
                        ->disabled()
                        ->dehydrated()
                        ->required(),

                    Select::make('customer_id')
                        ->label('Select Customer')
                        ->searchable()
                        ->options(function () {
                            return Customer::query()
                                ->get()
                                ->mapWithKeys(function ($customer) {
                                    return [
                                        $customer->id => "{$customer->contact_person_name} - {$customer->client_company_name} ({$customer->contact_person_phone})"
                                    ];
                                });
                        })
                        ->getSearchResultsUsing(function (string $search) {
                            return Customer::query()
                                ->where('contact_person_name', 'like', "%{$search}%")
                                ->orWhere('client_company_name', 'like', "%{$search}%")
                                ->orWhere('contact_person_phone', 'like', "%{$search}%")
                                ->limit(10)
                                ->get()
                                ->mapWithKeys(function ($customer) {
                                    return [
                                        //  dd($customer->id),
                                        $customer->id => "{$customer->contact_person_name} - {$customer->client_company_name} ({$customer->contact_person_phone})"
                                    ];
                                });
                        })
                        ->live(debounce: 500)
                        ->afterStateUpdated(function ($state, $set) {
                            if ($state) {
                                $customer = Customer::find($state);
                                if ($customer) {
                                    $set('company_name', $customer->client_company_name);
                                    $set('company_phone', $customer->client_company_phone);
                                    $set('company_email', $customer->company_email);
                                    $set('billing_address', $customer->billing_address);
                                    $set('shipping_address', $customer->shipping_address);
                                    $set('company_gst', $customer->company_gst);
                                }
                            }
                        }),


                    TextInput::make('company_name')->label('Client Company Name'),
                    TextInput::make('company_phone')->label('Client Company Phone'),
                    DatePicker::make('invoice_date')->required()->default(now()),

                    Fieldset::make('')
                        ->schema([
                            TextInput::make('billing_address')
                                ->reactive()
                                ->afterStateUpdated(function ($set, $get, $state) {
                                    if ($get('same_as_billing')) {
                                        $set('shipping_address', $state);
                                    }
                                }),
                            TextInput::make('shipping_address')
                                ->label('Shipping Address'),

                            Checkbox::make('same_as_billing')
                                ->label('Same as billing address')
                                ->id("sameAsBilling")
                                ->live(debounce: 0)
                                ->afterStateUpdated(function ($set, $get, $state) {
                                    if ($state) {
                                        $set('shipping_address', $get('billing_address'));
                                    }
                                }),
                        ])
                        ->columns(2),

                    TextInput::make('company_email'),
                    TextInput::make('company_gst')->label('Company GST'),
                ])->columns(2),

            Section::make('Invoice Items')->schema([
                Repeater::make('purchase_invoice_items')
                    ->relationship('purchaseInvoiceItems')
                    ->schema([
                        Select::make('product_id')
                            ->label('Product')
                            ->required()
                            ->searchable()
                            ->getSearchResultsUsing(function (string $search) {
                                return \App\Models\Product::query()
                                    ->where('name', 'like', "%{$search}%")
                                    ->orWhereHas(
                                        'mainCategories',
                                        fn(Builder $query) =>
                                        $query->where('name', 'like', "%{$search}%")
                                    )
                                    ->orWhereHas(
                                        'categories',
                                        fn(Builder $query) =>
                                        $query->where('name', 'like', "%{$search}%")
                                    )
                                    ->orWhereHas(
                                        'subcategories',
                                        fn(Builder $query) =>
                                        $query->where('name', 'like', "%{$search}%")
                                    )
                                    ->limit(20)
                                    ->pluck('name', 'id');
                            })
                            ->getOptionLabelUsing(
                                fn($value): ?string =>
                                \App\Models\Product::find($value)?->name
                            ),

                        Select::make('unit')
                            ->label('Unit')
                            ->options([
                                'pcs' => 'Pcs',
                                'set' => 'Set',
                                'box' => 'Box',
                                'pack' => 'Pack',
                                'bundle' => 'Bundle',
                                'pair' => 'Pair',
                                'mm' => 'Millimeter',
                                'cm' => 'Centimeter',
                                'meter' => 'Meter',
                                'inch' => 'Inch',
                                'foot' => 'Foot',
                                'mg' => 'Milligram',
                                'g' => 'Gram',
                                'kg' => 'Kilogram',
                                'ml' => 'Milliliter',
                                'liter' => 'Liter',
                                'roll' => 'Film Roll',
                                'lens' => 'Lens',
                                'camera' => 'Camera Unit',
                                'sensor' => 'Sensor Unit',
                                'module' => 'Optical Module',
                                'mount' => 'Mount Adapter',
                                'chip' => 'Sensor Chip',
                                'unit' => 'Unit',
                            ])
                            ->default('Pcs')
                            ->searchable()
                            ->required(),

                        TextInput::make('quantity')
                            ->numeric()
                            ->required(),

                        TextInput::make('unit_rate')
                            ->numeric()
                            ->required(),

                        TextInput::make('amount')
                            ->numeric()
                            ->prefix('₹')
                            ->disabled()
                            ->dehydrated(true),

                        ComponentsTinyEditor::make('product_notes')
                            ->label('Product Notes')
                            ->columnSpanFull(),
                    ])
                    ->columns(5)
                    ->addActionLabel('Add Product')
                    ->defaultItems(1),

            ]),

            Fieldset::make('Other Charges & Terms')
                ->schema([
                    TextInput::make('courier_charge')
                        ->numeric()
                        ->required()
                        ->extraAttributes([
                            'id' => 'courier_charge',
                            'x-on:input' => 'calculateAmount()'
                        ]),

                    TextInput::make('tax_percentage')
                        ->numeric()
                        ->required()
                        ->default('18')
                        ->label('Tax (%)')
                        ->extraAttributes([
                            'id' => 'tax_percentage',
                            'x-on:input' => 'calculateAmount()'
                        ]),

                    Checkbox::make('exempt_tax_on_courier')
                        ->label('Exempt Tax on Courier')
                        ->extraAttributes([
                            'id' => 'exempt_tax_on_courier',
                            'x-on:change' => 'calculateAmount()'
                        ]),

                    TextInput::make('courier_comments')
                        ->label('Courier Comments')
                        ->placeholder('Add any comments about courier charges')
                        ->extraAttributes([
                            'id' => 'courier_comments'
                        ]),
                ])
                ->columns(2),



            Section::make('Total Calculation')->schema([
                TextInput::make('total_before_tax')
                    ->numeric()
                    ->required()
                    ->label('Subtotal (Rs)')
                    ->disabled()
                    ->dehydrated(true)
                    ->extraAttributes([
                        'id' => 'total_before_tax'
                    ]),

                TextInput::make('tax_amount')
                    ->numeric()
                    ->required()
                    ->label('Tax Amount (Rs)')
                    ->disabled()
                    ->dehydrated(true)
                    ->extraAttributes([
                        'id' => 'tax_amount'
                    ]),

                TextInput::make('total_after_tax')
                    ->numeric()
                    ->required()
                    ->label('Total Amount (Rs)')
                    ->disabled()
                    ->dehydrated(true)
                    ->extraAttributes([
                        'id' => 'total_after_tax'
                    ]),
            ])->columns(3),

            ComponentsTinyEditor::make('term_and_conditions')
                ->label('Terms and Conditions')
                ->default(<<<HTML
                    <h2>TERMS & CONDITIONS FOR SUPPLY:</h2>
                    <ol>
                        <li>Transportation or Courier Extra.  Unloading is in customer scope.</li>
                        <li>Payment Terms :- 100% Advance along with P.O.</li>
                        <li>Delivery Time :- Ready Stock</li>
                        <li>Validity: - offer is valid for 15 days from the date of issue of this offer.</li>
                        <li>Any physical or manufacturing defect should be reported within 24 hours of delivery of the product.</li>
                        <li>All the expenses regarding inspection will be in your account.</li>
                        <li>Dongle is as per COFE Standard parameter & standard accessories</li>
                        <li>Our offer is for supply of above item only. </li>
                        <li>Subject to jurisdiction of Delhi</li>
                    </ol>
                    <p>Thanking your and assuring you of our best services at all times</p>
                    <p>Hope you will find our offer competitive and in line with your requirement. If you have any further clarification, please do not hesitate to contact us.</p>
                HTML)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('invoice_full_number')
                    ->label('Invoice No.')
                    ->sortable(query: function ($query, $direction) {
                        // Enable sorting by prefix + invoice_number
                        $query->orderByRaw("CONCAT(prefix, invoice_number) {$direction}");
                    })
                    ->searchable(query: function ($query, $search) {
                        // Enable searching across both columns
                        $query->whereRaw("CONCAT(prefix, invoice_number) LIKE ?", ["%{$search}%"]);
                    })
                    ->getStateUsing(fn($record) => "{$record->prefix}-{$record->invoice_number}"),
                Tables\Columns\TextColumn::make('invoice_date')->sortable()->date(),
                Tables\Columns\TextColumn::make('customer.client_company_name')->label('Customer')->sortable()->searchable()->formatStateUsing(function ($state, $record) {
                    return $state ?: $record->contact_person_name;
                }),
                Tables\Columns\TextColumn::make('payment_status_1')
                    ->getStateUsing(fn($record) => match ($record->payment_status) {
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'partial_paid' => 'Partial Paid',
                        'cancelled' => 'Cancelled',
                        default => ucfirst($record->payment_status),
                    })
                    ->badge()
                    ->colors([
                        'warning' => 'Pending',
                        'success' => 'Paid',
                        'info'    => 'Partial Paid',
                        'danger'  => 'Cancelled',
                    ])
                    ->label('Status'),
                Tables\Columns\SelectColumn::make('payment_status')
                    ->label('Payment Status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'partial_paid' => 'Partial Paid',
                        'cancelled' => 'Cancelled',
                    ])
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_after_tax'),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('company_id')
                    ->label('Company')
                    ->options(\App\Models\Company::all()->pluck('name', 'id')->toArray()),
                Tables\Filters\SelectFilter::make('invoice_date')
                    ->label('Invoice Date')
                    ->form([DatePicker::make('date')]),
            ])
            ->actions([
                // Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('view_pdf')
                    ->label('View PDF')
                    ->url(fn($record) => route('invoices.view', $record))
                    ->openUrlInNewTab()
                    ->color('gray'),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPurchaseInvoices::route('/'),
            'create' => Pages\CreatePurchaseInvoice::route('/create'),
            'edit' => Pages\EditPurchaseInvoice::route('/{record}/edit'),
        ];
    }
}
