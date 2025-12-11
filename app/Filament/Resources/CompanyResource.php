<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyResource\Pages;
use App\Filament\Resources\CompanyResource\RelationManagers;
use App\Models\Company;
use Filament\Forms;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $navigationGroup = 'Admin';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Company Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('prefix')
                    ->required()
                    ->maxLength(10)
                    ->unique(ignoreRecord: true),

                Textarea::make('office_address')
                    ->label('Office Address')
                    ->nullable(),

                \Filament\Forms\Components\Repeater::make('bank_accounts')
                    ->label('Bank Accounts')
                    ->relationship(null) // Not a direct relationship, handled in CreateCompany
                    ->schema([
                        TextInput::make('bank_name')->label('Bank Name')->required(),
                        TextInput::make('branch_name')->label('Branch Name')->nullable(),
                        TextInput::make('account_number')->label('Account Number')->required(),
                        TextInput::make('ifsc_code')->label('IFSC Code')->nullable(),
                        \Filament\Forms\Components\FileUpload::make('upi_qr_code')
                            ->label('UPI QR Code')
                            ->image()
                            ->directory('bank-qr-codes')
                            ->nullable(),
                        \Filament\Forms\Components\Toggle::make('is_active')->label('Active')->default(true),
                    ])
                    ->createItemButtonLabel('Add Account')
                    ->columnSpanFull()
                    ->minItems(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('prefix')->sortable(),
                TextColumn::make('office_address')->limit(40),
                TextColumn::make('created_at')->dateTime(),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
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
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }
}
