<?php

namespace App\Models;

use App\Enums\ProjectRole;
use App\Enums\ProjectStatus;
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
        'status',
        'progress',
        'roadmap',
        'verwachte_oplevering',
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
            'status' => ProjectStatus::class,
            'progress' => 'integer',
            'roadmap' => 'array',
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

    public function isInDevelopment(): bool
    {
        return $this->status === ProjectStatus::InDevelopment;
    }

    /**
     * Voortgang in procenten (0–100).
     * Is 'progress' ingevuld, dan geldt die waarde; anders het aandeel afgevinkte roadmap-items.
     */
    public function progressPercentage(): int
    {
        if ($this->progress !== null) {
            return $this->progress;
        }

        $roadmap = collect($this->roadmap ?? []);

        if ($roadmap->isEmpty()) {
            return 0;
        }

        return (int) round($roadmap->where('klaar', true)->count() / $roadmap->count() * 100);
    }

    /** Alleen projecten die zichtbaar zijn op de publieke site. */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Eerst afgeronde projecten, dan projecten in ontwikkeling.
     * Binnen elke groep de volgorde uit het beheer, daarna nieuwste eerst.
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderByRaw('status = ?', [ProjectStatus::InDevelopment->value]) // false (0) vóór true (1)
            ->orderBy('sort_order')
            ->latest('id');
    }
}
