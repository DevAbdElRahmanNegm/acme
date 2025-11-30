<?php

namespace App\Filament\Clusters\Skills\Resources\Actions;

use Filament\Actions\Action;
use Filament\Notifications\Notification;

use Illuminate\Support\Facades\Log;

class ArchiveSkillAction
{
    public static function make(): Action
    {
        return Action::make('archive')
            ->label('Archive')
            ->icon('heroicon-o-archive-box')
            ->color('warning')
            ->requiresConfirmation()
            ->modalHeading('Archive Skill')
            ->modalDescription('Are you sure you want to archive this skill? This will set it as inactive.')
            ->modalSubmitActionLabel('Archive')
            ->action(function ($record) {
                $record->update(['is_active' => false]);

                Log::info('Skill archived', [
                    'skill_id' => $record->id,
                    'skill_name' => $record->name,
                    'archived_at' => now(),
                ]);

                Notification::make()
                    ->title('Skill archived successfully')
                    ->success()
                    ->send();
            })
            ->visible(fn ($record) => $record->is_active);
    }
}

