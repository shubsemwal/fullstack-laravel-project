<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Events;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class Gallery extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.gallery';

    protected static ?string $navigationGroup = 'Media';

    public $events;
    public $lfmImages = [];

    public function mount()
    {
        // Events list
        $this->events = Events::latest()->get();



        $folder = config('lfm.folder_categories.image.folder_name'); // photos

        // अगर private folder allowed है तो user id भी path में डालो
        if (config('lfm.allow_private_folder')) {
            $folder .= '/' . Auth::id();
        }

        $files = Storage::disk(config('lfm.disk'))->files($folder);

        $this->lfmImages = collect($files)->filter(function ($file) {
            return preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file);
        })->values()->all();
    }
}
