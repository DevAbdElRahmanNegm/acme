<?php

namespace App\Filament\Clusters\Skills\Resources;

use App\Filament\Clusters\Skills\Resources\Pages\CreateSkill;
use App\Filament\Clusters\Skills\Resources\Pages\EditSkill;
use App\Filament\Clusters\Skills\Resources\Pages\ListSkills;
use App\Filament\Clusters\Skills\Resources\Pages\ManageSkillCategories;
use App\Filament\Clusters\Skills\Resources\Pages\ViewSkill;
use App\Filament\Clusters\Skills\Resources\Schemas\SkillForm;
use App\Filament\Clusters\Skills\Resources\Schemas\SkillInfolist;
use App\Filament\Clusters\Skills\Resources\Tables\SkillsTable;
use App\Filament\Clusters\Skills\SkillsCluster;
use App\Models\Skill;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SkillResource extends Resource
{
    protected static ?string $model = Skill::class;

    protected static ?string $cluster = SkillsCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return SkillForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SkillInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SkillsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSkills::route('/'),
            'create' => CreateSkill::route('/create'),
            'view' => ViewSkill::route('/{record}'),
            'edit' => EditSkill::route('/{record}/edit'),
            'categories' => ManageSkillCategories::route('/categories'),
        ];
    }
}
