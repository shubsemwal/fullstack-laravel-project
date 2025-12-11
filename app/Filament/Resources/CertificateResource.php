<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CertificateResource\Pages;
use App\Models\Certificate;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\CheckboxColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use Closure;

class CertificateResource extends Resource
{
    protected static ?string $model = Certificate::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Certificates';
    protected static ?string $navigationGroup = 'Media';
    protected static ?string $pluralModelLabel = 'Certificates';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('certificate_name')
                    ->label('Certificate Name')
                    ->required()
                    ->maxLength(255),

                Select::make('category')
                    ->label('Category')
                    ->options(config('certificates.categories')) 
                    ->required(),

                FileUpload::make('certificate_file')
                    ->label('Certificate File')
                    ->directory('certificates')
                    ->required()
                    ->downloadable()
                    ->preserveFilenames(),

                Checkbox::make('is_lifetime')
                    ->label('Lifetime Validity')
                    ->reactive()
                    ->afterStateUpdated(function ($set, $state) {
                        if ($state) {
                            $set('certificate_validity', null);
                        }
                    }),

                DatePicker::make('certificate_validity')
                    ->label('Certificate Validity')
                    ->hidden(fn($get) => $get('is_lifetime')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('certificate_name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('certificate_file')
                    ->label('File')
                    ->url(fn($record) => asset('storage/' . $record->certificate_file), true)
                    ->openUrlInNewTab()
                    ->limit(30),

                CheckboxColumn::make('is_lifetime')->label('Lifetime'),

                TextColumn::make('certificate_validity')
                    ->label('Validity Date')
                    ->formatStateUsing(fn($state, $record) => $record->is_lifetime ? null : $state),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCertificates::route('/'),
            'create' => Pages\CreateCertificate::route('/create'),
            'edit' => Pages\EditCertificate::route('/{record}/edit'),
        ];
    }
}
