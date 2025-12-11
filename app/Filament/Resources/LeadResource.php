<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages;
use App\Filament\Resources\LeadResource\RelationManagers;
use App\Models\Lead;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Forms;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Leads';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('first_name'),
                TextInput::make('last_name'),
                TextInput::make('email'),
                TextInput::make('phone'),
                Textarea::make('message'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $user = Auth::user();
        $query = Lead::query()->where('type', 'contact');

        // If not super admin, filter leads
        if (!$user->hasRole('super_admin')) {
            $query->where(function($q) use ($user) {
                $q->whereNull('taken_by')
                  ->orWhere('taken_by', $user->id);
            });
        }

        return $table
            ->query($query)
            ->columns([
                TextColumn::make('first_name')
                    ->label('Name')
                    ->formatStateUsing(fn ($record) => $record->first_name . ' ' . $record->last_name)
                    ->searchable(['first_name', 'last_name']) 
                    ->sortable(), 
                TextColumn::make('email'),
                TextColumn::make('phone'),
                TextColumn::make('ip_city')->label('City'),
                TextColumn::make('ip_state')->label('State'),
                TextColumn::make('ip_country')->label('Country'),
                // TextInputColumn::make('taken_by'),
                // TextColumn::make('message'),
                SelectColumn::make('status')
                ->options([
                    'taken' => 'Taken',
                    'called' => 'Called',
                    'fake' => 'Fake',
                    'duplcate' => 'Duplicate',
                    'converted' => 'Converted',
                    'inProgress' => 'In Progress',
                    'unMatchedRequirement' => 'Unmatched Requirement',
                    '7days'=> 'Need follow - up in 7 days',
                    '15days' => 'Need follow - up in 15 days',
                    '30days' => 'Need follow - up in 30 days',
                    '60days' => 'Need follow - up in 60 days',
                ])
                ->sortable()
                ->afterStateUpdated(function ($record, $state) {
                    if ($state === 'taken') {
                        $record->taken_by = Auth::id();
                        $record->save();
                    }
                }),
                TextColumn::make('takenByUser.name')->label('Taken By'),                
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
            'index' => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'edit' => Pages\EditLead::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('type', 'contact')->count();
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Total Leads';
    }
}
