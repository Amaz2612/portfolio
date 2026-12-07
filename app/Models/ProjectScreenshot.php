<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProjectScreenshot extends Model
{
    protected $fillable = ['path', 'caption', 'sort_order'];

    protected static function booted(): void
    {
        // Verwijder het bestand van de schijf zodra de database-rij weg is.
        static::deleted(function (ProjectScreenshot $screenshot) {
            Storage::disk('public')->delete($screenshot->path);
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /** Publieke URL van de afbeelding, bijv. /storage/projects/abc.png */
    protected function url(): Attribute
    {
        return Attribute::get(fn () => Storage::disk('public')->url($this->path));
    }
}
