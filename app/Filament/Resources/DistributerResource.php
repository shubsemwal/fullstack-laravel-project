<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DistributerResource\Pages;
use App\Filament\Resources\DistributerResource\RelationManagers;
use App\Models\Distributor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Illuminate\Validation\Rule;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\ActionGroup;

class DistributerResource extends Resource
{
    protected static ?string $model = Distributor::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationGroup = 'Admin';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')->required(),
            TextInput::make('email')->email(),
            TextInput::make('grievance_email'),
            Textarea::make('address'),
            TextInput::make('contact'),
            TextInput::make('grievance_contact'),
            Select::make('country')
                ->options(config('countries'))
                ->searchable()
                ->required(),
            FileUpload::make('map_screenshot')
                ->image()
                ->directory('files/3/Map Screenshots'),
            TextInput::make('map_link'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->sortable(),
                TextColumn::make('country')->sortable(),
                TextColumn::make('contact'),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ])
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
            'index' => Pages\ListDistributers::route('/'),
            'create' => Pages\CreateDistributer::route('/create'),
            'edit' => Pages\EditDistributer::route('/{record}/edit'),
        ];
    }
}
