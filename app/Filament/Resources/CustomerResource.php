<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Rules\ValidGst;
use Filament\Forms\Components\{Section, TextInput, Select, Textarea, Repeater, FileUpload, DatePicker, Actions, View, Checkbox};
use App\Filament\Resources\CustomerResource\RelationManagers;
use App\Forms\Schemas\CustomerForm;
use App\Models\Customer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Admin';

    public static function form(Form $form): Form
    {
        return $form
            ->schema(CustomerForm::schema());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('contact_person_name')
                    ->searchable()
                    ->sortable()
                    ->label('Contact Person Name'),

                Tables\Columns\TextColumn::make('contact_person_email')
                    ->searchable()
                    ->sortable()
                    ->label('Contact Person Email'),

                Tables\Columns\TextColumn::make('client_company_name')
                    ->searchable()
                    ->sortable()
                    ->label('Client Company Name'),

                Tables\Columns\TextColumn::make('client_company_phone')
                    ->searchable()
                    ->sortable()
                    ->label('Client Company Phone'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active')
                    ->onColor('success')
                    ->offColor('danger')
                    ->sortable(),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}
