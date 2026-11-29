<?php

namespace App\Filament\Resources\ImpactStories\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ImpactStoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('type')
                    ->label('Story Type')
                    ->required()
                    ->maxLength(100),

                TextInput::make('title')
                    ->required()
                    ->maxLength(125),

                FileUpload::make('image')
                    ->helperText('Allowed formats: JPG, JPEG, PNG, WebP. Maximum file size: 15 MB.')
                    ->image()
                    ->disk('public')
                    ->directory('impact-stories')
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp'
                    ])
                    ->maxSize(15375)
                    ->automaticallyResizeImagesMode('contain')
                    ->automaticallyResizeImagesToWidth('1920')
                    ->optimize('webp', 82)
                    ->getUploadedFileNameForStorageUsing(
                        function (TemporaryUploadedFile $file, Get $get): string {
                            $title = $get('title') ?? 'impact-story';

                            return Str::slug($title)
                                . '-'
                                . Str::lower(Str::random(8))
                                . '.webp';
                        }
                    )
                    ->columnSpanFull()
                    ->required(),

                Textarea::make('short_description')
                    ->label('Short Description')
                    ->required()
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),

                DatePicker::make('coming_date')
                    ->label('Coming Date')
                    ->helperText('Optional. Used to display labels such as "Coming · May 2026".'),
                
                Section::make('Visibility')
                    ->description('Show this story on the Impact page')
                    ->schema([
                        Toggle::make('is_visible')
                        ->default(false)
                        ->live()
                        ->label(fn (Get $get): string =>
                        $get('is_visible') ? 'Visible' : 'Hidden'),
                    ]),
                
                // TextInput::make('sort_order')
                //     ->required()
                //     ->numeric()
                //     ->default(0),
            ]);
    }
}
