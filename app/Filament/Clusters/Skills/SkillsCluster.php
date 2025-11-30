<?php

namespace App\Filament\Clusters\Skills;

use App\Filament\Clusters\Skills\Widgets\AverageProficiencyWidget;
use App\Filament\Clusters\Skills\Widgets\TotalSkillsWidget;
use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class SkillsCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    public static function getClusterWidgets(): array
    {
        return [
            TotalSkillsWidget::class,
            AverageProficiencyWidget::class,
        ];
    }
}
