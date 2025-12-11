<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductSubCategoryResource\Pages;
use App\Filament\Resources\ProductSubCategoryResource\RelationManagers;
use App\Models\ProductSubCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\ActionGroup;

class ProductSubCategoryResource extends Resource
{
    protected static ?string $model = ProductSubCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationLabel = 'Product Subcategories';
    protected static ?string $navigationGroup = 'Products';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('main_category_id')
                ->label('Main Category')
                ->relationship('mainCategory', 'name')
                ->required(),
            Forms\Components\Select::make('product_category_id')
                ->label('Category')
                ->relationship('category', 'name')
                ->required(),
            Forms\Components\TextInput::make('name')->required()->maxLength(255),
            // Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('seo_title'),
            Forms\Components\Textarea::make('seo_description'),
            Forms\Components\TextInput::make('seo_keywords'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('category.name')->label('Category')->sortable(),
                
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
                ])
            ])
            ->defaultSort('name');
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
            'index' => Pages\ListProductSubCategories::route('/'),
            'create' => Pages\CreateProductSubCategory::route('/create'),
            'edit' => Pages\EditProductSubCategory::route('/{record}/edit'),
        ];
    }
}
