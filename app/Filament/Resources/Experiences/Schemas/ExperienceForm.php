<?php

namespace App\Filament\Resources\Experiences\Schemas;

use App\Models\Experience;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Information')
                ->schema([
                    TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (
                            Set $set, 
                            ?Experience $record,
                            ?string $state) {
                            if (! $record || ! $record->published) {
                                $set('slug', Str::slug($state));
                            }
                        }),

                    TextInput::make('slug')
                        ->label('URL Slug (Auto-generated)')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->helperText('Used in the public URL. Changing this after publishing will change the experience URL.'),

                    Textarea::make('short_description')
                        ->label('Short Description')
                        ->rows(3)
                        ->required()
                        ->columnSpanFull(),

                    Textarea::make('description')
                        ->rows(8)
                        ->required()
                        ->columnSpanFull(),
                ]),

                Section::make('Experience Details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('duration')
                                    ->placeholder('3-4 Hours / 1 Day 1 Night')
                                    ->required(),

                                TextInput::make('price')
                                    ->label('Price (IDR)')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required(),

                                TextInput::make('location')
                                    ->label('Location (Optional)')
                                    ->nullable()
                                    ->columnSpanFull()
                                    ->maxLength(255),

                                TextInput::make('min_guests')
                                    ->label('Min Guests')
                                    ->numeric()
                                    ->minValue(1),

                                TextInput::make('max_guests')
                                    ->label('Max Guests (Optional)')
                                    ->numeric()
                                    ->minValue(1),
                            ]),

                        Section::make('Stay')
                            ->description('Optional accommodation information for this experience.')
                            ->schema([
                                Repeater::make('stay')
                                    ->relationship()
                                    ->label('Stay Options')
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Title')
                                            ->placeholder('Homestay / Guest House / Local Stay')
                                            ->required()
                                            ->live(onBlur: true),
                                    ])
                                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'New Stay')
                                    ->orderColumn('sort_order')
                                    ->reorderable()
                                    ->collapsible()
                                    ->defaultItems(0)
                                    ->addActionLabel('Add Stay')
                                    ->columnSpanFull(),
                    ]),
                    ]),
                
                Section::make('Schedules')
                    ->description('Manage available schedules, days, and itinerary activities for this experience.')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('schedules')
                            ->relationship()
                            ->label('Schedules')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Schedule Title')
                                    ->placeholder('Morning / Afternoon / Full Day')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true),

                                Textarea::make('description')
                                    ->label('Description (Optional)')
                                    ->placeholder('e.g. (09:00 - 13:00)')
                                    ->rows(2)
                                    ->columnSpanFull(),

                                Repeater::make('days')
                                    ->relationship()
                                    ->label('Days')
                                    ->columns(3)
                                    ->schema([
                                        TextInput::make('day_number')
                                            ->label('Day')
                                            ->numeric()
                                            ->default(1)
                                            ->required()
                                            ->columnSpan(1)
                                            ->live(onBlur: true),

                                        TextInput::make('title')
                                            ->label('Day Title (Optional)')
                                            ->placeholder('Morning & Departure / Afternoon & Evening')
                                            ->live(onBlur: true)
                                            ->columnSpan(2),

                                        Repeater::make('itineraries')
                                            ->relationship()
                                            ->label('Itinerary')
                                            ->schema([
                                                TimePicker::make('time')
                                                    ->label('Time')
                                                    ->seconds(false)
                                                    ->displayFormat('H:i')
                                                    ->format('H:i')
                                                    ->columnSpan(1)
                                                    ->live(onBlur: true),

                                                TextInput::make('title')
                                                    ->label('Activity')
                                                    ->placeholder('e.g. Village Walk')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->columnSpan(3)
                                                    ->live(onBlur: true),

                                                Textarea::make('description')
                                                    ->label('Description')
                                                    ->placeholder('Brief description of this activity.')
                                                    ->rows(2)
                                                    ->columnSpanFull(),
                                
                                            ])
                                            ->grid([
                                                'xl' => 2
                                            ])
                                            ->itemLabel(fn (array $state): ?string => "{$state['time']} - {$state['title']}" ?? " ")
                                            ->columns(4)
                                            ->orderColumn('sort_order')
                                            ->addActionLabel('Add Activity')
                                            ->reorderable()
                                            ->collapsible()
                                            ->columnSpanFull()
                                        ])
                                        ->itemLabel(fn (array $state): ?string => "Day {$state['day_number']}")
                                        ->defaultItems(1)
                                        ->orderColumn('sort_order')       
                                        ->addActionLabel('Add Day')
                                        ->reorderable()
                                        ->collapsible()
                                        ->columnSpanFull()
                            ])            
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'New Schedule')
                            ->orderColumn('sort_order')            
                            ->reorderable()
                            ->collapsible()
                            ->defaultItems(1)
                            ->addActionLabel('Add Schedule')
                            ->columnSpanFull()
                    ]),

                 Section::make('Practical Information')
                    ->description('Useful Information guests should know before joining the experience.')
                    ->schema([
                        Repeater::make('practicalInfo')
                            ->relationship()
                            ->schema([
                                TextInput::make('title')
                                    ->placeholder('e.g. Meeting Point / Physical Level')
                                    ->required()
                                    ->live(onBlur: true),
                                
                                Textarea::make('content')
                                    ->rows(3)
                                    ->required()
                                    ->columnSpanFull()
                            ])
                            ->grid([
                                'xl' => 3
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'New Information')
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->addActionLabel('Add Practical Information')
                            ->columnSpanFull()
                    ])
                    ->columnSpanFull(),

                Section::make('Inclusions')
                    ->description('Specify what is included and excluded from this experience.')
                    ->schema([
                        Repeater::make('inclusion')
                            ->relationship()
                            ->label('Included & Excluded')
                            ->schema([
                                Select::make('type')
                                    ->label('Type')
                                    ->options([
                                        'included' => 'Included',
                                        'excluded' => 'Excluded',
                                    ])
                                    ->required()
                                    ->live(onBlur: true)
                                    ->native(false)
                                    ->columnSpan(1),

                                TextInput::make('description')
                                    ->label('Description')
                                    ->placeholder('Lunch, local guide, transportation, etc.')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->columnSpan(3),
                            ])
                            ->columns(4)
                            ->itemLabel(function (array $state): ?string {
                                $type = $state['type'] ?? null;
                                $description = $state['description'] ?? null;

                                if (! $description) {
                                    return 'New Inclusion';
                                }

                                return match ($type) {
                                    'included' => "Included: {$description}",
                                    'excluded' => "Excluded: {$description}",
                                    default => $description,
                                };
                            })
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->defaultItems(0)
                            ->addActionLabel('Add Item')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('FAQs')
                    ->description('Frequently asked questions about this experience.')
                    ->schema([
                        Repeater::make('faq')
                            ->relationship()
                            ->label('Frequently Asked Questions')
                            ->schema([
                                TextInput::make('question')
                                    ->label('Question')
                                    ->placeholder('Is this experience suitable for me?')
                                    ->required()
                                    ->live(onBlur: true),

                                Textarea::make('answer')
                                    ->label('Answer')
                                    ->placeholder('Write the answer here...')
                                    ->rows(4)
                                    ->required()
                                    ->columnSpanFull(),
                            ])
                            ->grid([
                                'xl' => 3
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['question'] ?? 'New FAQ')
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->defaultItems(0)
                            ->addActionLabel('Add FAQ')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Gallery')
                    ->description('Upload images for this experience and choose a cover image.')
                    ->schema([
                        Repeater::make('image')
                            ->relationship()
                            ->label('Experience Images')
                            ->schema([
                                FileUpload::make('image')
                                    ->helperText('Allowed formats: JPG, JPEG, PNG, WebP. Maximum file size: 15 MB.')
                                    ->label('Image')
                                    ->image()
                                    ->acceptedFileTypes([
                                        'image/jpeg',
                                        'image/png',
                                        'image/webp',
                                    ])
                                    ->maxSize(15375)
                                    ->disk('public')
                                    ->directory('experiences')
                                    ->automaticallyResizeImagesMode('contain')
                                    ->automaticallyResizeImagesToWidth('1920')
                                    ->optimize('webp', 82)
                                    ->getUploadedFileNameForStorageUsing(
                                        function (TemporaryUploadedFile $file, Get $get): string {
                                            $slug = $get('../../slug') ?? 'experience';

                                            return $slug
                                                . '-'
                                                . Str::lower(Str::random(8))
                                                . '.webp';
                                        }
                                    )
                                    ->visibility('public')
                                    ->fetchFileInformation(false)
                                    ->required()
                                    ->columnSpanFull(),

                                TextInput::make('alt_text')
                                    ->label('Image title (Optional)')
                                    ->placeholder('Guests exploring Warloka village')
                                    ->maxLength(255),

                                Toggle::make('is_cover')
                                    ->label('Cover Image')
                                    ->helperText('Use this image as the main image for the experience.')
                                    ->fixIndistinctState(),
                                    
                            ])
                            ->grid([
                                'default' => 1,
                                'md' => 2,
                                'xl' => 3
                            ])
                            ->itemLabel(function (array $state): ?string {
                                if ($state['is_cover'] ?? false) {
                                    return 'Cover Image';
                                }

                                return $state['alt_text'] ?? 'Experience Image';
                            })
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->defaultItems(0)
                            ->addActionLabel('Add Image')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Visibility')
                    ->description('Control where and how this experience is displayed.')
                    ->schema([
                        Toggle::make('published')
                            ->label('Published')
                            ->helperText('Show this experience on the public website.'),

                        Toggle::make('featured')
                            ->label('Featured')
                            ->helperText('Highlight this experience in home page.'),

                        Toggle::make('is_most_booked')
                            ->label('Most Booked')
                            ->helperText('Display the Most Booked badge for this experience.'),
                    ])
                    ->columns(3),
             
            ]);
    }
}
