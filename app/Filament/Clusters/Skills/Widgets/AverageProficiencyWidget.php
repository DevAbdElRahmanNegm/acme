<?php

namespace App\Filament\Clusters\Skills\Widgets;

use App\Models\Skill;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AverageProficiencyWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $averageProficiency = Skill::whereNotNull('proficiency_level')
            ->avg('proficiency_level');
        
        $technicalSkills = Skill::where('category', 'Technical')->count();
        
        $highProficiencySkills = Skill::where('proficiency_level', '>=', 4)->count();

        return [
            Stat::make('Average Proficiency', number_format($averageProficiency ?? 0, 2))
                ->description('Average skill proficiency level')
                ->descriptionIcon('heroicon-o-chart-bar')
                ->color('warning'),
            Stat::make('Technical Skills', $technicalSkills)
                ->description('Skills in technical category')
                ->descriptionIcon('heroicon-o-code-bracket')
                ->color('info'),
            Stat::make('High Proficiency', $highProficiencySkills)
                ->description('Skills with level 4 or 5')
                ->descriptionIcon('heroicon-o-star')
                ->color('success'),
        ];
    }
}
