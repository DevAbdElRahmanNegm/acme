<?php

namespace App\Filament\Clusters\Skills\Widgets;

use App\Models\Skill;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalSkillsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalSkills = Skill::count();
        $activeSkills = Skill::where('is_active', true)->count();
        $inactiveSkills = Skill::where('is_active', false)->count();

        return [
            Stat::make('Total Skills', $totalSkills)
                ->description('All skills in the system')
                ->descriptionIcon('heroicon-o-squares-2x2')
                ->color('primary'),
            Stat::make('Active Skills', $activeSkills)
                ->description('Currently active skills')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make('Inactive Skills', $inactiveSkills)
                ->description('Archived skills')
                ->descriptionIcon('heroicon-o-archive-box')
                ->color('danger'),
        ];
    }
}
