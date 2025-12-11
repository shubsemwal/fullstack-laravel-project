<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\ToggleColumn;
use Mohamedsabil83\FilamentFormsTinyeditor\Components\TinyEditor as ComponentsTinyEditor;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Products';
    protected static ?string $navigationGroup = 'Products';


    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('mainCategories')
                ->label('Main Categories')
                ->relationship('mainCategories', 'name') 
                ->multiple()
                ->preload()
                ->required()
                ->reactive(),

            Select::make('categories')
                ->label('Product Categories')
                ->relationship('categories', 'name') 
                ->multiple()
                ->preload()
                ->reactive()
                ->options(function (callable $get) {
                    $mainCategoryIds = $get('mainCategories'); 

                    if (empty($mainCategoryIds)) {
                        return [];
                    }

                    return \App\Models\ProductCategory::whereIn('main_category_id', $mainCategoryIds)
                        ->pluck('name', 'id');
                }),

            // Select::make('mainCategories')
            //     ->label('Main Categories')
            //     ->relationship('mainCategories', 'name')
            //     ->multiple()
            //     ->preload()
            //     ->required(),

            // Select::make('categories')
            //     ->label('Product Categories')
            //     ->relationship('categories', 'name')
            //     ->multiple()
            //     ->preload(),

            Select::make('subcategories')
                ->label('Product Subcategories')
                ->relationship('subcategories', 'name')
                ->multiple()
                ->preload(),
            TextInput::make('name')->required(),
            ComponentsTinyEditor::make('short_description')->columnSpanFull(),
            // RichEditor::make('description'),
            ComponentsTinyEditor::make('description')
                ->label('Description')
                ->columnSpanFull(),

            // Textarea::make('hardware_info'),
            TextInput::make('manual_url'),
            TextInput::make('datasheet_url'),
            // TextInput::make('image_url'),
            FileUpload::make('image_url')
                ->label('Thumbnail Image')
                ->image()
                ->required()
                ->directory('thumbnail-images'),

            Repeater::make('images')
                ->label('Product Images')
                ->schema([
                    FileUpload::make('upload')
                        ->label('Upload Image')
                        ->image()
                        ->disk('public')
                        ->directory('product-images')
                        ->maxSize(2048),

                    TextInput::make('url')
                        ->label('Or External Image URL')
                        ->placeholder('https://example.com/image.jpg'),
                ])
                ->addActionLabel('Add Image')
                ->columns(2)
                ->columnSpanFull(),

            TextInput::make('seo_title'),
            Textarea::make('seo_description'),
            TextInput::make('seo_keywords'),
            Toggle::make('is_active')->default(true),

            Repeater::make('attributeGroups')
                ->label('Attribute Groups')
                ->schema([
                    TextInput::make('group')->label('Group Name')->required(),

                    Repeater::make('fields')
                        ->label('Fields')
                        ->schema([
                            TextInput::make('key')->label('Field Name')->required(),
                            TextInput::make('value')->label('Field Value')->required(),
                        ])
                        ->addActionLabel('Add Field')
                        ->minItems(1),
                ])
                ->addActionLabel('Add Group')
                ->columnSpanFull()
                ->columns(1)
                ->defaultItems(0)
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->sortable()->searchable(),
                TextColumn::make('mainCategories.name')->label('Main Category'),
                TextColumn::make('categories.name')->label('Category'),
                ToggleColumn::make('is_active')
                    ->label('Active')
                    ->onColor('success')
                    ->offColor('danger'),
                TextColumn::make('view')
                    ->label('')
                    ->icon('heroicon-o-eye')
                    ->state('View')
                    ->tooltip('View Product')
                    ->url(fn($record) => route('products.details', $record->slug))
                    ->openUrlInNewTab()
                    ->color('success')
                    ->alignCenter(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Product Status')
                    ->trueLabel('Active')
                    ->falseLabel('Inactive')
                    ->placeholder('All')
                    ->default('true')
                    ->queries(
                        true: fn($query) => $query->where('is_active', true),
                        false: fn($query) => $query->where('is_active', false),
                        blank: fn($query) => $query
                    ),
                    SelectFilter::make('main_category')
                        ->label('Main Category')
                        ->options(fn () => \App\Models\MainCategory::pluck('name', 'id')->toArray())
                        ->searchable()
                        ->query(function ($query, $state) {
                            if(!$state['value']) return $query;
                            return $query->whereHas('mainCategoryProducts', function ($q) use ($state) {
                                $q->where('main_category_id', $state);
                            });
                        }),

                    SelectFilter::make('category')
                        ->label('Category')
                        ->options(fn () => \App\Models\ProductCategory::pluck('name', 'id')->toArray())
                        ->searchable()
                        ->query(function ($query, $state) {
                            if(!$state['value']) return $query;
                            return $query->whereHas('productCategoryProducts', function ($q) use ($state) {
                                $q->where('product_category_id', $state);
                            });
                        }),

                    SelectFilter::make('sub_category')
                        ->label('Subcategory')
                        ->options(fn () => \App\Models\ProductSubCategory::pluck('name', 'id')->toArray())
                        ->searchable()
                        ->query(function ($query, $state) {
                            if(!$state['value']) return $query;
                            return $query->whereHas('subcategories', function ($q) use ($state) {
                                $q->where('product_sub_categories.id', $state);
                            });
                        }),

                    Filter::make('name')
                        ->label('Product Name')
                        // ->placeholder('Search by name...')
                        ->query(fn($query, $value) => $query->where('name', 'like', "%{$value}%")),
            ])
            ->actions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                    Action::make('duplicate')
                        ->label('Duplicate')
                        ->icon('heroicon-o-document-duplicate')
                        ->action(function (Product $record, $livewire) {
                            $livewire->redirect(ProductResource::getUrl('create', ['duplicate' => $record->getKey()]));
                        }),
                ])
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
