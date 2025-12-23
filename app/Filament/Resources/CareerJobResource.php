<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CareerJobResource\Pages;
use App\Models\CareerJob;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;


class CareerJobResource extends Resource
{
    protected static ?string $model = CareerJob::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')->required(),
                Select::make('type')
                     ->required()
                     ->options([
                        'full_time' => 'Full Time',
                        'part_time' => 'Part Time',
                        'contract' => 'Contract',
                        'onsite' => 'Onsite',
                        'hybrid' => 'Hybrid',
                        'hourly' => 'Hourly',
                        'freelance' => 'Freelance',
                    ])
                    ->native(false),
                Forms\Components\TextInput::make('category')->required(),
                Forms\Components\TextInput::make('department')->required(),
                Forms\Components\TextInput::make('location')->required(),
                Forms\Components\TextInput::make('experience')->required(),
                Forms\Components\TextInput::make('salary'),
                RichEditor::make('description')->columnSpanFull(),
                RichEditor::make('about_role')->columnSpanFull(),
                RichEditor::make('technologies')->columnSpanFull(),
                RichEditor::make('responsibilities')->columnSpanFull(),
                RichEditor::make('requirements')->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('type'),
                Tables\Columns\TextColumn::make('category'),
                Tables\Columns\TextColumn::make('department'),
                Tables\Columns\TextColumn::make('location'),
                Tables\Columns\TextColumn::make('experience'),
                
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListCareerJobs::route('/'),
            'create' => Pages\CreateCareerJob::route('/create'),
            'edit' => Pages\EditCareerJob::route('/{record}/edit'),
        ];
    }
}
