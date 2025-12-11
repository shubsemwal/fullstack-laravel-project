<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogResource\Pages;
use App\Filament\Resources\BlogResource\RelationManagers;
use App\Models\Blog;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Mohamedsabil83\FilamentFormsTinyeditor\Components\TinyEditor as ComponentsTinyEditor;
use Filament\Tables\Columns\SelectColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\View;

class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Media';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                ->required()
                ->maxLength(255),

                TextInput::make('author_name')
                    ->label('Author')
                    ->maxLength(100),

                DatePicker::make('publication_date')
                    ->label('Published On'),

                FileUpload::make('featured_image')
                    ->image()->directory('blogs'),

                Select::make('template')
                ->label('Import Template')
                ->options([
                    'basic' => 'Basic Blog Template',
                ])
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    $templateContent = match ($state) {
                        'basic' => <<<HTML
                                        <p class="wow fadeInUp">A properly installed CCTV system not only helps in crime prevention but also aids in investigations by providing clear and recorded footage. Businesses benefit from increased employee and asset protection, while homeowners gain peace of mind knowing their loved ones and property are secure. Whether for residential, commercial, or industrial purposes, investing in a reliable CCTV installation is a proactive approach to safety and surveillance.</p>

                                        <p class="wow fadeInUp" data-wow-delay="0.2s">In today's evolving world, security is more important than ever. Our blog provides in-depth articles on CCTV technology, surveillance best practices, and innovative security solutions to help you make informed decisions. Whether you're a homeowner, business owner, or security enthusiast, our expert insights will keep you updated on the best ways to protect what matters most.</p>

                                        <blockquote class="wow fadeInUp" data-wow-delay="0.4s">
                                            <p>Our blog combines motivating fitness stories and practical advice to help you stay on track. With insights from real people, expert tips, and proven strategies, you'll find everything you need to stay inspired, overcome obstacles, and achieve your fitness goals.</p>
                                        </blockquote>

                                        <p class="wow fadeInUp" data-wow-delay="0.6s">Explore the latest trends, expert advice, and innovative solutions in security and surveillance. Stay ahead with insights that help you protect your home, business, and assets effectively. Gain valuable knowledge on advanced CCTV systems, smart monitoring, and reliable security practices to ensure maximum safety at all times. Whether you're looking to upgrade your existing security setup or implement a new system, our expert guidance will help you make informed decisions for a safer and more secure environment.Explore the latest trends, expert advice, and innovative solutions in security and surveillance. Stay ahead with insights that help you protect your home, business.</p>

                                        <h2 class="wow fadeInUp" data-wow-delay="0.8s">Stay secure, stay informed</h2>

                                        <p class="wow fadeInUp" data-wow-delay="1s">Explore the latest trends, expert advice, and innovative solutions in security and surveillance. Stay ahead with insights that help you protect your home, business, and assets effectively. Gain valuable knowledge on advanced CCTV systems.</p>

                                        <ul class="wow fadeInUp" data-wow-delay="1.2s">
                                            <li>Advanced CCTV solutions with high-definition clarity, night vision, and motion detection for round-the-clock security.</li>
                                            <li>Seamless integration with smart home and business security systems, allowing remote monitoring from anywhere.</li>
                                            <li>Reliable and durable surveillance equipment designed to withstand various environmental conditions for long-term.</li>
                                            <li>Expert installation and maintenance services to ensure optimal camera placement and uninterrupted security coverage.</li>
                                            <li>24/7 real-time monitoring and instant alerts to keep you informed and in control of your security at all times.</li>
                                        </ul>

                                        <p class="wow fadeInUp" data-wow-delay="1.4s">Explore the latest trends, expert advice, and innovative solutions in security and surveillance. Stay ahead with insights that help you protect your home, business, and assets effectively. Gain valuable knowledge on advanced CCTV systems.</p>
                                        HTML,
                        default => '',
                    };

                    $set('content', $templateContent);
                }),
                
                ComponentsTinyEditor::make('content')
                    ->label('Article Body')
                    ->columnSpanFull(),

                TextInput::make('meta_title')
                    ->maxLength(255),

                Textarea::make('meta_description')
                    ->maxLength(160),

                TextInput::make('tags')
                    ->label('Tags (comma-separated)')
                    ->helperText('Enter tags like: tag1, tag2, tag3')
                    ->afterStateHydrated(function (TextInput $component, $state) {
                        if (is_array($state)) {
                            $component->state(implode(', ', $state));
                        }
                    })
                    ->dehydrateStateUsing(function ($state) {
                        return collect(explode(',', $state))
                            ->map(fn ($tag) => trim($tag))
                            ->filter()
                            ->toArray();
                    })
                    ->dehydrated(true),

                Textarea::make('summary')
                    ->rows(3),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'scheduled' => 'Scheduled',
                        'archived' => 'Archived',
                    ])
                    ->default('draft')
                    ->required(),
            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('author_name')->label('Author'),
                TextColumn::make('publication_date')->date(),
                ImageColumn::make('featured_image')->label('Image')->square(),
                TextColumn::make('tags')
                    ->badge()
                    ->separator(','),
                SelectColumn::make('status')
                ->options([
                    'draft' => 'Draft',
                    'scheduled' => 'Reviewing',
                    'published' => 'Published',
                    'archived' => 'Archived',
                ]),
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
            'index' => Pages\ListBlogs::route('/'),
            'create' => Pages\CreateBlog::route('/create'),
            'edit' => Pages\EditBlog::route('/{record}/edit'),
        ];
    }
}
