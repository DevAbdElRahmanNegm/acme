<?php

namespace App\Observers;

use App\Models\Skill;
use App\Models\User;
use Filament\Notifications\Notification;

class SkillObserver
{
    public function created(Skill $skill): void
    {
        $users = User::all();
        
        foreach ($users as $user) {
            Notification::make()
                ->title('Skill Created')
                ->body("New skill '{$skill->name}' has been created in category '{$skill->category}'.")
                ->icon('heroicon-o-check-circle')
                ->iconColor('success')
                ->sendToDatabase($user);
        }
    }

    public function updated(Skill $skill): void
    {
        if ($skill->wasChanged(['name', 'category', 'is_active'])) {
            $users = User::all();
            
            foreach ($users as $user) {
                Notification::make()
                    ->title('Skill Updated')
                    ->body("Skill '{$skill->name}' has been updated.")
                    ->icon('heroicon-o-pencil-square')
                    ->iconColor('warning')
                    ->sendToDatabase($user);
            }
        }
    }
}

