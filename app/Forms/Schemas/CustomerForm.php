<?php

namespace App\Forms\Schemas;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use App\Rules\ValidGst;

class CustomerForm
{
    public static function schema(): array
    {
        return [
            Section::make('Customer Information')->schema([
                TextInput::make('contact_person_name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('contact_person_email')
                    ->email()
                    ->maxLength(255),

                TextInput::make('contact_person_phone')
                    ->tel()
                    ->required()
                    ->maxLength(20)
                    ->rule(function ($get) {
                        return function ($attribute, $value, $fail) use ($get) {
                            $query = \App\Models\Customer::where('contact_person_phone', $value);
                            if ($get('id')) {
                                $query->where('id', '!=', $get('id'));
                            }
                            $matches = $query->pluck('contact_person_name')->toArray();
                            if (count($matches)) {
                                $fail('Existing customer(s) with this phone: ' . implode(', ', $matches));
                            }
                        };
                    }),

                TextInput::make('client_company_name')
                    ->maxLength(255),

                TextInput::make('client_company_phone')
                    ->tel()
                    ->maxLength(20)
                    ->rule(function ($get) {
                        return function ($attribute, $value, $fail) use ($get) {
                            $query = \App\Models\Customer::where('client_company_phone', $value);
                            if ($get('id')) {
                                $query->where('id', '!=', $get('id'));
                            }
                            $matches = $query->pluck('contact_person_name')->toArray();
                            if (count($matches)) {
                                $fail('Existing customer(s) with this company phone: ' . implode(', ', $matches));
                            }
                        };
                    }),

                TextInput::make('company_email')
                    ->email()
                    ->maxLength(255)
                    ->rule(function ($get) {
                        return function ($attribute, $value, $fail) use ($get) {
                            $query = \App\Models\Customer::where('company_email', $value);
                            if ($get('id')) {
                                $query->where('id', '!=', $get('id'));
                            }
                            $matches = $query->pluck('contact_person_name')->toArray();
                            if (count($matches)) {
                                $fail('Existing customer(s) with this email: ' . implode(', ', $matches));
                            }
                        };
                    }),

                Textarea::make('billing_address')
                    ->maxLength(1000),

                Textarea::make('shipping_address')
                    ->maxLength(1000),

                TextInput::make('company_gst')
                    ->maxLength(15)
                    ->rules([new ValidGst()]),
            ])->columns(2),
        ];
    }
}
