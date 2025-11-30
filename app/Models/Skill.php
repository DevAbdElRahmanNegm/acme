<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'proficiency_level',
        'is_active',
        'description',
        'attachments',
        'tags',
        'notes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'proficiency_level' => 'integer',
        'attachments' => 'array',
        'tags' => 'array',
    ];
}
