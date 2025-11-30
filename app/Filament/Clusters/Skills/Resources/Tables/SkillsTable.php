<?php

namespace App\Filament\Clusters\Skills\Resources\Tables;

use App\Filament\Clusters\Skills\Resources\Actions\ArchiveSkillAction;
use App\Models\Skill;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SkillsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('category')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Technical' => 'success',
                        'Soft Skills' => 'info',
                        'Management' => 'warning',
                        'Design' => 'purple',
                        default => 'gray',
                    }),
                TextColumn::make('proficiency_level')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('primary')
                    ->formatStateUsing(fn ($state) => $state ? "{$state}/5" : '-')
                    ->placeholder('-'),
                ToggleColumn::make('is_active')
                    ->sortable()
                    ->label('Active'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('category')
                    ->options([
                        'Technical' => 'Technical',
                        'Soft Skills' => 'Soft Skills',
                        'Management' => 'Management',
                        'Design' => 'Design',
                        'Other' => 'Other',
                    ])
                    ->multiple(),
                Filter::make('proficiency_level')
                    ->form([
                        \Filament\Forms\Components\Select::make('min_proficiency')
                            ->label('Minimum Proficiency')
                            ->options([
                                1 => '1',
                                2 => '2',
                                3 => '3',
                                4 => '4',
                                5 => '5',
                            ])
                            ->placeholder('Any'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['min_proficiency'],
                            fn (Builder $query, $value): Builder => $query->where('proficiency_level', '>=', $value),
                        );
                    }),
                SelectFilter::make('is_active')
                    ->label('Status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ]),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->groups([
                'category',
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                ArchiveSkillAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
