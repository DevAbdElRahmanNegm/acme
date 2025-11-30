<?php

namespace App\Filament\Clusters\Skills\Resources\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Markdown;

class SkillInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Information')
                    ->schema([
                        TextEntry::make('name')
                            ->weight('bold')
                            ->size('lg'),
                        TextEntry::make('category')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Technical' => 'success',
                                'Soft Skills' => 'info',
                                'Management' => 'warning',
                                'Design' => 'purple',
                                default => 'gray',
                            }),
                        TextEntry::make('proficiency_level')
                            ->badge()
                            ->color('primary')
                            ->formatStateUsing(fn ($state) => $state ? "{$state}/5" : '-')
                            ->placeholder('-'),
                        IconEntry::make('is_active')
                            ->boolean()
                            ->label('Status'),
                    ])
                    ->columns(2),
                Section::make('Description')
                    ->schema([
                        TextEntry::make('description')
                            ->markdown()
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
                Section::make('Tags')
                    ->schema([
                        RepeatableEntry::make('tags')
                            ->schema([
                                TextEntry::make('tag')
                                    ->badge()
                                    ->color('gray'),
                            ])
                            ->placeholder('No tags'),
                    ])
                    ->collapsible()
                    ->visible(fn ($record) => !empty($record->tags)),
                Section::make('Attachments')
                    ->schema([
                        TextEntry::make('attachments')
                            ->listWithLineBreaks()
                            ->bulleted()
                            ->placeholder('No attachments')
                            ->formatStateUsing(fn ($state) => collect($state)->map(fn ($file) => basename($file))->toArray()),
                    ])
                    ->collapsible()
                    ->visible(fn ($record) => !empty($record->attachments)),
                Section::make('Notes')
                    ->schema([
                        TextEntry::make('notes')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->visible(fn ($record) => !empty($record->notes)),
                Section::make('Metadata')
                    ->schema([
                        TextEntry::make('created_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->dateTime()
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }
}
