<?php

namespace BS\Modules\Core\app\Traits;

use BS\Modules\Core\app\Contracts\Enum\TagEnum;
use BS\Modules\Core\app\Models\Taggable;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasTags
{
    public function tags(): MorphMany
    {
        return $this->morphMany(Taggable::class, 'taggable');
    }

    public function addTag(TagEnum $enum): void
    {
        $this->tags()->firstOrCreate(['tag' => $enum->value]);
    }

    public function removeTag(TagEnum $enum): void
    {
        $this->tags()
            ->where('tag', $enum->value)
            ->get()
            ->each(fn ($tag) => $tag->delete());
    }

    public function hasTag(TagEnum $enum): bool
    {
        return $this->tags()->where('tag', $enum->value)->exists();
    }
}
