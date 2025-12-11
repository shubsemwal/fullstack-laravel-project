<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ImageUploader extends Page
{
    // protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    // protected static ?string $title = 'Image Uploader';
    protected static ?string $navigationGroup = 'Media';

    protected static string $view = 'filament.pages.image-uploader';

    public function getTitle(): string
    {
        return ''; 
    }

    public static function getNavigationLabel(): string
    {
        return 'Image Uploader';
    }

     public static function canAccess(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();
        return $user?->can('page_ImageUploader') ?? false;
    }
}
