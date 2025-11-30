<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CategorySyncService
{
    public function syncCategories(): array
    {
        try {
            $response = Http::timeout(10)->get('https://api.publicapis.org/entries');

            if (!$response->successful()) {
                throw new \Exception('Failed to fetch categories from API');
            }

            $data = $response->json();
            $entries = $data['entries'] ?? [];

            $categories = collect($entries)
                ->pluck('Category')
                ->unique()
                ->filter()
                ->values();

            $inserted = 0;
            $existing = 0;

            foreach ($categories as $categoryName) {
                $exists = DB::table('skill_categories')
                    ->where('name', $categoryName)
                    ->exists();

                if (!$exists) {
                    DB::table('skill_categories')->insert([
                        'name' => $categoryName,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $inserted++;
                } else {
                    $existing++;
                }
            }

            Log::info('Category sync completed', [
                'inserted' => $inserted,
                'existing' => $existing,
                'total_categories' => $categories->count(),
            ]);

            return [
                'success' => true,
                'inserted' => $inserted,
                'existing' => $existing,
                'total' => $categories->count(),
            ];
        } catch (\Exception $e) {
            Log::error('Category sync failed', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}

