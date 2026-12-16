<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasImages;

    public const KINDS = [
        'institution' => 'Institucija',
        'organization' => 'Organizacija',
        'international' => 'Međunarodni partner',
        'media' => 'Medij',
    ];

    protected $fillable = ['name', 'logo', 'url', 'kind', 'sort_order', 'visible'];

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
}
