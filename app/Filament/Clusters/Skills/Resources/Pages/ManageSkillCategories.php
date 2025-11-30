<?php

namespace App\Filament\Clusters\Skills\Resources\Pages;

use App\Filament\Clusters\Skills\Resources\SkillResource;
use App\Services\CategorySyncService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;

class ManageSkillCategories extends Page
{
    protected static string $resource = SkillResource::class;

    protected static ?string $title = 'Manage Categories';

    public static function getNavigationLabel(): string
    {
        return 'Manage Categories';
    }

    public function getView(): string
    {
        return 'filament.clusters.skills.pages.manage-skill-categories';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sync_categories')
                ->label('Sync Categories from API')
                ->icon('heroicon-o-arrow-path')
                ->color('primary')
                ->requiresConfirmation()
                ->modalHeading('Sync Categories')
                ->modalDescription('This will fetch categories from the Public APIs and add missing ones to the database.')
                ->modalSubmitActionLabel('Sync Now')
                ->action(function (CategorySyncService $service) {
                    $result = $service->syncCategories();

                    if ($result['success']) {
                        Notification::make()
                            ->title('Categories synced successfully')
                            ->body("Inserted: {$result['inserted']}, Already existed: {$result['existing']}, Total: {$result['total']}")
                            ->success()
                            ->send();
                    } else {
                        Notification::make()
                            ->title('Sync failed')
                            ->body($result['error'])
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }

    public function getCategories()
    {
        return \DB::table('skill_categories')
            ->orderBy('name')
            ->get();
    }
}

