<?php

use App\Models\Skill;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

test('skill name is required', function () {
    $skill = Skill::make([
        'category' => 'Technical',
        'is_active' => true,
    ]);

    $this->expectException(\Illuminate\Database\QueryException::class);
    $skill->save();
});

test('skill name must be unique', function () {
    Skill::create([
        'name' => 'PHP',
        'category' => 'Technical',
        'is_active' => true,
    ]);

    $this->expectException(\Illuminate\Database\QueryException::class);
    
    Skill::create([
        'name' => 'PHP',
        'category' => 'Technical',
        'is_active' => true,
    ]);
});

test('skill category is required', function () {
    $skill = Skill::make([
        'name' => 'PHP',
        'is_active' => true,
    ]);

    $this->expectException(\Illuminate\Database\QueryException::class);
    $skill->save();
});

test('proficiency level can be null', function () {
    $skill = Skill::create([
        'name' => 'Communication',
        'category' => 'Soft Skills',
        'is_active' => true,
    ]);

    expect($skill->proficiency_level)->toBeNull();
});

test('proficiency level accepts values between 1 and 5', function () {
    $skill = Skill::create([
        'name' => 'Laravel',
        'category' => 'Technical',
        'proficiency_level' => 4,
        'is_active' => true,
    ]);

    expect($skill->proficiency_level)->toBe(4);
});

test('is_active defaults to true', function () {
    $skill = Skill::factory()->create([
        'name' => 'Vue.js',
        'category' => 'Technical',
    ]);

    expect($skill->is_active)->toBeTrue();
});

test('tags are stored as array', function () {
    $skill = Skill::create([
        'name' => 'JavaScript',
        'category' => 'Technical',
        'tags' => [
            ['tag' => 'frontend'],
            ['tag' => 'backend'],
        ],
    ]);

    expect($skill->tags)->toBeArray()
        ->and($skill->tags)->toHaveCount(2);
});

test('attachments are stored as array', function () {
    $skill = Skill::create([
        'name' => 'Python',
        'category' => 'Technical',
        'attachments' => ['file1.pdf', 'file2.pdf'],
    ]);

    expect($skill->attachments)->toBeArray()
        ->and($skill->attachments)->toHaveCount(2);
});

