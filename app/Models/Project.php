<?php

namespace App\Models;

use App\Enums\ProjectRole;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'problem',
        'solution',
        'learnings',
        'tech',
        'role',
        'role_note',
        'badge',
        'github_url',
        'demo_url',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'tech' => 'array',
            'role' => ProjectRole::class,
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Bij het verwijderen van een project ook de screenshot-bestanden opruimen.
        // (De database-rijen verdwijnen al via de foreign key met cascadeOnDelete.)
        static::deleting(function (Project $project) {
            $project->screenshots->each->delete();
        });
    }

    public function screenshots(): HasMany
    {
        return $this->hasMany(ProjectScreenshot::class)->orderBy('sort_order')->orderBy('id');
    }

    /** Alleen projecten die zichtbaar zijn op de publieke site. */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /** Volgorde zoals ingesteld in het beheer, daarna nieuwste eerst. */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->latest('id');
    }
}
