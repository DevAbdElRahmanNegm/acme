<?php

use App\Models\Skill;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

test('total skills count is accurate', function () {
    Skill::create(['name' => 'PHP', 'category' => 'Technical', 'is_active' => true]);
    Skill::create(['name' => 'Laravel', 'category' => 'Technical', 'is_active' => true]);
    Skill::create(['name' => 'Vue.js', 'category' => 'Technical', 'is_active' => false]);

    $totalSkills = Skill::count();
    
    expect($totalSkills)->toBe(3);
});

test('average proficiency is calculated correctly', function () {
    Skill::create([
        'name' => 'PHP',
        'category' => 'Technical',
        'proficiency_level' => 5,
        'is_active' => true,
    ]);
    
    Skill::create([
        'name' => 'Laravel',
        'category' => 'Technical',
        'proficiency_level' => 4,
        'is_active' => true,
    ]);
    
    Skill::create([
        'name' => 'Vue.js',
        'category' => 'Technical',
        'proficiency_level' => 3,
        'is_active' => true,
    ]);

    $averageProficiency = Skill::whereNotNull('proficiency_level')
        ->avg('proficiency_level');

    expect((float) $averageProficiency)->toBe(4.0);
});

test('average proficiency excludes null values', function () {
    Skill::create([
        'name' => 'PHP',
        'category' => 'Technical',
        'proficiency_level' => 5,
        'is_active' => true,
    ]);
    
    Skill::create([
        'name' => 'Communication',
        'category' => 'Soft Skills',
        'proficiency_level' => null,
        'is_active' => true,
    ]);

    $averageProficiency = Skill::whereNotNull('proficiency_level')
        ->avg('proficiency_level');

    expect((float) $averageProficiency)->toBe(5.0);
});

test('skills can be grouped by category', function () {
    Skill::create(['name' => 'PHP', 'category' => 'Technical', 'is_active' => true]);
    Skill::create(['name' => 'Laravel', 'category' => 'Technical', 'is_active' => true]);
    Skill::create(['name' => 'Communication', 'category' => 'Soft Skills', 'is_active' => true]);
    Skill::create(['name' => 'Leadership', 'category' => 'Management', 'is_active' => true]);

    $groupedByCategory = Skill::selectRaw('category, count(*) as count')
        ->groupBy('category')
        ->get()
        ->pluck('count', 'category');

    expect($groupedByCategory['Technical'])->toBe(2);
    expect($groupedByCategory['Soft Skills'])->toBe(1);
    expect($groupedByCategory['Management'])->toBe(1);
});

test('active skills summary is accurate', function () {
    Skill::create(['name' => 'PHP', 'category' => 'Technical', 'is_active' => true]);
    Skill::create(['name' => 'Laravel', 'category' => 'Technical', 'is_active' => true]);
    Skill::create(['name' => 'Vue.js', 'category' => 'Technical', 'is_active' => false]);

    $activeCount = Skill::where('is_active', true)->count();
    $inactiveCount = Skill::where('is_active', false)->count();

    expect($activeCount)->toBe(2);
    expect($inactiveCount)->toBe(1);
});

test('high proficiency skills count is accurate', function () {
    Skill::create([
        'name' => 'PHP',
        'category' => 'Technical',
        'proficiency_level' => 5,
        'is_active' => true,
    ]);
    
    Skill::create([
        'name' => 'Laravel',
        'category' => 'Technical',
        'proficiency_level' => 4,
        'is_active' => true,
    ]);
    
    Skill::create([
        'name' => 'Vue.js',
        'category' => 'Technical',
        'proficiency_level' => 3,
        'is_active' => true,
    ]);

    $highProficiencyCount = Skill::where('proficiency_level', '>=', 4)->count();

    expect($highProficiencyCount)->toBe(2);
});

test('category summary shows correct counts', function () {
    Skill::create(['name' => 'PHP', 'category' => 'Technical', 'is_active' => true]);
    Skill::create(['name' => 'Laravel', 'category' => 'Technical', 'is_active' => true]);
    Skill::create(['name' => 'Vue.js', 'category' => 'Technical', 'is_active' => true]);
    Skill::create(['name' => 'Photoshop', 'category' => 'Design', 'is_active' => true]);
    Skill::create(['name' => 'Figma', 'category' => 'Design', 'is_active' => true]);

    $technicalCount = Skill::where('category', 'Technical')->count();
    $designCount = Skill::where('category', 'Design')->count();

    expect($technicalCount)->toBe(3);
    expect($designCount)->toBe(2);
});

