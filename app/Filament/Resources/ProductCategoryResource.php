<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductCategoryResource\Pages;
use App\Filament\Resources\ProductCategoryResource\RelationManagers;
use App\Models\ProductCategory;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\ImageColumn;
use Filament\Notifications\Notification;

class ProductCategoryResource extends Resource
{
    protected static ?string $model = ProductCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationLabel = 'Product Categories';
    protected static ?string $navigationGroup = 'Products';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('main_category_id')
                ->label('Main Category')
                ->relationship('mainCategory', 'name')
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    if ($state) {
                        $max = ProductCategory::where('main_category_id', $state)->max('priority');
                        $set('priority', $max ? $max + 1 : 1);
                    } else {
                        $set('priority', null); // clear if unselected
                    }
                }),
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('priority')
            ->label('Priority')
            ->numeric()
            ->nullable(),

            FileUpload::make('image')->image()->directory('product_images'),
            // Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
            TextInput::make('seo_title'),
            Textarea::make('seo_description'),
            TextInput::make('seo_keywords'),
        ]);
    }

    public static function table(Table $table): Table
    {
        
        return $table
            ->columns([
                TextColumn::make('name')->sortable()->searchable(),
                TextColumn::make('mainCategory.name')
                    ->label('Main Category')
                    ->sortable()
                    ->searchable(),
                TextInputColumn::make('priority')
                    ->label('Priority')
                    ->sortable(),
                TextColumn::make('seo_title')->sortable()->searchable(),
                TextColumn::make('seo_description')->sortable()->searchable(),
                ImageColumn::make('image')
                    ->width(40)
                    ->height(40),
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
            ])
            ->modifyQueryUsing(function ($query) {
                $query->join('main_categories', 'product_categories.main_category_id', '=', 'main_categories.id')
                    ->orderByRaw('main_categories.priority IS NULL, main_categories.priority ASC')
                    ->orderByRaw('product_categories.priority IS NULL, product_categories.priority ASC')
                    ->select('product_categories.*');
            });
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
            'index' => Pages\ListProductCategories::route('/'),
            'create' => Pages\CreateProductCategory::route('/create'),
            'edit' => Pages\EditProductCategory::route('/{record}/edit'),
        ];
    }
}
