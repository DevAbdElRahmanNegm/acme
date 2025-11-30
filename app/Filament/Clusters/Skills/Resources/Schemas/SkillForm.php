<?php

namespace App\Filament\Clusters\Skills\Resources\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Schema;

class SkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Wizard\Step::make('Basic Information')
                        ->schema([
                            TextInput::make('name')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(255),
                            Select::make('category')
                                ->required()
                                ->options([
                                    'Technical' => 'Technical',
                                    'Soft Skills' => 'Soft Skills',
                                    'Management' => 'Management',
                                    'Design' => 'Design',
                                    'Other' => 'Other',
                                ])
                                ->native(false)
                                ->live(),
                            TextInput::make('proficiency_level')
                                ->numeric()
                                ->minValue(1)
                                ->maxValue(5)
                                ->visible(fn ($get) => $get('category') === 'Technical'),
                            Toggle::make('is_active')
                                ->default(true),
                        ]),
                    Wizard\Step::make('Description & Details')
                        ->schema([
                            MarkdownEditor::make('description')
                                ->toolbarButtons([
                                    'bold',
                                    'italic',
                                    'link',
                                    'bulletList',
                                    'orderedList',
                                    'heading',
                                ])
                                ->columnSpanFull(),
                            Repeater::make('tags')
                                ->schema([
                                    TextInput::make('tag')
                                        ->required()
                                        ->maxLength(50),
                                ])
                                ->columnSpanFull()
                                ->defaultItems(0)
                                ->addActionLabel('Add Tag'),
                        ]),
                    Wizard\Step::make('Attachments & Notes')
                        ->schema([
                            FileUpload::make('attachments')
                                ->multiple()
                                ->directory('skill-attachments')
                                ->downloadable()
                                ->openable()
                                ->maxFiles(5)
                                ->columnSpanFull(),
                            Textarea::make('notes')
                                ->rows(5)
                                ->maxLength(1000)
                                ->columnSpanFull()
                                ->extraAttributes([
                                    'x-data' => '{ count: 0 }',
                                    'x-init' => '$watch("$el.value", value => count = value.length)',
                                ])
                                ->hint(fn ($state) => (strlen($state ?? '') . ' / 1000 characters'))
                                ->live(onBlur: true),
                        ]),
                ])
                ->columnSpanFull(),
            ]);
    }
}
