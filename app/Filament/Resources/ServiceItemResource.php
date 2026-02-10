<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceItemResource\Pages;
use App\Models\ServiceItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Get;
use Filament\Forms\Set;

class ServiceItemResource extends Resource
{
    protected static ?string $model = ServiceItem::class;
    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';
    protected static ?string $navigationLabel = 'Service Menu';
    protected static ?string $navigationGroup = 'Content Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Menu Item Details')
                    ->description('Create your menu structure step by step')
                    ->schema([
                        
                        // STEP 1: Which Menu?
                        Forms\Components\Select::make('menu_type')
                            ->label('📋 STEP 1: Which Menu?')
                            ->options([
                                'services' => '🔧 Services Menu',
                                'hire_dedicated' => '👨‍💼 Hire Dedicated Services Menu',
                            ])
                            ->required()
                            ->live()
                            ->default('services')
                            ->columnSpanFull()
                            ->helperText('Choose which dropdown menu this item belongs to'),
                        
                        // STEP 2: What Type?
                        Forms\Components\Select::make('level')
                            ->label('📊 STEP 2: What Type of Item?')
                            ->required()
                            ->options([
                                'main_service' => '🏛️ Main Heading (Creates a Column - e.g., "Web Development")',
                                'sub_category' => '📂 Sub Heading (Groups items - e.g., "Custom Software") OR Direct Link',
                                'service_item' => '🔗 List Item (Final clickable link - e.g., "Hire Full Stack Developer")',
                            ])
                            ->live()
                            ->columnSpanFull()
                            ->afterStateUpdated(fn (Set $set) => $set('parent_id', null))
                            ->helperText('Main Heading = Column | Sub Heading = Group or Link | List Item = Clickable Link'),
                        
                        // STEP 3: Parent Selection (Smart)
                        Forms\Components\Select::make('parent_id')
                            ->label(function (Get $get) {
                                $level = $get('level');
                                if ($level === 'sub_category') {
                                    return '📁 STEP 3: Under Which Main Heading?';
                                } elseif ($level === 'service_item') {
                                    return '📁 STEP 3: Under Which Sub Heading?';
                                }
                                return 'Parent';
                            })
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->visible(fn (Get $get) => $get('level') !== 'main_service')
                            ->options(function (Get $get) {
                                $level = $get('level');
                                $menuType = $get('menu_type');
                                
                                if (!$menuType) {
                                    return [];
                                }
                                
                                if ($level === 'sub_category') {
                                    // Show Main Headings
                                    return ServiceItem::where('level', 'main_service')
                                        ->where('menu_type', $menuType)
                                        ->orderBy('order')
                                        ->pluck('name', 'id');
                                } elseif ($level === 'service_item') {
                                    // Show Sub Headings
                                    return ServiceItem::where('level', 'sub_category')
                                        ->where('menu_type', $menuType)
                                        ->orderBy('order')
                                        ->pluck('name', 'id');
                                }
                                return [];
                            })
                            ->required(fn (Get $get) => $get('level') !== 'main_service')
                            ->helperText(function (Get $get) {
                                $level = $get('level');
                                if ($level === 'sub_category') {
                                    return '👆 Select which Main Heading (Column) this should appear under';
                                } elseif ($level === 'service_item') {
                                    return '👆 Select which Sub Heading this link belongs to';
                                }
                                return '';
                            }),
                        
                        Forms\Components\Grid::make(2)
                            ->schema([
                                // Name
                                Forms\Components\TextInput::make('name')
                                    ->label('✏️ Display Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state)))
                                    ->helperText('This is what users will see'),
                                
                                // Slug
                                Forms\Components\TextInput::make('slug')
                                    ->label('🔗 URL Slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->helperText('Auto-generated from name'),
                                
                                // Order
                                Forms\Components\TextInput::make('order')
                                    ->label('🔢 Display Order')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('Lower numbers appear first (0, 1, 2, 3...)'),
                                
                                // Active
                                Forms\Components\Toggle::make('is_active')
                                    ->label('✅ Active')
                                    ->default(true)
                                    ->helperText('Turn on/off this menu item'),
                            ]),
                        
                        Forms\Components\Textarea::make('description')
                            ->label('📝 Description (Optional)')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->rows(2),
                    ])
                    ->columns(1),
                    
                // Quick Preview
                Forms\Components\Section::make('📌 Quick Preview')
                    ->description(fn (Get $get) => self::getPreview($get))
                    ->collapsible()
                    ->collapsed(false),
            ]);
    }

    protected static function getPreview(Get $get): string
    {
        $menuType = $get('menu_type');
        $level = $get('level');
        $name = $get('name') ?: 'Your Item Name';
        
        $menuName = $menuType === 'services' ? 'Services' : 'Hire Dedicated Services';
        
        if ($level === 'main_service') {
            return "Will create a new column titled: **{$name}** in the {$menuName} dropdown";
        } elseif ($level === 'sub_category') {
            return "Will create: **{$name}** as a sub-heading or direct link";
        } elseif ($level === 'service_item') {
            return "Will create a clickable link: **{$name}**";
        }
        
        return "Select options above to see preview";
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                Tables\Columns\BadgeColumn::make('menu_type')
                    ->label('Menu')
                    ->colors([
                        'primary' => 'services',
                        'success' => 'hire_dedicated',
                    ])
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'services' => 'Services',
                        'hire_dedicated' => 'Hire Dedicated',
                        default => $state,
                    }),
                
                Tables\Columns\BadgeColumn::make('level')
                    ->label('Type')
                    ->colors([
                        'danger' => 'main_service',
                        'warning' => 'sub_category',
                        'success' => 'service_item',
                    ])
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'main_service' => '🏛️ Main',
                        'sub_category' => '📂 Sub',
                        'service_item' => '🔗 Link',
                        default => $state,
                    }),
                
                Tables\Columns\TextColumn::make('parent.name')
                    ->label('Under')
                    ->searchable()
                    ->default('—')
                    ->limit(25),
                
                Tables\Columns\TextColumn::make('order')
                    ->label('#')
                    ->sortable()
                    ->alignCenter(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->alignCenter(),
            ])
            ->defaultSort('order', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('menu_type')
                    ->label('Menu Type')
                    ->options([
                        'services' => 'Services',
                        'hire_dedicated' => 'Hire Dedicated',
                    ]),
                
                Tables\Filters\SelectFilter::make('level'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServiceItems::route('/'),
            'create' => Pages\CreateServiceItem::route('/create'),
            'edit' => Pages\EditServiceItem::route('/{record}/edit'),
        ];
    }
}