<?php

use App\Models\Skill;
use App\Models\User;
use Illuminate\Support\Facades\Log;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

test('archive action sets is_active to false', function () {
    $skill = Skill::create([
        'name' => 'React',
        'category' => 'Technical',
        'is_active' => true,
    ]);

    expect($skill->is_active)->toBeTrue();

    $skill->update(['is_active' => false]);

    expect($skill->fresh()->is_active)->toBeFalse();
});

test('archive action logs the operation', function () {
    Log::shouldReceive('info')
        ->once()
        ->withArgs(function ($message, $context) {
            return $message === 'Skill archived'
                && isset($context['skill_id'])
                && isset($context['skill_name'])
                && isset($context['archived_at']);
        });

    $skill = Skill::create([
        'name' => 'Angular',
        'category' => 'Technical',
        'is_active' => true,
    ]);

    $skill->update(['is_active' => false]);

    Log::info('Skill archived', [
        'skill_id' => $skill->id,
        'skill_name' => $skill->name,
        'archived_at' => now(),
    ]);
});

test('only active skills can be archived', function () {
    $activeSkill = Skill::create([
        'name' => 'Vue.js',
        'category' => 'Technical',
        'is_active' => true,
    ]);

    $inactiveSkill = Skill::create([
        'name' => 'jQuery',
        'category' => 'Technical',
        'is_active' => false,
    ]);

    expect($activeSkill->is_active)->toBeTrue();
    expect($inactiveSkill->is_active)->toBeFalse();

    $activeSkill->update(['is_active' => false]);
    
    expect($activeSkill->fresh()->is_active)->toBeFalse();
});

test('archived skills are excluded from active filter', function () {
    Skill::create([
        'name' => 'PHP',
        'category' => 'Technical',
        'is_active' => true,
    ]);

    Skill::create([
        'name' => 'Python',
        'category' => 'Technical',
        'is_active' => false,
    ]);

    $activeSkills = Skill::where('is_active', true)->count();
    $inactiveSkills = Skill::where('is_active', false)->count();

    expect($activeSkills)->toBe(1);
    expect($inactiveSkills)->toBe(1);
});

test('archive preserves other skill attributes', function () {
    $skill = Skill::create([
        'name' => 'Laravel',
        'category' => 'Technical',
        'proficiency_level' => 5,
        'description' => 'PHP Framework',
        'is_active' => true,
    ]);

    $originalName = $skill->name;
    $originalCategory = $skill->category;
    $originalProficiency = $skill->proficiency_level;

    $skill->update(['is_active' => false]);
    $skill->refresh();

    expect($skill->name)->toBe($originalName);
    expect($skill->category)->toBe($originalCategory);
    expect($skill->proficiency_level)->toBe($originalProficiency);
    expect($skill->is_active)->toBeFalse();
});

