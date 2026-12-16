<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A link to an article about the association (pupin.org "News"). */
class MediaMention extends Model
{
    protected $fillable = ['title', 'outlet', 'published_on', 'url', 'language', 'show_on_home'];

    protected function casts(): array
    {
        return [
            'published_on' => 'date',
            'show_on_home' => 'boolean',
        ];
    }
}
