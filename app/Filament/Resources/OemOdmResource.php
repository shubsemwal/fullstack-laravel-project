<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OemOdmResource\Pages;
use App\Filament\Resources\OemOdmResource\RelationManagers;
use App\Models\Lead;
use App\Models\OemOdm;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OemOdmResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';
    protected static ?string $modelLabel = 'OEM & ODM Lead';
    protected static ?string $navigationGroup = 'Leads';
    // protected static ?string $pluralModelLabel = 'OEM & ODM Leads';
    // protected static ?string $slug = 'oem-odm-leads';
    public static function getNavigationLabel(): string
    {
        return 'OEM & ODM';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('first_name')->label('Name')->disabled(),
                TextInput::make('last_name')->label('Company Name')->disabled(),
                TextInput::make('email')->label('Email')->disabled(),
                TextInput::make('phone')->label('Phone')->disabled(),
                TextInput::make('country')->label('Country')->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(Lead::query()->where('type', 'oem-odm'))
            ->columns([
                TextColumn::make('first_name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('last_name')
                    ->label('Company Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email'),
                TextColumn::make('phone'),
                TextColumn::make('country'),
                TextColumn::make('ip_city')->label('City'),
                TextColumn::make('ip_state')->label('State'),
                TextColumn::make('ip_country')->label('IP-Country'),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    ViewAction::make(),
                    DeleteAction::make(),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListOemOdms::route('/'),
            'create' => Pages\CreateOemOdm::route('/create'),
            'edit' => Pages\EditOemOdm::route('/{record}/edit'),
        ];
    }

     public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('type', 'oem-odm')->count();
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Total OEM & ODM Leads';
    }

    public function getTitle(): string
    {
        return ''; 
    }
}
