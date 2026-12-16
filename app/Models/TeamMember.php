<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasImages, HasTranslations;

    public const GROUPS = [
        'board' => 'Upravni odbor',
        'team' => 'Tim',
        'volunteers' => 'Volonteri',
    ];

    protected $fillable = [
        'name', 'role', 'role_en', 'bio', 'bio_en', 'photo', 'group', 'email', 'sort_order', 'visible',
    ];

    protected function casts(): array
    {
        return [
            'visible' => 'boolean',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('visible', true)->orderBy('sort_order')->orderBy('name');
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))->filter()->take(2)
            ->map(fn (string $part) => mb_substr($part, 0, 1))->implode('');
    }
}
